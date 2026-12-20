<?php
// models/User.php - User Persistence & Authentication

require_once __DIR__ . '/BaseModel.php';

class User extends BaseModel {
    public function findByEmail(string $email): ?array {
        $stmt = $this->db->prepare('SELECT * FROM users WHERE email = :email LIMIT 1');
        $stmt->execute(['email' => $email]);
        $user = $stmt->fetch();
        return $user ?: null;
    }

    public function findById(int $id): ?array {
        $stmt = $this->db->prepare('SELECT id, full_name, email, role, created_at FROM users WHERE id = :id LIMIT 1');
        $stmt->execute(['id' => $id]);
        $user = $stmt->fetch();
        return $user ?: null;
    }

    public function create(string $full_name, string $email, string $password, string $role = 'patient'): int {
        $stmt = $this->db->prepare(
            'INSERT INTO users (full_name, email, password_hash, role)
             VALUES (:full_name, :email, :password_hash, :role)'
        );
        $stmt->execute([
            'full_name'     => $full_name,
            'email'         => $email,
            'password_hash' => password_hash($password, PASSWORD_BCRYPT),
            'role'          => $role,
        ]);
        return (int)$this->db->lastInsertId();
    }

    public function getAllPatients(): array {
        $stmt = $this->db->query("SELECT id, full_name, email, created_at FROM users WHERE role = 'patient' ORDER BY full_name ASC");
        return $stmt->fetchAll();
    }
}
