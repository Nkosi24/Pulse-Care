<?php
// app/models/Doctor.php - Physicians & Consultation Fee Tiers

require_once __DIR__ . '/BaseModel.php';

class Doctor extends BaseModel {
    public function all(): array {
        return $this->db->query('SELECT * FROM doctors ORDER BY specialty ASC, full_name ASC')->fetchAll();
    }

    public function findById(int $id): ?array {
        $stmt = $this->db->prepare('SELECT * FROM doctors WHERE id = :id LIMIT 1');
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function create(string $fullName, string $specialty, float $feeTier): int {
        $stmt = $this->db->prepare(
            'INSERT INTO doctors (full_name, specialty, fee_tier) VALUES (:full_name, :specialty, :fee_tier)'
        );
        $stmt->execute([
            'full_name' => $fullName,
            'specialty' => $specialty,
            'fee_tier'  => $feeTier,
        ]);
        return (int)$this->db->lastInsertId();
    }
}
