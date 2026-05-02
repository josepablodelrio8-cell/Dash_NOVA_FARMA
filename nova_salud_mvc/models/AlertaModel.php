<?php
class AlertaModel {
    private PDO $db;
    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }

    public function listarActivas(): array {
        return $this->db->query("
            SELECT a.id, a.tipo_alerta, a.mensaje, a.stock_al_momento, a.created_at,
                   p.nombre AS producto, p.stock_actual, p.stock_minimo
            FROM alertas_stock a JOIN productos p ON p.id = a.producto_id
            WHERE a.resuelta = 0 ORDER BY a.created_at DESC LIMIT 100
        ")->fetchAll();
    }

    public function resolver(int $id): void {
        $this->db->prepare("
            UPDATE alertas_stock SET resuelta=1, fecha_resolucion=NOW() WHERE id=?
        ")->execute([$id]);
    }

    public function contarActivas(): int {
        return (int)$this->db->query(
            "SELECT COUNT(*) FROM alertas_stock WHERE resuelta = 0"
        )->fetchColumn();
    }
}
