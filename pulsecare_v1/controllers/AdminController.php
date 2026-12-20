<?php
// controllers/AdminController.php - Clinic Administration & Scheduling Actions

require_once __DIR__ . '/../models/Appointment.php';
require_once __DIR__ . '/../models/Service.php';
require_once __DIR__ . '/../models/Doctor.php';
require_once __DIR__ . '/../models/User.php';

class AdminController {
    private Appointment $appointmentModel;
    private Service $serviceModel;
    private Doctor $doctorModel;
    private User $userModel;

    public function __construct() {
        $this->appointmentModel = new Appointment();
        $this->serviceModel     = new Service();
        $this->doctorModel      = new Doctor();
        $this->userModel        = new User();
    }

    public function dashboard(): void {
        requireAdmin();

        $appointments = $this->appointmentModel->getAll();
        $services     = $this->serviceModel->all();
        $doctors      = $this->doctorModel->all();
        $patients     = $this->userModel->getAllPatients();
        $pageTitle    = 'Admin Console — PulseCare';

        require __DIR__ . '/../views/admin/dashboard.php';
    }

    public function updateAppointmentStatus(): void {
        requireAdmin();
        verifyCsrf();

        $id     = (int)($_POST['appointment_id'] ?? 0);
        $status = sanitizeString($_POST['status'] ?? '');

        if ($this->appointmentModel->updateStatus($id, $status)) {
            setFlash('success', "Appointment #$id updated to " . strtoupper($status) . '.');
        } else {
            setFlash('danger', 'Failed to update appointment status.');
        }

        header('Location: index.php?page=admin_dashboard');
        exit;
    }

    public function addService(): void {
        requireAdmin();
        verifyCsrf();

        $name     = sanitizeString($_POST['service_name'] ?? '');
        $category = sanitizeString($_POST['category'] ?? '');
        $fee      = (float)($_POST['base_fee'] ?? 0);
        $duration = (int)($_POST['duration_minutes'] ?? 30);

        if ($name === '' || $category === '' || $fee <= 0 || $duration <= 0) {
            setFlash('danger', 'Please complete all fields for the new service.');
            header('Location: index.php?page=admin_dashboard');
            exit;
        }

        $this->serviceModel->create($name, $category, $fee, $duration);
        setFlash('success', "Service '$name' added.");
        header('Location: index.php?page=admin_dashboard');
        exit;
    }

    public function addDoctor(): void {
        requireAdmin();
        verifyCsrf();

        $fullName  = sanitizeString($_POST['full_name'] ?? '');
        $specialty = sanitizeString($_POST['specialty'] ?? '');
        $feeTier   = (float)($_POST['fee_tier'] ?? 0);

        if ($fullName === '' || $specialty === '' || $feeTier < 0) {
            setFlash('danger', 'Please complete all fields for the new doctor.');
            header('Location: index.php?page=admin_dashboard');
            exit;
        }

        $this->doctorModel->create($fullName, $specialty, $feeTier);
        setFlash('success', "Doctor '$fullName' added.");
        header('Location: index.php?page=admin_dashboard');
        exit;
    }
}
