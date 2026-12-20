<?php
// app/controllers/AuthController.php - Registration, Login & Logout Actions

require_once __DIR__ . '/../models/User.php';

class AuthController {
    private User $userModel;

    public function __construct() {
        $this->userModel = new User();
    }

    public function showLogin(): void {
        if (isLoggedIn()) {
            header('Location: index.php?page=' . (isAdmin() ? 'admin_dashboard' : 'patient_dashboard'));
            exit;
        }
        $pageTitle = 'Sign In — PulseCare';
        require __DIR__ . '/../views/auth/login.php';
    }

    public function login(): void {
        verifyCsrf();
        $email    = strtolower(sanitizeString($_POST['email'] ?? ''));
        $password = (string)($_POST['password'] ?? '');

        if ($email === '' || $password === '') {
            setFlash('danger', 'Please enter both your email address and password.');
            header('Location: index.php?page=login');
            exit;
        }

        try {
            $user = $this->userModel->findByEmail($email);
            if (!$user || !password_verify($password, $user['password_hash'])) {
                setFlash('danger', 'Invalid email or password.');
                header('Location: index.php?page=login');
                exit;
            }

            session_regenerate_id(true);
            $_SESSION['user_id']   = (int)$user['id'];
            $_SESSION['full_name'] = $user['full_name'];
            $_SESSION['email']     = $user['email'];
            $_SESSION['role']      = $user['role'];

            setFlash('success', 'Welcome back, ' . $user['full_name'] . '.');
            header('Location: index.php?page=' . ($user['role'] === 'admin' ? 'admin_dashboard' : 'patient_dashboard'));
            exit;
        } catch (Throwable $e) {
            error_log('Login error: ' . $e->getMessage());
            setFlash('danger', 'A system error occurred during sign in. Please try again.');
            header('Location: index.php?page=login');
            exit;
        }
    }

    public function showRegister(): void {
        if (isLoggedIn()) {
            header('Location: index.php?page=patient_dashboard');
            exit;
        }
        $pageTitle = 'Create Account — PulseCare';
        require __DIR__ . '/../views/auth/register.php';
    }

    public function register(): void {
        verifyCsrf();
        $fullName = sanitizeString($_POST['full_name'] ?? '');
        $email    = strtolower(sanitizeString($_POST['email'] ?? ''));
        $password = (string)($_POST['password'] ?? '');
        $confirm  = (string)($_POST['password_confirm'] ?? '');

        if ($fullName === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            setFlash('danger', 'Please provide your full name and a valid email address.');
            header('Location: index.php?page=register');
            exit;
        }

        if (strlen($password) < 6 || $password !== $confirm) {
            setFlash('danger', 'Password must be at least 6 characters and match confirmation.');
            header('Location: index.php?page=register');
            exit;
        }

        try {
            if ($this->userModel->findByEmail($email)) {
                setFlash('danger', 'An account with that email address already exists.');
                header('Location: index.php?page=register');
                exit;
            }

            $newId = $this->userModel->create($fullName, $email, $password, 'patient');
            session_regenerate_id(true);
            $_SESSION['user_id']   = $newId;
            $_SESSION['full_name'] = $fullName;
            $_SESSION['email']     = $email;
            $_SESSION['role']      = 'patient';

            setFlash('success', 'Account created! You can now schedule an appointment.');
            header('Location: index.php?page=patient_dashboard');
            exit;
        } catch (Throwable $e) {
            error_log('Registration error: ' . $e->getMessage());
            setFlash('danger', 'Unable to complete registration right now.');
            header('Location: index.php?page=register');
            exit;
        }
    }

    public function logout(): void {
        $_SESSION = [];
        session_destroy();
        session_start();
        setFlash('info', 'You have been signed out.');
        header('Location: index.php?page=login');
        exit;
    }
}
