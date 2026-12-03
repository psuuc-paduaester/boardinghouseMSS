<?php
/**
 * Student Controller
 * Boarding House Management System
 */

class StudentController {
    private $boardingHouseModel;
    private $reservationModel;
    private $paymentModel;
    private $feedbackModel;
    private $notificationModel;
    private $studentModel;
    
    public function __construct() {
        $this->boardingHouseModel = new BoardingHouse();
        $this->reservationModel = new Reservation();
        $this->paymentModel = new Payment();
        $this->feedbackModel = new Feedback();
        $this->notificationModel = new Notification();
        $this->studentModel = new Student();
    }
    
    /**
     * Dashboard
     */
    public function dashboard() {
        $userId = $_SESSION['user_id'];
        $student = $this->studentModel->getByUserId($userId);
        
        if (!$student) {
            showMessage('Student profile not found.', 'danger');
            redirect(BASE_URL);
        }
        
        $reservations = $this->reservationModel->getByStudentId($student['id']);
        $payments = $this->paymentModel->getByStudentId($student['id']);
        
        $stats = [
            'total_reservations' => count($reservations),
            'active_reservations' => count(array_filter($reservations, fn($r) => $r['status'] === 'approved')),
            'pending_reservations' => count(array_filter($reservations, fn($r) => $r['status'] === 'pending')),
            'balance' => $this->paymentModel->getStudentBalance($student['id']),
            'overdue_payments' => count(array_filter($payments, fn($p) => $p['status'] === 'overdue'))
        ];
        
        $data = [
            'title' => 'Dashboard',
            'page' => 'student',
            'student' => $student,
            'stats' => $stats,
            'reservations' => array_slice($reservations, 0, 5)
        ];
        
        views('student/dashboard', $data);
    }
    
    /**
     * Search boarding houses
     */
    public function search() {
        $search = sanitize($_GET['search'] ?? '');
        $filters = [];
        
        if (isset($_GET['within_radius'])) {
            $filters['within_radius'] = 1;
        }
        
        if (!empty($_GET['max_price'])) {
            $filters['max_price'] = floatval($_GET['max_price']);
        }
        
        if (!empty($_GET['amenities']) && is_array($_GET['amenities'])) {
            $filters['amenities'] = $_GET['amenities'];
        }
        
        $page = intval($_GET['page'] ?? 1);
        $limit = ITEMS_PER_PAGE;
        $offset = ($page - 1) * $limit;
        
        $boardingHouses = $this->boardingHouseModel->search($search, $filters, $limit, $offset);
        
        $data = [
            'title' => 'Search Boarding Houses',
            'page' => 'student',
            'boarding_houses' => $boardingHouses,
            'search' => $search,
            'filters' => $filters
        ];
        
        views('student/search', $data);
    }
    
    /**
     * View boarding house details
     */
    public function viewBoardingHouse($id) {
        $boardingHouse = $this->boardingHouseModel->getById($id);
        
        if (!$boardingHouse || $boardingHouse['accreditation_status'] !== 'approved' || !(int)$boardingHouse['is_active']) {
            showMessage('Boarding house not found.', 'danger');
            redirect(BASE_URL . '/student/search');
        }
        
        $roomModel = new Room();
        $rooms = $roomModel->getAvailable($id);
        
        $data = [
            'title' => $boardingHouse['name'],
            'page' => 'student',
            'boarding_house' => $boardingHouse,
            'rooms' => $rooms
        ];
        
        views('student/boarding_house', $data);
    }
    
