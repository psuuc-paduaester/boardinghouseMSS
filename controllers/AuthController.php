<?php
/**
 * Auth Controller
 * Boarding House Management System
 */

class AuthController {
    private $userModel;
    private $studentModel;
    private $ownerModel;
    
    public function __construct() {
        $this->userModel = new User();
        $this->studentModel = new Student();
        $this->ownerModel = new Owner();
    }
    
    /**
     * Show login page
     */
    public function login() {
        if (isLoggedIn()) {
            redirect($this->getDashboardUrl());
        }
        
        $data = [
            'title' => 'Login',
            'page' => 'auth'
        ];
        
        views('auth/login', $data);
    }
    
    /**
     * Handle login
     */
    public function handleLogin() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            redirect(BASE_URL . '/login');
        }
        
        // Validate CSRF
        if (!validateCSRFToken($_POST['csrf_token'] ?? '')) {
            showMessage('Invalid request. Please try again.', 'danger');
            redirect(BASE_URL . '/login');
        }
        
        $email = sanitize($_POST['email']);
        $password = is_string($_POST['password'] ?? null) ? $_POST['password'] : '';
        
        // Validate input
        if (empty($email) || empty($password)) {
            showMessage('Please enter email and password.', 'warning');
            redirect(BASE_URL . '/login');
        }
        
        // Verify credentials
        $user = $this->userModel->verifyPassword($email, $password);
        
        if (!$user) {
            showMessage('Invalid email or password.', 'danger');
            redirect(BASE_URL . '/login');
        }
        
        // Check if user is active
        if ($user['status'] !== 'active') {
            showMessage('Your account is not active. Please contact the administrator.', 'warning');
            redirect(BASE_URL . '/login');
        }
        
        // Set session
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_role'] = $user['role'];
        $_SESSION['user_email'] = $user['email'];
        
        // Log activity
        logActivity($user['id'], 'login', 'User logged in');
        
        // Redirect to dashboard
        redirect($this->getDashboardUrl());
    }
    
    /**
     * Show registration page
     */
    public function register() {
        if (isLoggedIn()) {
            redirect($this->getDashboardUrl());
        }
        
        $data = [
            'title' => 'Register',
            'page' => 'auth'
        ];
        
        views('auth/register', $data);
    }
    
    /**
     * Handle student registration
     */
    public function handleRegister() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            redirect(BASE_URL . '/register');
        }
        
        // Validate CSRF
        if (!validateCSRFToken($_POST['csrf_token'] ?? '')) {
            showMessage('Invalid request. Please try again.', 'danger');
            redirect(BASE_URL . '/register');
        }
        
        $data = [
            'email' => sanitize($_POST['email']),
            'password' => $_POST['password'],
            'confirm_password' => $_POST['confirm_password'],
            'first_name' => sanitize($_POST['first_name']),
            'last_name' => sanitize($_POST['last_name']),
            'middle_name' => sanitize($_POST['middle_name'] ?? ''),
            'student_id' => sanitize($_POST['student_id']),
            'phone' => sanitize($_POST['phone']),
            'address' => sanitize($_POST['address']),
            'course' => sanitize($_POST['course']),
            'year_level' => intval($_POST['year_level']),
            'gender' => sanitize($_POST['gender'] ?? 'other'),
            'date_of_birth' => sanitize($_POST['date_of_birth'] ?? ''),
            'emergency_contact_name' => sanitize($_POST['emergency_contact_name'] ?? ''),
            'emergency_contact_phone' => sanitize($_POST['emergency_contact_phone'] ?? ''),
            'is_unifast_scholar' => isset($_POST['is_unifast_scholar']) ? 1 : 0
        ];
        
        // Validate input
        $errors = $this->validateRegistration($data);
        
        if (!empty($errors)) {
            foreach ($errors as $error) {
                showMessage($error, 'warning');
            }
            redirect(BASE_URL . '/register');
        }
        
        // Check if email exists
        if ($this->userModel->emailExists($data['email'])) {
            showMessage('Email already registered.', 'danger');
            redirect(BASE_URL . '/register');
        }
        
        // Check if student ID exists
        if ($this->studentModel->studentIdExists($data['student_id'])) {
            showMessage('Student ID already registered.', 'danger');
            redirect(BASE_URL . '/register');
        }
        
        // Create user
        $userId = $this->userModel->create([
            'role' => 'student',
            'email' => $data['email'],
            'password' => $data['password'],
            'status' => 'active'
        ]);
        
        if (!$userId) {
            showMessage('Registration failed. Please try again.', 'danger');
            redirect(BASE_URL . '/register');
        }
        
        // Create student profile
        $studentData = [
            'user_id' => $userId,
            'student_id' => $data['student_id'],
            'first_name' => $data['first_name'],
            'last_name' => $data['last_name'],
            'middle_name' => $data['middle_name'],
            'phone' => $data['phone'],
            'address' => $data['address'],
            'course' => $data['course'],
            'year_level' => $data['year_level'],
            'gender' => $data['gender'],
            'date_of_birth' => $data['date_of_birth'],
            'emergency_contact_name' => $data['emergency_contact_name'],
            'emergency_contact_phone' => $data['emergency_contact_phone'],
            'is_unifast_scholar' => $data['is_unifast_scholar']
        ];
        
        $this->studentModel->create($studentData);
        
        // Log activity
        logActivity($userId, 'register', 'Student registered');
        
        showMessage('Registration successful! You can now login.', 'success');
        redirect(BASE_URL . '/login');
    }
    
    /**
     * Show owner registration page
     */
    public function registerOwner() {
        if (isLoggedIn()) {
            redirect($this->getDashboardUrl());
        }
        
        $data = [
            'title' => 'Boarding House Owner Registration',
            'page' => 'auth'
        ];
        
        views('auth/register_owner', $data);
    }
    
    /**
     * Handle owner registration
     */
    public function handleRegisterOwner() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            redirect(BASE_URL . '/register-owner');
        }
        
        // Validate CSRF
        if (!validateCSRFToken($_POST['csrf_token'] ?? '')) {
            showMessage('Invalid request. Please try again.', 'danger');
            redirect(BASE_URL . '/register-owner');
        }
        
        $data = [
            'email' => sanitize($_POST['email']),
            'password' => $_POST['password'],
            'confirm_password' => $_POST['confirm_password'],
            'first_name' => sanitize($_POST['first_name']),
            'last_name' => sanitize($_POST['last_name']),
            'middle_name' => sanitize($_POST['middle_name'] ?? ''),
            'phone' => sanitize($_POST['phone']),
            'address' => sanitize($_POST['address']),
            'gender' => sanitize($_POST['gender'] ?? 'other'),
            'date_of_birth' => sanitize($_POST['date_of_birth'] ?? ''),
            'id_card_number' => sanitize($_POST['id_card_number'] ?? '')
        ];
        
        // Validate input
        $errors = $this->validateOwnerRegistration($data);
        
        if (!empty($errors)) {
            foreach ($errors as $error) {
                showMessage($error, 'warning');
            }
            redirect(BASE_URL . '/register-owner');
        }
        
        // Check if email exists
        if ($this->userModel->emailExists($data['email'])) {
            showMessage('Email already registered.', 'danger');
            redirect(BASE_URL . '/register-owner');
        }
        
        // Create user (pending approval)
        $userId = $this->userModel->create([
            'role' => 'owner',
            'email' => $data['email'],
            'password' => $data['password'],
            'status' => 'pending'
        ]);
        
        if (!$userId) {
            showMessage('Registration failed. Please try again.', 'danger');
            redirect(BASE_URL . '/register-owner');
        }
        
        // Create owner profile
        $ownerData = [
            'user_id' => $userId,
            'first_name' => $data['first_name'],
            'last_name' => $data['last_name'],
            'middle_name' => $data['middle_name'],
            'phone' => $data['phone'],
            'address' => $data['address'],
            'gender' => $data['gender'],
            'date_of_birth' => $data['date_of_birth'],
            'id_card_number' => $data['id_card_number']
        ];
        
        $this->ownerModel->create($ownerData);
        
        // Log activity
        logActivity($userId, 'register_owner', 'Boarding house owner registered');
        
        showMessage('Registration submitted! Your account is pending approval by the administrator.', 'success');
        redirect(BASE_URL . '/login');
    }
    
    /**
     * Logout
     */
    public function logout() {
        if (isset($_SESSION['user_id'])) {
            logActivity($_SESSION['user_id'], 'logout', 'User logged out');
        }
        
        // Destroy session
        session_unset();
        session_destroy();
        
        showMessage('You have been logged out.', 'info');
        redirect(BASE_URL . '/login');
    }
    
    /**
     * Validate registration
     */
    private function validateRegistration($data) {
        $errors = [];
        
        if (empty($data['email']) || !filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
            $errors[] = 'Please enter a valid email address.';
        }
        
        $passwordValidation = validatePassword($data['password']);
        if ($passwordValidation !== true) {
            $errors = array_merge($errors, $passwordValidation);
        }
        
        if ($data['password'] !== $data['confirm_password']) {
            $errors[] = 'Passwords do not match.';
        }
        
        if (empty($data['first_name']) || empty($data['last_name'])) {
            $errors[] = 'Please enter your full name.';
        }
        
        if (empty($data['student_id'])) {
            $errors[] = 'Please enter your student ID.';
        }
        
        return $errors;
    }
    
    /**
     * Validate owner registration
     */
    private function validateOwnerRegistration($data) {
        $errors = [];
        
        if (empty($data['email']) || !filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
            $errors[] = 'Please enter a valid email address.';
        }
        
        $passwordValidation = validatePassword($data['password']);
        if ($passwordValidation !== true) {
            $errors = array_merge($errors, $passwordValidation);
        }
        
        if ($data['password'] !== $data['confirm_password']) {
            $errors[] = 'Passwords do not match.';
        }
        
        if (empty($data['first_name']) || empty($data['last_name'])) {
            $errors[] = 'Please enter your full name.';
        }
        
        if (empty($data['phone'])) {
            $errors[] = 'Please enter your phone number.';
        }
        
        return $errors;
    }
    
    /**
     * Get dashboard URL based on role
     */
    private function getDashboardUrl() {
        $role = $_SESSION['user_role'] ?? '';
        
        switch ($role) {
            case 'admin':
                return BASE_URL . '/admin/dashboard';
            case 'owner':
                return BASE_URL . '/owner/dashboard';
            case 'student':
            default:
                return BASE_URL . '/student/dashboard';
        }
    }
}
