<?php
// ============================================================
//  NOVA SALUD — Modelo base
//  Archivo: models/Model.php
//  Todos los modelos extienden de esta clase
// ============================================================

abstract class Model {
    protected PDO $db;

    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }

    // Ejecuta una consulta preparada y retorna todos los resultados
    protected function consultar(string $sql, array $params = []): array {
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    // Ejecuta y retorna solo el primer resultado
    protected function consultarUno(string $sql, array $params = []): ?array {
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        $resultado = $stmt->fetch();
        return $resultado ?: null;
    }

    // Ejecuta INSERT/UPDATE/DELETE y retorna filas afectadas
    protected function ejecutar(string $sql, array $params = []): int {
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->rowCount();
    }

    // Retorna el último ID insertado
    protected function ultimoId(): string {
        return $this->db->lastInsertId();
    }

    // Inicia una transacción
    protected function iniciarTransaccion(): void {
        $this->db->beginTransaction();
    }

    protected function confirmar(): void {
        $this->db->commit();
    }

    protected function revertir(): void {
        $this->db->rollBack();
    }
}
