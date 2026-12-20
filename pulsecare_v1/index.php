<?php
// index.php - Front Controller Router

require_once __DIR__ . '/config/helpers.php';
require_once __DIR__ . '/app/controllers/AuthController.php';
require_once __DIR__ . '/app/controllers/AppointmentController.php';
require_once __DIR__ . '/app/controllers/AdminController.php';

$page = $_GET['page'] ?? (isLoggedIn() ? (isAdmin() ? 'admin_dashboard' : 'patient_dashboard') : 'login');

switch ($page) {
    case 'login':
        (new AuthController())->showLogin();
        break;
    case 'login_submit':
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            (new AuthController())->login();
        }
        break;
    case 'register':
        (new AuthController())->showRegister();
        break;
    case 'register_submit':
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            (new AuthController())->register();
        }
        break;
    case 'logout':
        (new AuthController())->logout();
        break;

    case 'patient_dashboard':
        (new AppointmentController())->patientDashboard();
        break;
    case 'book_appointment':
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            (new AppointmentController())->store();
        }
        break;
    case 'cancel_appointment':
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            (new AppointmentController())->cancel();
        }
        break;

    case 'admin_dashboard':
        (new AdminController())->dashboard();
        break;
    case 'admin_update_status':
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            (new AdminController())->updateAppointmentStatus();
        }
        break;
    case 'admin_delete_appointment':
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            (new AdminController())->deleteAppointment();
        }
        break;
    case 'admin_add_service':
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            (new AdminController())->addService();
        }
        break;
    case 'admin_add_doctor':
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            (new AdminController())->addDoctor();
        }
        break;
    case 'admin_add_user':
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            (new AdminController())->addUser();
        }
        break;

    default:
        http_response_code(404);
        echo '404 — Page not found';
        break;
}
