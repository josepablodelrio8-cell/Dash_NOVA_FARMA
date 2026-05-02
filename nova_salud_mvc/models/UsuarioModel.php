<?php
class UsuarioModel {
    private PDO $db;

    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }

    public function buscarPorEmail(string $email): ?array {
        $stmt = $this->db->prepare("
            SELECT u.id, u.nombre, u.apellido, u.email, 
                   u.password_hash, u.activo,
                   r.nombre AS rol
            FROM usuarios u 
            JOIN roles r ON r.id = u.rol_id
            WHERE u.email = ?
            LIMIT 1
        ");
        $stmt->execute([$email]);
        $resultado = $stmt->fetch(PDO::FETCH_ASSOC);
        return $resultado ?: null;
    }

    public function actualizarLogin(int $id): void {
        $this->db->prepare("UPDATE usuarios SET ultimo_login = NOW() WHERE id = ?")
                 ->execute([$id]);
    }

    public function listar(): array {
        return $this->db->query("
            SELECT u.id, u.nombre, u.apellido, u.email, u.activo,
                   r.nombre AS rol, u.ultimo_login
            FROM usuarios u 
            JOIN roles r ON r.id = u.rol_id
            ORDER BY u.nombre
        ")->fetchAll();
    }
}