<?php
// models/Doctor.php - Medical Practitioners & Fee Tiers

require_once __DIR__ . '/BaseModel.php';

class Doctor extends BaseModel {
    public function all(): array {
        $stmt = $this->db->query('SELECT * FROM doctors ORDER BY full_name ASC');
        return $stmt->fetchAll();
    }

    public function findById(int $id): ?array {
        $stmt = $this->db->prepare('SELECT * FROM doctors WHERE id = :id LIMIT 1');
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function create(string $full_name, string $specialty, float $fee_tier): int {
        $stmt = $this->db->prepare(
            'INSERT INTO doctors (full_name, specialty, fee_tier)
             VALUES (:full_name, :specialty, :fee_tier)'
        );
        $stmt->execute([
            'full_name' => $full_name,
            'specialty' => $specialty,
            'fee_tier'  => $fee_tier,
        ]);
        return (int)$this->db->lastInsertId();
    }
}
