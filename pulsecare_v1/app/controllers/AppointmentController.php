<?php
// app/controllers/AppointmentController.php - Patient Booking & Appointment Management

require_once __DIR__ . '/../models/Appointment.php';
require_once __DIR__ . '/../models/Service.php';
require_once __DIR__ . '/../models/Doctor.php';

class AppointmentController {
    private Appointment $appointmentModel;
    private Service $serviceModel;
    private Doctor $doctorModel;

    public function __construct() {
        $this->appointmentModel = new Appointment();
        $this->serviceModel     = new Service();
        $this->doctorModel      = new Doctor();
    }

    public function patientDashboard(): void {
        requireAuth();
        if (isAdmin()) {
            header('Location: index.php?page=admin_dashboard');
            exit;
        }

        $patientId    = (int)$_SESSION['user_id'];
        $appointments = $this->appointmentModel->getByPatientId($patientId);
        $services     = $this->serviceModel->all();
        $doctors      = $this->doctorModel->all();
        $pageTitle    = 'Patient Portal — PulseCare';
        require __DIR__ . '/../views/appointments/dashboard.php';
    }

    public function store(): void {
        requireAuth();
        verifyCsrf();

        $patientId       = (int)$_SESSION['user_id'];
        $serviceId       = (int)($_POST['service_id'] ?? 0);
        $doctorId        = (int)($_POST['doctor_id'] ?? 0);
        $appointmentDate = sanitizeString($_POST['appointment_date'] ?? '');
        $appointmentTime = sanitizeString($_POST['appointment_time'] ?? '');
        $notes           = sanitizeString($_POST['notes'] ?? '');

        try {
            $service = $this->serviceModel->findById($serviceId);
            $doctor  = $this->doctorModel->findById($doctorId);

            if (!$service || !$doctor) {
                setFlash('danger', 'Please select a valid medical service and doctor.');
                header('Location: index.php?page=patient_dashboard');
                exit;
            }

            if ($appointmentDate === '' || $appointmentDate < date('Y-m-d')) {
                setFlash('danger', 'Please choose today or a future appointment date.');
                header('Location: index.php?page=patient_dashboard');
                exit;
            }

            if ($appointmentTime === '') {
                setFlash('danger', 'Please choose a preferred appointment time.');
                header('Location: index.php?page=patient_dashboard');
                exit;
            }

            if ($this->appointmentModel->hasConflict($doctorId, $appointmentDate, $appointmentTime)) {
                setFlash('danger', 'That doctor already has a booking at the selected date and time.');
                header('Location: index.php?page=patient_dashboard');
                exit;
            }

            $totalFee = (float)$service['base_fee'] + (float)$doctor['fee_tier'];
            $this->appointmentModel->create([
                'patient_id'       => $patientId,
                'service_id'       => $serviceId,
                'doctor_id'        => $doctorId,
                'appointment_date' => $appointmentDate,
                'appointment_time' => $appointmentTime,
                'total_fee'        => $totalFee,
                'status'           => 'pending',
                'notes'            => $notes,
            ]);

            setFlash('success', sprintf('Appointment requested for %s ($%.2f total).', $service['service_name'], $totalFee));
        } catch (Throwable $e) {
            error_log('Booking error: ' . $e->getMessage());
            setFlash('danger', 'Unable to save your appointment right now.');
        }

        header('Location: index.php?page=patient_dashboard');
        exit;
    }

    public function cancel(): void {
        requireAuth();
        verifyCsrf();

        $appointmentId = (int)($_POST['appointment_id'] ?? 0);
        $patientId     = (int)$_SESSION['user_id'];

        try {
            if ($this->appointmentModel->cancelByPatient($appointmentId, $patientId)) {
                setFlash('info', 'Appointment #' . $appointmentId . ' has been cancelled.');
            } else {
                setFlash('danger', 'Unable to cancel this appointment.');
            }
        } catch (Throwable $e) {
            error_log('Cancel error: ' . $e->getMessage());
            setFlash('danger', 'An error occurred while cancelling the appointment.');
        }

        header('Location: index.php?page=patient_dashboard');
        exit;
    }
}
