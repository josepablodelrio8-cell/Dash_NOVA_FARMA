<?php
class ClienteModel {
    private PDO $db;

    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }

    // Listar todos los clientes
    public function listarTodos(): array {
        return $this->db->query("
            SELECT id, dni, nombre, apellido, telefono, email, direccion, fecha_nac
            FROM clientes
            ORDER BY apellido ASC, nombre ASC
        ")->fetchAll();
    }

    // Buscar por nombre, apellido o DNI
    public function buscar(string $termino): array {
        $t = '%' . $termino . '%';
        $stmt = $this->db->prepare("
            SELECT id, dni, nombre, apellido, telefono, email, direccion, fecha_nac
            FROM clientes
            WHERE nombre LIKE ? OR apellido LIKE ? OR dni LIKE ?
            ORDER BY apellido ASC
            LIMIT 50
        ");
        $stmt->execute([$t, $t, $t]);
        return $stmt->fetchAll();
    }

    // Buscar por DNI exacto (para ventas)
    public function buscarPorDni(string $dni): ?array {
        $stmt = $this->db->prepare("
            SELECT id, dni, nombre, apellido, telefono, email
            FROM clientes WHERE dni = ? LIMIT 1
        ");
        $stmt->execute([$dni]);
        return $stmt->fetch() ?: null;
    }

    // Crear cliente
    public function crear(array $d): int {
        $stmt = $this->db->prepare("
            INSERT INTO clientes (dni, nombre, apellido, telefono, email, direccion, fecha_nac)
            VALUES (?, ?, ?, ?, ?, ?, ?)
        ");
        $stmt->execute([
            !empty($d['dni'])       ? trim($d['dni'])       : null,
            trim($d['nombre']),
            trim($d['apellido']),
            !empty($d['telefono'])  ? trim($d['telefono'])  : null,
            !empty($d['email'])     ? trim($d['email'])     : null,
            !empty($d['direccion']) ? trim($d['direccion']) : null,
            !empty($d['fecha_nac']) ? $d['fecha_nac']       : null,
        ]);
        return (int)$this->db->lastInsertId();
    }
}
