<?php
// app/models/Service.php - Clinical Services Catalog

require_once __DIR__ . '/BaseModel.php';

class Service extends BaseModel {
    public function all(): array {
        return $this->db->query('SELECT * FROM services ORDER BY category ASC, service_name ASC')->fetchAll();
    }

    public function findById(int $id): ?array {
        $stmt = $this->db->prepare('SELECT * FROM services WHERE id = :id LIMIT 1');
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function create(string $name, string $category, float $baseFee, int $durationMinutes): int {
        $stmt = $this->db->prepare(
            'INSERT INTO services (service_name, category, base_fee, duration_minutes)
             VALUES (:service_name, :category, :base_fee, :duration_minutes)'
        );
        $stmt->execute([
            'service_name'     => $name,
            'category'         => $category,
            'base_fee'         => $baseFee,
            'duration_minutes' => $durationMinutes,
        ]);
        return (int)$this->db->lastInsertId();
    }
}
