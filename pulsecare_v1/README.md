# PulseCare v1 — Clinic Appointment Management System

A full-stack PHP 8 MVC and MariaDB/MySQL web application for clinic appointment scheduling and administration.

## Folder Structure
- `app/controllers/` — Request handling (`AuthController`, `AppointmentController`, `AdminController`)
- `app/models/` — PDO database models (`BaseModel`, `User`, `Service`, `Doctor`, `Appointment`)
- `app/views/` — Semantic HTML5 templates (`auth/`, `appointments/`, `admin/`, `layouts/`)
- `config/` — Database configuration (`database.php`) and session/CSRF/auth helpers (`helpers.php`)
- `public/css/` — Responsive stylesheet (`style.css`)
- `public/js/` — Modular validation, live fee summary, and table filtering (`main.js`)
- `public/images/` — Brand graphics (`pulsecare-logo.svg`)
- `database/` — Relational schema and seed data (`schema.sql`)
- `index.php` — Central Front Controller router

## XAMPP Setup
1. Place `pulsecare_v1/` inside `C:\xampp\htdocs\`.
2. Start **Apache** and **MySQL** in XAMPP Control Panel.
3. Open `http://localhost/phpmyadmin` and import `database/schema.sql`.
4. Open `http://localhost/pulsecare_v1/` in your browser.

## Demo Credentials (Password: `password`)
- **Patient:** `alex@example.com`
- **Administrator:** `admin@pulsecare.com`
