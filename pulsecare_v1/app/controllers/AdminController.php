<?php
// app/controllers/AdminController.php - Administrator Console, Status Control & Reference Data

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

        try {
            if ($this->appointmentModel->updateStatus($id, $status)) {
                setFlash('success', "Appointment #$id updated to " . strtoupper($status) . '.');
            } else {
                setFlash('danger', 'Failed to update appointment status.');
            }
        } catch (Throwable $e) {
            error_log('Admin status update error: ' . $e->getMessage());
            setFlash('danger', 'Database error while updating status.');
        }

        header('Location: index.php?page=admin_dashboard');
        exit;
    }

    public function deleteAppointment(): void {
        requireAdmin();
        verifyCsrf();

        $id = (int)($_POST['appointment_id'] ?? 0);
        try {
            if ($this->appointmentModel->delete($id)) {
                setFlash('info', "Appointment #$id permanently deleted.");
            } else {
                setFlash('danger', 'Appointment record could not be deleted.');
            }
        } catch (Throwable $e) {
            error_log('Admin delete error: ' . $e->getMessage());
            setFlash('danger', 'Database error while deleting appointment.');
        }

        header('Location: index.php?page=admin_dashboard');
        exit;
    }

    public function addService(): void {
        requireAdmin();
        verifyCsrf();

        $name = sanitizeString($_POST['service_name'] ?? '');
        $cat  = sanitizeString($_POST['category'] ?? '');
        $fee  = (float)($_POST['base_fee'] ?? 0);
        $dur  = (int)($_POST['duration_minutes'] ?? 30);

        if ($name === '' || $cat === '' || $fee <= 0 || $dur <= 0) {
            setFlash('danger', 'Please complete all fields for the new service.');
            header('Location: index.php?page=admin_dashboard');
            exit;
        }

        try {
            $this->serviceModel->create($name, $cat, $fee, $dur);
            setFlash('success', "Service '$name' added.");
        } catch (Throwable $e) {
            error_log('Add service error: ' . $e->getMessage());
            setFlash('danger', 'Failed to add service.');
        }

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

        try {
            $this->doctorModel->create($fullName, $specialty, $feeTier);
            setFlash('success', "Doctor '$fullName' added.");
        } catch (Throwable $e) {
            error_log('Add doctor error: ' . $e->getMessage());
            setFlash('danger', 'Failed to add doctor.');
        }

        header('Location: index.php?page=admin_dashboard');
        exit;
    }

    public function addUser(): void {
        requireAdmin();
        verifyCsrf();

        $fullName = sanitizeString($_POST['full_name'] ?? '');
        $email    = strtolower(sanitizeString($_POST['email'] ?? ''));
        $password = (string)($_POST['password'] ?? '');
        $role     = sanitizeString($_POST['role'] ?? 'patient');

        if ($fullName === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($password) < 6) {
            setFlash('danger', 'Provide a valid name, email, and password (min 6 chars).');
            header('Location: index.php?page=admin_dashboard');
            exit;
        }

        if (!in_array($role, ['patient', 'admin'], true)) {
            $role = 'patient';
        }

        try {
            if ($this->userModel->findByEmail($email)) {
                setFlash('danger', 'An account with that email already exists.');
                header('Location: index.php?page=admin_dashboard');
                exit;
            }

            $this->userModel->create($fullName, $email, $password, $role);
            setFlash('success', ucfirst($role) . " account '$fullName' created.");
        } catch (Throwable $e) {
            error_log('Add user error: ' . $e->getMessage());
            setFlash('danger', 'Failed to create user account.');
        }

        header('Location: index.php?page=admin_dashboard');
        exit;
    }
}
