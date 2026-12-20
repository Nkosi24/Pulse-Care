<?php
// models/Service.php - Clinical Services Catalog

require_once __DIR__ . '/BaseModel.php';

class Service extends BaseModel {
    public function all(): array {
        $stmt = $this->db->query('SELECT * FROM services ORDER BY category ASC, service_name ASC');
        return $stmt->fetchAll();
    }

    public function findById(int $id): ?array {
        $stmt = $this->db->prepare('SELECT * FROM services WHERE id = :id LIMIT 1');
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function create(string $service_name, string $category, float $base_fee, int $duration_minutes): int {
        $stmt = $this->db->prepare(
            'INSERT INTO services (service_name, category, base_fee, duration_minutes)
             VALUES (:service_name, :category, :base_fee, :duration_minutes)'
        );
        $stmt->execute([
            'service_name'     => $service_name,
            'category'         => $category,
            'base_fee'         => $base_fee,
            'duration_minutes' => $duration_minutes,
        ]);
        return (int)$this->db->lastInsertId();
    }
}