    /**
     * Submit reservation request
     */
    public function submitReservation() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            redirect(BASE_URL . '/student/search');
        }
        
        if (!validateCSRFToken($_POST['csrf_token'] ?? '')) {
            showMessage('Invalid request.', 'danger');
            redirect(BASE_URL . '/student/search');
        }
        
        $userId = $_SESSION['user_id'];
        $student = $this->studentModel->getByUserId($userId);
        
        if (!$student) {
            showMessage('Student profile not found.', 'danger');
            redirect(BASE_URL);
        }
        
        $boardingHouseId = filter_var($_POST['boarding_house_id'] ?? null, FILTER_VALIDATE_INT);
        $roomId = filter_var($_POST['room_id'] ?? null, FILTER_VALIDATE_INT);
        $moveInDate = is_string($_POST['move_in_date'] ?? null) ? trim($_POST['move_in_date']) : '';
        $duration = intval($_POST['duration'] ?? 1);
        $notes = sanitize($_POST['notes'] ?? '');
        
        $boardingHouse = $boardingHouseId ? $this->boardingHouseModel->getById($boardingHouseId) : null;
        if (!$boardingHouse || $boardingHouse['accreditation_status'] !== 'approved' || !(int)$boardingHouse['is_active']) {
            showMessage('Boarding house not found.', 'danger');
            redirect(BASE_URL . '/student/search');
        }

        $room = $roomId ? (new Room())->getById($roomId) : null;
        $moveIn = DateTime::createFromFormat('!Y-m-d', $moveInDate);
        $dateErrors = DateTime::getLastErrors();
        if (!$room || (int)$room['boarding_house_id'] !== (int)$boardingHouseId || !(int)$room['is_available']
            || (int)$room['current_occupancy'] >= (int)$room['capacity'] || !$moveIn
            || ($dateErrors && ($dateErrors['warning_count'] || $dateErrors['error_count']))
            || $moveIn->format('Y-m-d') !== $moveInDate || $moveIn < new DateTime('today') || $duration < 1 || $duration > 24) {
            showMessage('Choose an available room, a valid move-in date, and a duration between 1 and 24 months.', 'danger');
            redirect(BASE_URL . '/index.php?page=student/boarding-house&id=' . (int)$boardingHouseId);
        }

        foreach ($this->reservationModel->getByStudentId($student['id']) as $existingReservation) {
            if (in_array($existingReservation['status'], ['pending', 'approved'], true)) {
                showMessage('You already have a pending or approved reservation.', 'warning');
                redirect(BASE_URL . '/index.php?page=student/reservations');
            }
        }
        
        $moveOut = clone $moveIn;
        $moveOut->add(new DateInterval('P' . $duration . 'M'));
        
        $reservationId = $this->reservationModel->create([
            'student_id' => $student['id'],
            'boarding_house_id' => $boardingHouseId,
            'room_id' => $roomId,
            'move_in_date' => $moveInDate,
            'move_out_date' => $moveOut->format('Y-m-d'),
            'duration_months' => $duration,
            'notes' => $notes,
            'status' => 'pending'
        ]);
        
        if ($reservationId) {
            $owner = (new Owner())->getById($boardingHouse['owner_id']);
            if ($owner) {
                $user = (new User())->getById($owner['user_id']);
                if ($user) {
                    $this->notificationModel->send(
                        $user['id'],
                        'New Reservation Request',
                        'You have a new reservation request from ' . $student['first_name'] . ' ' . $student['last_name'],
                        'info'
                    );
                }
            }
            
            logActivity($userId, 'submit_reservation', 'Reservation submitted for BH #' . $boardingHouseId);
            showMessage('Reservation request submitted successfully!', 'success');
        } else {
            showMessage('Failed to submit reservation. Please try again.', 'danger');
        }
        
        redirect(BASE_URL . '/index.php?page=student/reservations');
    }
    
    /**
     * My reservations
     */
    public function myReservations() {
        $userId = $_SESSION['user_id'];
        $student = $this->studentModel->getByUserId($userId);
        
        if (!$student) {
            showMessage('Student profile not found.', 'danger');
            redirect(BASE_URL);
        }
        
        $status = sanitize($_GET['status'] ?? '');
        $filters = ['student_id' => $student['id']];
        if ($status) {
            $filters['status'] = $status;
        }
        
        $reservations = $this->reservationModel->getAll($filters);
        
        $data = [
            'title' => 'My Reservations',
            'page' => 'student',
            'reservations' => $reservations,
            'status_filter' => $status
        ];
        
        views('student/reservations', $data);
    }
    
    /**
     * My payments
     */
    public function myPayments() {
        $userId = $_SESSION['user_id'];
        $student = $this->studentModel->getByUserId($userId);
        
        if (!$student) {
            showMessage('Student profile not found.', 'danger');
            redirect(BASE_URL);
        }
        
        $payments = $this->paymentModel->getByStudentId($student['id']);
        
        $data = [
            'title' => 'My Payments',
            'page' => 'student',
            'payments' => $payments,
            'balance' => $this->paymentModel->getStudentBalance($student['id'])
        ];
        
        views('student/payments', $data);
    }
    
    /**
     * Submit feedback
     */
    public function submitFeedback() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            redirect(BASE_URL . '/student/search');
        }
        
        if (!validateCSRFToken($_POST['csrf_token'] ?? '')) {
            showMessage('Invalid request.', 'danger');
            redirect(BASE_URL . '/student/search');
        }
        
        $userId = $_SESSION['user_id'];
        $student = $this->studentModel->getByUserId($userId);
        
        if (!$student) {
            showMessage('Student profile not found.', 'danger');
            redirect(BASE_URL);
        }
        
        $boardingHouseId = intval($_POST['boarding_house_id']);
        $rating = intval($_POST['rating']);
        $comment = sanitize($_POST['comment']);
        
        if ($this->feedbackModel->hasReviewed($student['id'], $boardingHouseId)) {
            showMessage('You have already reviewed this boarding house.', 'warning');
            redirect(BASE_URL . '/index.php?page=student/boarding-house&id=' . $boardingHouseId);
        }
        
        if ($rating < 1 || $rating > 5) {
            showMessage('Please provide a valid rating (1-5).', 'warning');
            redirect(BASE_URL . '/index.php?page=student/boarding-house&id=' . $boardingHouseId);
        }
        
        $feedbackId = $this->feedbackModel->create([
            'student_id' => $student['id'],
            'boarding_house_id' => $boardingHouseId,
            'rating' => $rating,
            'comment' => $comment,
            'status' => 'pending'
        ]);
        
        if ($feedbackId) {
            showMessage('Thank you for your feedback! It will be reviewed by the admin.', 'success');
        } else {
            showMessage('Failed to submit feedback. Please try again.', 'danger');
        }
        
        redirect(BASE_URL . '/index.php?page=student/boarding-house&id=' . $boardingHouseId);
    }
    
    /**
     * Profile
     */
    public function profile() {
        $userId = $_SESSION['user_id'];
        $student = $this->studentModel->getByUserId($userId);
        
        if (!$student) {
            showMessage('Student profile not found.', 'danger');
            redirect(BASE_URL);
        }
        
        $data = [
            'title' => 'My Profile',
            'page' => 'student',
            'student' => $student
        ];
        
        views('student/profile', $data);
    }
    
    /**
     * Update profile
     */
    public function updateProfile() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            redirect(BASE_URL . '/student/profile');
        }
        
        if (!validateCSRFToken($_POST['csrf_token'] ?? '')) {
            showMessage('Invalid request.', 'danger');
            redirect(BASE_URL . '/student/profile');
        }
        
        $userId = $_SESSION['user_id'];
        $student = $this->studentModel->getByUserId($userId);
        
        if (!$student) {
            showMessage('Student profile not found.', 'danger');
            redirect(BASE_URL);
        }
        
        $data = [
            'first_name' => sanitize($_POST['first_name']),
            'last_name' => sanitize($_POST['last_name']),
            'middle_name' => sanitize($_POST['middle_name'] ?? ''),
            'phone' => sanitize($_POST['phone']),
            'address' => sanitize($_POST['address']),
            'course' => sanitize($_POST['course']),
            'year_level' => intval($_POST['year_level']),
            'gender' => sanitize($_POST['gender'] ?? 'other'),
            'date_of_birth' => sanitize($_POST['date_of_birth'] ?? ''),
            'emergency_contact_name' => sanitize($_POST['emergency_contact_name'] ?? ''),
            'emergency_contact_phone' => sanitize($_POST['emergency_contact_phone'] ?? '')
        ];
        
        if ($this->studentModel->update($student['id'], $data)) {
            logActivity($userId, 'update_profile', 'Profile updated');
            showMessage('Profile updated successfully!', 'success');
        } else {
            showMessage('Failed to update profile. Please try again.', 'danger');
        }
        
        redirect(BASE_URL . '/student/profile');
    }
    
    /**
     * Get notifications (AJAX)
     */
    public function getNotifications() {
        $userId = $_SESSION['user_id'];
        $notifications = $this->notificationModel->getByUserId($userId);
        $unreadCount = $this->notificationModel->getUnreadCount($userId);
        
        jsonResponse([
            'notifications' => $notifications,
            'unread_count' => $unreadCount
        ]);
    }
    
    /**
     * Mark notification as read
     */
    public function markNotificationRead($id) {
        $userId = $_SESSION['user_id'];
        $notification = $this->notificationModel->getById($id);
        
        if ($notification && $notification['user_id'] == $userId) {
            $this->notificationModel->markAsRead($id);
        }
        
        jsonResponse(['success' => true]);
    }
}
