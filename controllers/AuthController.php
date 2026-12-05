<?php

class AuthController {
    private $userModel;

    public function __construct() {
        $this->userModel = new User();
    }

    public function handleLogin() {
        $loginPage = BASE_URL . '/index.php?page=auth/login';
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            redirect($loginPage);
        }

        if (!validateCSRFToken($_POST['csrf_token'] ?? '')) {
            unset($_SESSION['login_identifier']);
            showMessage('Invalid request. Please try again.', 'danger');
            redirect($loginPage);
        }

        $identifier = normalizeLoginIdentifier($_POST['email'] ?? '');
        $submittedPassword = $_POST['password'] ?? null;
        if (!validateLoginIdentifier($identifier)
            || !is_string($submittedPassword)
            || $submittedPassword === ''
            || strlen($submittedPassword) > 4096) {
            $this->preserveLoginIdentifier($identifier);
            showMessage('Enter a valid email address or account ID and password.', 'warning');
            redirect($loginPage);
        }
        $password = $submittedPassword;

        $user = $this->userModel->getByEmail($identifier);
        if (!$user) {
            $this->preserveLoginIdentifier($identifier);
            showMessage('No account was found with that email address or account ID.', 'warning');
            redirect($loginPage);
        }

        $lockRemaining = $this->userModel->getLoginLockRemainingSeconds($user['id']);
        if ($lockRemaining > 0) {
            $this->preserveLoginIdentifier($identifier);
            showMessage("Too many incorrect password attempts. Try again in {$lockRemaining} seconds.", 'danger');
            redirect($loginPage);
        }

        $authenticatedUser = $this->userModel->verifyUserPassword($user, $password);
        if (!$authenticatedUser) {
            try {
                $attemptRecorded = $this->userModel->recordFailedLoginAttempt($user['id']);
            } catch (RuntimeException $e) {
                error_log('BHMSS failed login attempt could not be recorded: ' . $e->getMessage());
                $this->preserveLoginIdentifier($identifier);
                showMessage('Sign-in could not be completed. Please try again.', 'danger');
                redirect($loginPage);
            }
            if (!$attemptRecorded) {
                $this->preserveLoginIdentifier($identifier);
                showMessage('Sign-in could not be completed. Please try again.', 'danger');
                redirect($loginPage);
            }

            $this->preserveLoginIdentifier($identifier);
            $lockRemaining = $this->userModel->getLoginLockRemainingSeconds($user['id']);
            $message = 'Wrong password. Please try again.';
            if ($lockRemaining > 0) {
                $message = "Wrong password. You have reached the attempt limit. Try again in {$lockRemaining} seconds.";
            }
            showMessage($message, 'danger');
            redirect($loginPage);
        }

        if ($authenticatedUser['status'] !== 'active') {
            $this->userModel->clearLoginAttempts($authenticatedUser['id']);
            $this->preserveLoginIdentifier($identifier);
            showMessage('Your account is not active. Please contact the administrator.', 'warning');
            redirect($loginPage);
        }

        if (!$this->userModel->clearLoginAttempts($authenticatedUser['id'])) {
            $this->preserveLoginIdentifier($identifier);
            showMessage('Sign-in could not be completed. Please try again.', 'danger');
            redirect($loginPage);
        }

        unset($_SESSION['login_identifier']);
        session_regenerate_id(true);
        $_SESSION['user_id'] = $authenticatedUser['id'];
        $_SESSION['user_role'] = $authenticatedUser['role'];
        $_SESSION['user_email'] = $authenticatedUser['email'];
        $_SESSION['login_time'] = time();
        $_SESSION['last_activity'] = time();

        logActivity($authenticatedUser['id'], 'login', 'User logged in');
        redirect($this->getDashboardUrl($authenticatedUser['role']));
    }

    private function preserveLoginIdentifier($identifier) {
        if (validateLoginIdentifier($identifier)) {
            $_SESSION['login_identifier'] = $identifier;
            return;
        }

        unset($_SESSION['login_identifier']);
    }

    private function getDashboardUrl($role) {
        switch ($role) {
            case 'admin':
                return BASE_URL . '/admin/dashboard';
            case 'owner':
                return BASE_URL . '/owner/dashboard';
            case 'student':
                return BASE_URL . '/student/dashboard';
            default:
                throw new LogicException('Authenticated user has an unsupported role.');
        }
    }
}
