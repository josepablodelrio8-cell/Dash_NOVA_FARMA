<?php
class ProductoModel {
    private PDO $db;
    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }

    public function listar(string $buscar = '', int $categoriaId = 0): array {
        $where = 'p.activo = 1';
        $params = [];
        if ($buscar) {
            $where .= " AND (p.nombre LIKE ? OR p.codigo_barras LIKE ?)";
            $t = "%$buscar%"; $params[] = $t; $params[] = $t;
        }
        if ($categoriaId) {
            $where .= " AND p.categoria_id = ?";
            $params[] = $categoriaId;
        }
        $stmt = $this->db->prepare("
            SELECT p.id, p.codigo_barras, p.nombre, p.presentacion,
                   p.concentracion, p.precio_venta, p.stock_actual,
                   p.stock_minimo, p.requiere_receta, p.fecha_vencimiento,
                   c.nombre AS categoria, l.nombre AS laboratorio
            FROM productos p
            LEFT JOIN categorias  c ON c.id = p.categoria_id
            LEFT JOIN laboratorios l ON l.id = p.laboratorio_id
            WHERE $where ORDER BY p.nombre LIMIT 300
        ");
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public function buscarPorId(int $id): ?array {
        $stmt = $this->db->prepare("
            SELECT p.*, c.nombre AS categoria, l.nombre AS laboratorio
            FROM productos p
            LEFT JOIN categorias c ON c.id = p.categoria_id
            LEFT JOIN laboratorios l ON l.id = p.laboratorio_id
            WHERE p.id = ? AND p.activo = 1
        ");
        $stmt->execute([$id]);
        return $stmt->fetch() ?: null;
    }

    public function alertasStock(): array {
        return $this->db->query("SELECT * FROM v_productos_stock_bajo")->fetchAll();
    }

    public function crear(array $d): int {
        $stmt = $this->db->prepare("
            INSERT INTO productos
                (categoria_id, laboratorio_id, codigo_barras, nombre, descripcion,
                 principio_activo, presentacion, concentracion, requiere_receta,
                 precio_compra, precio_venta, stock_actual, stock_minimo,
                 stock_maximo, fecha_vencimiento)
            VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)
        ");
        $stmt->execute([
            $d['categoria_id'] ?? null, $d['laboratorio_id'] ?? null,
            $d['codigo_barras'] ?? null, $d['nombre'], $d['descripcion'] ?? null,
            $d['principio_activo'] ?? null, $d['presentacion'] ?? null,
            $d['concentracion'] ?? null, (int)($d['requiere_receta'] ?? 0),
            (float)$d['precio_compra'], (float)$d['precio_venta'],
            (int)($d['stock_actual'] ?? 0), (int)($d['stock_minimo'] ?? 10),
            (int)($d['stock_maximo'] ?? 200), $d['fecha_vencimiento'] ?? null,
        ]);
        return (int)$this->db->lastInsertId();
    }

    public function actualizar(int $id, array $d): void {
        $this->db->prepare("
            UPDATE productos SET
                nombre = ?, precio_compra = ?, precio_venta = ?,
                stock_actual = ?, stock_minimo = ?, stock_maximo = ?,
                fecha_vencimiento = ?, descripcion = ?, updated_at = NOW()
            WHERE id = ?
        ")->execute([
            $d['nombre'], (float)$d['precio_compra'], (float)$d['precio_venta'],
            (int)$d['stock_actual'], (int)$d['stock_minimo'], (int)$d['stock_maximo'],
            $d['fecha_vencimiento'] ?: null, $d['descripcion'] ?? null, $id,
        ]);
    }

    public function eliminar(int $id): void {
        $this->db->prepare("UPDATE productos SET activo = 0 WHERE id = ?")
                 ->execute([$id]);
    }

    public function categorias(): array {
        return $this->db->query("SELECT id, nombre FROM categorias ORDER BY nombre")->fetchAll();
    }

    public function laboratorios(): array {
        return $this->db->query("SELECT id, nombre FROM laboratorios ORDER BY nombre")->fetchAll();
    }
}
