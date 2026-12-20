-- database/schema.sql - PulseCare v1 Relational Schema & Sample Seed Data
CREATE DATABASE IF NOT EXISTS pulsecare_v1 CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE pulsecare_v1;

CREATE TABLE IF NOT EXISTS users (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(120) NOT NULL,
    email VARCHAR(160) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    role ENUM('patient', 'admin') NOT NULL DEFAULT 'patient',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS services (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    service_name VARCHAR(120) NOT NULL,
    category VARCHAR(80) NOT NULL,
    base_fee DECIMAL(10, 2) NOT NULL DEFAULT 0.00,
    duration_minutes INT UNSIGNED NOT NULL DEFAULT 30,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS doctors (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(120) NOT NULL,
    specialty VARCHAR(80) NOT NULL,
    fee_tier DECIMAL(10, 2) NOT NULL DEFAULT 0.00,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS appointments (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    patient_id INT UNSIGNED NOT NULL,
    service_id INT UNSIGNED NOT NULL,
    doctor_id INT UNSIGNED NOT NULL,
    appointment_date DATE NOT NULL,
    appointment_time TIME NOT NULL,
    total_fee DECIMAL(10, 2) NOT NULL DEFAULT 0.00,
    status ENUM('pending', 'approved', 'cancelled', 'completed') NOT NULL DEFAULT 'pending',
    notes TEXT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_appointments_patient FOREIGN KEY (patient_id) REFERENCES users(id) ON DELETE CASCADE,
    CONSTRAINT fk_appointments_service FOREIGN KEY (service_id) REFERENCES services(id) ON DELETE RESTRICT,
    CONSTRAINT fk_appointments_doctor FOREIGN KEY (doctor_id) REFERENCES doctors(id) ON DELETE RESTRICT
) ENGINE=InnoDB;

-- Seeded Demo Accounts (Password for both: password)
INSERT IGNORE INTO users (id, full_name, email, password_hash, role) VALUES
(1, 'Alex Morgan', 'alex@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'patient'),
(2, 'PulseCare Admin', 'admin@pulsecare.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin');

INSERT IGNORE INTO services (id, service_name, category, base_fee, duration_minutes) VALUES
(1, 'General Consultation', 'General Medicine', 40.00, 30),
(2, 'Cardiology Screening', 'Cardiology', 95.00, 45),
(3, 'Dermatology Checkup', 'Dermatology', 70.00, 30);

INSERT IGNORE INTO doctors (id, full_name, specialty, fee_tier) VALUES
(1, 'Dr. Sarah Jenkins', 'General Medicine', 15.00),
(2, 'Dr. Marcus Vance', 'Cardiology', 40.00),
(3, 'Dr. Elena Rostova', 'Dermatology', 25.00);

INSERT IGNORE INTO appointments (id, patient_id, service_id, doctor_id, appointment_date, appointment_time, total_fee, status, notes) VALUES
(1, 1, 1, 1, CURDATE() + INTERVAL 2 DAY, '10:00:00', 55.00, 'pending', 'Routine annual wellness checkup.');
