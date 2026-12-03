<?php
/**
 * Owner Controller
 * Boarding House Management System
 */

class OwnerController {
    private $boardingHouseModel;
    private $roomModel;
    private $reservationModel;
    private $paymentModel;
    private $feedbackModel;
    private $notificationModel;
    private $ownerModel;
    
    public function __construct() {
        $this->boardingHouseModel = new BoardingHouse();
        $this->roomModel = new Room();
        $this->reservationModel = new Reservation();
        $this->paymentModel = new Payment();
        $this->feedbackModel = new Feedback();
        $this->notificationModel = new Notification();
        $this->ownerModel = new Owner();
    }
    
    /**
     * Dashboard
     */
    public function dashboard() {
        $userId = $_SESSION['user_id'];
        $owner = $this->ownerModel->getByUserId($userId);
        
        if (!$owner) {
            showMessage('Owner profile not found.', 'danger');
            redirect(BASE_URL);
        }
        
        $boardingHouse = $this->boardingHouseModel->getByOwnerId($owner['id']);
        
        $stats = [
            'boarding_house' => $boardingHouse,
            'pending_reservations' => 0,
            'active_tenants' => 0,
            'monthly_revenue' => 0,
            'unread_messages' => 0
        ];
        
        if ($boardingHouse) {
            $reservations = $this->reservationModel->getByBoardingHouseId($boardingHouse['id']);
            $stats['pending_reservations'] = count(array_filter($reservations, fn($r) => $r['status'] === 'pending'));
            $stats['active_tenants'] = count(array_filter($reservations, fn($r) => $r['status'] === 'approved'));
            
            $payments = $this->paymentModel->getByBoardingHouseId($boardingHouse['id']);
            $stats['monthly_revenue'] = array_sum(array_map(fn($p) => $p['amount_paid'] ?? 0, $payments));
        }
        
        $data = [
            'title' => 'Dashboard',
            'page' => 'owner',
            'owner' => $owner,
            'stats' => $stats,
            'boarding_house' => $boardingHouse
        ];
        
        views('owner/dashboard', $data);
    }
    
    /**
     * Manage boarding house
     */
    public function manageBoardingHouse() {
        $userId = $_SESSION['user_id'];
        $owner = $this->ownerModel->getByUserId($userId);
        
        if (!$owner) {
            showMessage('Owner profile not found.', 'danger');
            redirect(BASE_URL);
        }
        
        $boardingHouse = $this->boardingHouseModel->getByOwnerId($owner['id']);
        
        $data = [
            'title' => 'Manage Boarding House',
            'page' => 'owner',
            'boarding_house' => $boardingHouse
        ];
        
        views('owner/boarding_house', $data);
    }
    
