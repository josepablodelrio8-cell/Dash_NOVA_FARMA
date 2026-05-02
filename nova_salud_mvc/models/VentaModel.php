<?php
class VentaModel {
    private PDO $db;
    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }

    public function listar(string $fecha = '', string $estado = 'completada'): array {
        $fecha = $fecha ?: date('Y-m-d');
        $stmt = $this->db->prepare("
            SELECT v.id, v.numero_boleta, v.total, v.estado, v.created_at,
                   COALESCE(CONCAT(c.nombre,' ',c.apellido),'Sin registro') AS cliente,
                   CONCAT(u.nombre,' ',u.apellido) AS cajero,
                   mp.nombre AS metodo_pago
            FROM ventas v
            LEFT JOIN clientes c ON c.id = v.cliente_id
            JOIN usuarios u ON u.id = v.usuario_id
            LEFT JOIN metodos_pago mp ON mp.id = v.metodo_pago_id
            WHERE DATE(v.created_at) = ? AND v.estado = ?
            ORDER BY v.created_at DESC LIMIT 500
        ");
        $stmt->execute([$fecha, $estado]);
        return $stmt->fetchAll();
    }

    public function buscarPorId(int $id): ?array {
        $stmt = $this->db->prepare("SELECT * FROM v_ventas_hoy WHERE id = ?");
        $stmt->execute([$id]);
        $venta = $stmt->fetch();
        if (!$venta) return null;
        $stmtD = $this->db->prepare("
            SELECT dv.cantidad, dv.precio_unitario, dv.subtotal,
                   p.nombre AS producto, p.presentacion
            FROM detalle_ventas dv JOIN productos p ON p.id = dv.producto_id
            WHERE dv.venta_id = ?
        ");
        $stmtD->execute([$id]);
        $venta['detalle'] = $stmtD->fetchAll();
        return $venta;
    }

    public function resumenHoy(): array {
        $stmt = $this->db->query("
            SELECT COUNT(*) AS total_ventas, COALESCE(SUM(total),0) AS monto_total,
                   COALESCE(SUM(igv),0) AS igv_total
            FROM ventas WHERE DATE(created_at) = CURDATE() AND estado = 'completada'
        ");
        return $stmt->fetch();
    }

    public function registrar(array $cabecera, array $items, int $usuarioId): array {
        $n      = (int)$this->db->query("SELECT COUNT(*) FROM ventas")->fetchColumn() + 1;
        $boleta = 'B001-' . str_pad($n, 8, '0', STR_PAD_LEFT);

        $subtotal = array_sum(array_map(fn($i) => $i['precio_unitario'] * $i['cantidad'], $items));
        $descuento = (float)($cabecera['descuento'] ?? 0);
        $base  = $subtotal - $descuento;
        $igv   = round($base * 0.18, 2);
        $total = round($base + $igv, 2);

        $this->db->beginTransaction();
        try {
            $stmt = $this->db->prepare("
                INSERT INTO ventas (cliente_id, usuario_id, numero_boleta,
                    metodo_pago_id, subtotal, igv, descuento, total, observaciones)
                VALUES (?,?,?,?,?,?,?,?,?)
            ");
            $stmt->execute([
                !empty($cabecera['cliente_id']) ? (int)$cabecera['cliente_id'] : null, $usuarioId, $boleta,
                $cabecera['metodo_pago_id'] ?? 1,
                $subtotal, $igv, $descuento, $total, $cabecera['observaciones'] ?? null,
            ]);
            $ventaId = (int)$this->db->lastInsertId();

            $stmtD = $this->db->prepare("
                INSERT INTO detalle_ventas
                    (venta_id, producto_id, cantidad, precio_unitario, subtotal)
                VALUES (?,?,?,?,?)
            ");
            foreach ($items as $item) {
                $stk = $this->db->prepare("SELECT stock_actual, nombre FROM productos WHERE id=?");
                $stk->execute([(int)$item['producto_id']]);
                $prod = $stk->fetch();
                if (!$prod || $prod['stock_actual'] < (int)$item['cantidad']) {
                    throw new Exception("Stock insuficiente: " . ($prod['nombre'] ?? 'producto'));
                }
                $stmtD->execute([
                    $ventaId, (int)$item['producto_id'], (int)$item['cantidad'],
                    (float)$item['precio_unitario'],
                    (float)$item['precio_unitario'] * (int)$item['cantidad'],
                ]);
            }
            $this->db->commit();
            return ['ok' => true, 'venta_id' => $ventaId, 'boleta' => $boleta, 'total' => $total];
        } catch (Exception $e) {
            $this->db->rollBack();
            return ['ok' => false, 'error' => $e->getMessage()];
        }
    }

    public function anular(int $id): void {
        $this->db->prepare("UPDATE ventas SET estado='anulada' WHERE id=?")
                 ->execute([$id]);
    }

    public function metodosPago(): array {
        return $this->db->query("SELECT id, nombre FROM metodos_pago")->fetchAll();
    }
}
