<?php
// app/models/Appointment.php - Appointment CRUD, Conflict Rules & Relational Joins

require_once __DIR__ . '/BaseModel.php';

class Appointment extends BaseModel {
    public function getAll(): array {
        $sql = 'SELECT a.*,
                       u.full_name AS patient_name,
                       u.email AS patient_email,
                       s.service_name,
                       s.category AS service_category,
                       s.duration_minutes,
                       d.full_name AS doctor_name,
                       d.specialty AS doctor_specialty
                FROM appointments a
                INNER JOIN users u ON a.patient_id = u.id
                INNER JOIN services s ON a.service_id = s.id
                INNER JOIN doctors d ON a.doctor_id = d.id
                ORDER BY a.appointment_date ASC, a.appointment_time ASC';
        return $this->db->query($sql)->fetchAll();
    }

    public function getByPatientId(int $patientId): array {
        $sql = 'SELECT a.*,
                       u.full_name AS patient_name,
                       s.service_name,
                       s.category AS service_category,
                       s.duration_minutes,
                       d.full_name AS doctor_name,
                       d.specialty AS doctor_specialty
                FROM appointments a
                INNER JOIN users u ON a.patient_id = u.id
                INNER JOIN services s ON a.service_id = s.id
                INNER JOIN doctors d ON a.doctor_id = d.id
                WHERE a.patient_id = :patient_id
                ORDER BY a.appointment_date ASC, a.appointment_time ASC';
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['patient_id' => $patientId]);
        return $stmt->fetchAll();
    }

    public function hasConflict(int $doctorId, string $date, string $time): bool {
        $stmt = $this->db->prepare(
            "SELECT COUNT(*) FROM appointments
             WHERE doctor_id = :doctor_id
               AND appointment_date = :appointment_date
               AND appointment_time = :appointment_time
               AND status IN ('pending', 'approved')"
        );
        $stmt->execute([
            'doctor_id'        => $doctorId,
            'appointment_date' => $date,
            'appointment_time' => $time,
        ]);
        return (int)$stmt->fetchColumn() > 0;
    }

    public function create(array $data): int {
        $stmt = $this->db->prepare(
            'INSERT INTO appointments
             (patient_id, service_id, doctor_id, appointment_date, appointment_time, total_fee, status, notes)
             VALUES
             (:patient_id, :service_id, :doctor_id, :appointment_date, :appointment_time, :total_fee, :status, :notes)'
        );
        $stmt->execute([
            'patient_id'       => $data['patient_id'],
            'service_id'       => $data['service_id'],
            'doctor_id'        => $data['doctor_id'],
            'appointment_date' => $data['appointment_date'],
            'appointment_time' => $data['appointment_time'],
            'total_fee'        => $data['total_fee'],
            'status'           => $data['status'] ?? 'pending',
            'notes'            => $data['notes'] ?? null,
        ]);
        return (int)$this->db->lastInsertId();
    }

    public function updateStatus(int $id, string $status): bool {
        $allowed = ['pending', 'approved', 'cancelled', 'completed'];
        if (!in_array($status, $allowed, true)) {
            return false;
        }
        $stmt = $this->db->prepare('UPDATE appointments SET status = :status WHERE id = :id');
        return $stmt->execute(['status' => $status, 'id' => $id]);
    }

    public function cancelByPatient(int $id, int $patientId): bool {
        $stmt = $this->db->prepare(
            "UPDATE appointments
             SET status = 'cancelled'
             WHERE id = :id AND patient_id = :patient_id AND status IN ('pending', 'approved')"
        );
        $stmt->execute(['id' => $id, 'patient_id' => $patientId]);
        return $stmt->rowCount() > 0;
    }

    public function delete(int $id): bool {
        $stmt = $this->db->prepare('DELETE FROM appointments WHERE id = :id');
        $stmt->execute(['id' => $id]);
        return $stmt->rowCount() > 0;
    }
}