    /**
     * Save boarding house
     */
    public function saveBoardingHouse() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            redirect(BASE_URL . '/owner/boarding-house');
        }
        
        if (!validateCSRFToken($_POST['csrf_token'] ?? '')) {
            showMessage('Invalid request.', 'danger');
            redirect(BASE_URL . '/owner/boarding-house');
        }
        
        $userId = $_SESSION['user_id'];
        $owner = $this->ownerModel->getByUserId($userId);
        
        if (!$owner) {
            showMessage('Owner profile not found.', 'danger');
            redirect(BASE_URL);
        }
        
        $existingBh = $this->boardingHouseModel->getByOwnerId($owner['id']);
        
        $data = [
            'name' => sanitize($_POST['name']),
            'address' => sanitize($_POST['address']),
            'barangay' => sanitize($_POST['barangay']),
            'latitude' => sanitize($_POST['latitude']),
            'longitude' => sanitize($_POST['longitude']),
            'description' => sanitize($_POST['description']),
            'rules' => sanitize($_POST['rules']),
            'amenities' => $_POST['amenities'] ?? [],
            'rental_single' => floatval($_POST['rental_single'] ?? 0),
            'rental_double' => floatval($_POST['rental_double'] ?? 0),
            'rental_triple' => floatval($_POST['rental_triple'] ?? 0),
            'contact_person' => sanitize($_POST['contact_person']),
            'contact_phone' => sanitize($_POST['contact_phone'])
        ];
        
        if ($existingBh) {
            $this->boardingHouseModel->update($existingBh['id'], $data);
            showMessage('Boarding house updated successfully!', 'success');
        } else {
            $data['owner_id'] = $owner['id'];
            $data['accreditation_status'] = 'pending';
            $this->boardingHouseModel->create($data);
            showMessage('Boarding house submitted for accreditation!', 'success');
        }
        
        logActivity($userId, 'save_boarding_house', 'Boarding house saved');
        redirect(BASE_URL . '/owner/boarding-house');
    }
    
    /**
     * Manage rooms
     */
    public function manageRooms() {
        $userId = $_SESSION['user_id'];
        $owner = $this->ownerModel->getByUserId($userId);
        
        if (!$owner) {
            showMessage('Owner profile not found.', 'danger');
            redirect(BASE_URL);
        }
        
        $boardingHouse = $this->boardingHouseModel->getByOwnerId($owner['id']);
        
        if (!$boardingHouse) {
            showMessage('Please set up your boarding house first.', 'warning');
            redirect(BASE_URL . '/owner/boarding-house');
        }
        
        $rooms = $this->roomModel->getByBoardingHouseId($boardingHouse['id']);
        
        $data = [
            'title' => 'Manage Rooms',
            'page' => 'owner',
            'boarding_house' => $boardingHouse,
            'rooms' => $rooms
        ];
        
        views('owner/rooms', $data);
    }
    
    /**
     * Save room
     */
    public function saveRoom() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            redirect(BASE_URL . '/owner/rooms');
        }
        
        if (!validateCSRFToken($_POST['csrf_token'] ?? '')) {
            showMessage('Invalid request.', 'danger');
            redirect(BASE_URL . '/owner/rooms');
        }
        
        $userId = $_SESSION['user_id'];
        $owner = $this->ownerModel->getByUserId($userId);
        
        if (!$owner) {
            showMessage('Owner profile not found.', 'danger');
            redirect(BASE_URL);
        }
        
        $boardingHouse = $this->boardingHouseModel->getByOwnerId($owner['id']);
        
        if (!$boardingHouse) {
            showMessage('Please set up your boarding house first.', 'warning');
            redirect(BASE_URL . '/owner/boarding-house');
        }
        
        $roomId = intval($_POST['room_id'] ?? 0);
        
        $data = [
            'boarding_house_id' => $boardingHouse['id'],
            'room_number' => sanitize($_POST['room_number']),
            'room_type' => sanitize($_POST['room_type']),
            'floor' => intval($_POST['floor'] ?? 1),
            'capacity' => intval($_POST['capacity']),
            'price' => floatval($_POST['price']),
            'description' => sanitize($_POST['description'] ?? ''),
            'amenities' => $_POST['amenities'] ?? []
        ];
        
        if ($roomId > 0) {
            $this->roomModel->update($roomId, $data);
            showMessage('Room updated successfully!', 'success');
        } else {
            $data['current_occupancy'] = 0;
            $data['is_available'] = 1;
            $this->roomModel->create($data);
            showMessage('Room added successfully!', 'success');
        }
        
        logActivity($userId, 'save_room', 'Room saved');
        redirect(BASE_URL . '/owner/rooms');
    }
    
    /**
     * Delete room
     */
    public function deleteRoom($id) {
        $userId = $_SESSION['user_id'];
        $owner = $this->ownerModel->getByUserId($userId);
        
        if (!$owner) {
            redirect(BASE_URL);
        }
        
        $boardingHouse = $this->boardingHouseModel->getByOwnerId($owner['id']);
        
        if ($boardingHouse) {
            $room = $this->roomModel->getById($id);
            if ($room && $room['boarding_house_id'] == $boardingHouse['id']) {
                $this->roomModel->delete($id);
                showMessage('Room deleted successfully!', 'success');
            }
        }
        
        redirect(BASE_URL . '/owner/rooms');
    }
    
    /**
     * Manage reservations
     */
    public function manageReservations() {
        $userId = $_SESSION['user_id'];
        $owner = $this->ownerModel->getByUserId($userId);
        
        if (!$owner) {
            showMessage('Owner profile not found.', 'danger');
            redirect(BASE_URL);
        }
        
        $boardingHouse = $this->boardingHouseModel->getByOwnerId($owner['id']);
        
        if (!$boardingHouse) {
            showMessage('Please set up your boarding house first.', 'warning');
            redirect(BASE_URL . '/owner/boarding-house');
        }
        
        $status = sanitize($_GET['status'] ?? '');
        $filters = ['boarding_house_id' => $boardingHouse['id']];
        if ($status) {
            $filters['status'] = $status;
        }
        
        $reservations = $this->reservationModel->getAll($filters);
        
        $data = [
            'title' => 'Manage Reservations',
            'page' => 'owner',
            'boarding_house' => $boardingHouse,
            'reservations' => $reservations,
            'status_filter' => $status
        ];
        
        views('owner/reservations', $data);
    }
    
    /**
     * Handle reservation action
     */
    public function handleReservation() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            redirect(BASE_URL . '/owner/reservations');
        }
        
        if (!validateCSRFToken($_POST['csrf_token'] ?? '')) {
            showMessage('Invalid request.', 'danger');
            redirect(BASE_URL . '/owner/reservations');
        }
        
        $userId = $_SESSION['user_id'];
        $reservationId = intval($_POST['reservation_id']);
        $action = sanitize($_POST['action']);
        $notes = sanitize($_POST['notes'] ?? '');
        
        $reservation = $this->reservationModel->getById($reservationId);
        
        if (!$reservation) {
            showMessage('Reservation not found.', 'danger');
            redirect(BASE_URL . '/owner/reservations');
        }
        
        $owner = $this->ownerModel->getByUserId($userId);
        $boardingHouse = $this->boardingHouseModel->getByOwnerId($owner['id']);
        
        if ($boardingHouse['id'] != $reservation['boarding_house_id']) {
            showMessage('Unauthorized action.', 'danger');
            redirect(BASE_URL . '/owner/reservations');
        }
        
        if ($action === 'approve') {
            $this->reservationModel->approve($reservationId, $userId, $notes);
            
            // Notify student
            $student = (new Student())->getById($reservation['student_id']);
            $user = (new User())->getById($student['user_id']);
            if ($user) {
                $this->notificationModel->send($user['id'], 'Reservation Approved', 'Your reservation has been approved!', 'success');
            }
            
            showMessage('Reservation approved!', 'success');
        } elseif ($action === 'reject') {
            $this->reservationModel->reject($reservationId, $userId, $notes);
            
            // Notify student
            $student = (new Student())->getById($reservation['student_id']);
            $user = (new User())->getById($student['user_id']);
            if ($user) {
                $this->notificationModel->send($user['id'], 'Reservation Rejected', 'Your reservation has been rejected.', 'danger');
            }
            
            showMessage('Reservation rejected.', 'info');
        } elseif ($action === 'cancel') {
            $this->reservationModel->cancel($reservationId);
            showMessage('Reservation cancelled.', 'info');
        }
        
        logActivity($userId, 'handle_reservation', 'Reservation ' . $reservationId . ' ' . $action);
        redirect(BASE_URL . '/owner/reservations');
    }
    
    /**
     * Manage payments
     */
    public function managePayments() {
        $userId = $_SESSION['user_id'];
        $owner = $this->ownerModel->getByUserId($userId);
        
        if (!$owner) {
            showMessage('Owner profile not found.', 'danger');
            redirect(BASE_URL);
        }
        
        $boardingHouse = $this->boardingHouseModel->getByOwnerId($owner['id']);
        
        if (!$boardingHouse) {
            showMessage('Please set up your boarding house first.', 'warning');
            redirect(BASE_URL . '/owner/boarding-house');
        }
        
        $payments = $this->paymentModel->getByBoardingHouseId($boardingHouse['id']);
        $eligibleReservations = $this->reservationModel->getActive($boardingHouse['id']);
        
        $data = [
            'title' => 'Manage Payments',
            'page' => 'owner',
            'boarding_house' => $boardingHouse,
            'payments' => $payments,
            'eligible_reservations' => $eligibleReservations
        ];
        
        views('owner/payments', $data);
    }
    
    /**
     * Record payment
     */
    public function recordPayment() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            redirect(BASE_URL . '/owner/payments');
        }
        
        if (!validateCSRFToken($_POST['csrf_token'] ?? '')) {
            showMessage('Invalid request.', 'danger');
            redirect(BASE_URL . '/owner/payments');
        }
        
        $userId = $_SESSION['user_id'];
        $paymentId = filter_var($_POST['payment_id'] ?? null, FILTER_VALIDATE_INT);
        $amount = filter_var($_POST['amount'] ?? null, FILTER_VALIDATE_FLOAT);
        $method = sanitize($_POST['payment_method']);
        $reference = sanitize($_POST['reference_number'] ?? '');
        $notes = sanitize($_POST['notes'] ?? '');

        $owner = $this->ownerModel->getByUserId($userId);
        $boardingHouse = $owner ? $this->boardingHouseModel->getByOwnerId($owner['id']) : null;
        $payment = $paymentId ? $this->paymentModel->getById($paymentId) : null;
        if ($amount === false || $amount <= 0 || !$boardingHouse || !$payment
            || (int)$payment['boarding_house_id'] !== (int)$boardingHouse['id']
            || $payment['approval_status'] !== 'approved'
            || $amount > max(0, $this->paymentModel->getTotalDue($payment) - (float)($payment['amount_paid'] ?? 0))) {
            showMessage('Payment not found or amount exceeds the remaining approved balance.', 'danger');
            redirect(BASE_URL . '/owner/payments');
        }
        
        if ($this->paymentModel->recordPayment($paymentId, $amount, $method, $reference, $notes)) {
            $payment = $this->paymentModel->getById($paymentId);
            $student = (new Student())->getById($payment['student_id']);
            $user = (new User())->getById($student['user_id']);
            
            if ($user) {
                $this->notificationModel->send($user['id'], 'Payment Recorded', 'Your payment has been recorded.', 'success');
            }
            
            showMessage('Payment recorded successfully!', 'success');
            logActivity($userId, 'record_payment', 'Payment ' . $paymentId . ' recorded');
        } else {
            showMessage('Failed to record payment.', 'danger');
        }
        
        redirect(BASE_URL . '/owner/payments');
    }
    
    /**
     * View feedback
     */
    public function viewFeedback() {
        $userId = $_SESSION['user_id'];
        $owner = $this->ownerModel->getByUserId($userId);
        
        if (!$owner) {
            showMessage('Owner profile not found.', 'danger');
            redirect(BASE_URL);
        }
        
        $boardingHouse = $this->boardingHouseModel->getByOwnerId($owner['id']);
        
        if (!$boardingHouse) {
            showMessage('Please set up your boarding house first.', 'warning');
            redirect(BASE_URL . '/owner/boarding-house');
        }
        
        $feedback = $this->feedbackModel->getByBoardingHouseId($boardingHouse['id']);
        
        $data = [
            'title' => 'Feedback & Ratings',
            'page' => 'owner',
            'boarding_house' => $boardingHouse,
            'feedback' => $feedback
        ];
        
        views('owner/feedback', $data);
    }
    
    /**
     * Profile
     */
    public function profile() {
        $userId = $_SESSION['user_id'];
        $owner = $this->ownerModel->getByUserId($userId);
        
        if (!$owner) {
            showMessage('Owner profile not found.', 'danger');
            redirect(BASE_URL);
        }
        
        $data = [
            'title' => 'My Profile',
            'page' => 'owner',
            'owner' => $owner
        ];
        
        views('owner/profile', $data);
    }
    
    /**
     * Update profile
     */
    public function updateProfile() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            redirect(BASE_URL . '/owner/profile');
        }
        
        if (!validateCSRFToken($_POST['csrf_token'] ?? '')) {
            showMessage('Invalid request.', 'danger');
            redirect(BASE_URL . '/owner/profile');
        }
        
        $userId = $_SESSION['user_id'];
        $owner = $this->ownerModel->getByUserId($userId);
        
        if (!$owner) {
            showMessage('Owner profile not found.', 'danger');
            redirect(BASE_URL);
        }
        
        $data = [
            'first_name' => sanitize($_POST['first_name']),
            'last_name' => sanitize($_POST['last_name']),
            'middle_name' => sanitize($_POST['middle_name'] ?? ''),
            'phone' => sanitize($_POST['phone']),
            'address' => sanitize($_POST['address']),
            'gender' => sanitize($_POST['gender'] ?? 'other'),
            'date_of_birth' => sanitize($_POST['date_of_birth'] ?? '')
        ];
        
        if ($this->ownerModel->update($owner['id'], $data)) {
            logActivity($userId, 'update_profile', 'Profile updated');
            showMessage('Profile updated successfully!', 'success');
        } else {
            showMessage('Failed to update profile. Please try again.', 'danger');
        }
        
        redirect(BASE_URL . '/owner/profile');
    }
}
