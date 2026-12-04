<?php
/**
 * Admin Controller
 * Boarding House Management System
 */

class AdminController {
    private $userModel;
    private $studentModel;
    private $ownerModel;
    private $boardingHouseModel;
    private $roomModel;
    private $reservationModel;
    private $paymentModel;
    private $feedbackModel;
    private $notificationModel;
    
    public function __construct() {
        $this->userModel = new User();
        $this->studentModel = new Student();
        $this->ownerModel = new Owner();
        $this->boardingHouseModel = new BoardingHouse();
        $this->roomModel = new Room();
        $this->reservationModel = new Reservation();
        $this->paymentModel = new Payment();
        $this->feedbackModel = new Feedback();
        $this->notificationModel = new Notification();
    }
    
    /**
     * Dashboard
     */
    public function dashboard() {
        $stats = [
            'total_students' => $this->studentModel->count(),
            'total_boarding_houses' => $this->boardingHouseModel->count(['status' => 'approved']),
            'total_owners' => $this->ownerModel->count(),
            'pending_accreditations' => $this->boardingHouseModel->count(['status' => 'pending']),
            'total_reservations' => $this->reservationModel->count(),
            'active_reservations' => $this->reservationModel->count(['status' => 'approved']),
            'pending_reservations' => $this->reservationModel->count(['status' => 'pending']),
            'total_payments' => $this->paymentModel->count(['target_role' => 'student', 'status' => 'paid']),
            'overdue_payments' => $this->paymentModel->count(['target_role' => 'student', 'status' => 'overdue'])
        ];
        
        $db = getDB();
        $roomStats = $db->single("SELECT
            COALESCE(SUM(capacity), 0) AS total_capacity,
            (SELECT COUNT(*)
             FROM reservations res
             JOIN rooms occupied_room ON occupied_room.id = res.room_id
             WHERE res.status = 'approved') AS total_occupancy
            FROM rooms");
        $totalCapacity = (int)($roomStats['total_capacity'] ?? 0);
        $totalOccupancy = (int)($roomStats['total_occupancy'] ?? 0);
        
        $stats['occupancy_rate'] = $totalCapacity > 0 ? round(($totalOccupancy / $totalCapacity) * 100) : 0;
        
        // Recent activities
        $db = getDB();
        $recentActivities = $db->select('activity_logs', [], 'created_at DESC', '10');
        
        $data = [
            'title' => 'Dashboard',
            'page' => 'admin',
            'stats' => $stats,
            'recent_activities' => $recentActivities
        ];
        
        views('admin/dashboard', $data);
    }
    
    /**
     * Manage students
     */
    public function students() {
        $search = sanitize($_GET['search'] ?? '');
        $page = intval($_GET['page'] ?? 1);
        $limit = ADMIN_ITEMS_PER_PAGE;
        $offset = ($page - 1) * $limit;
        
        $students = $this->studentModel->getAll($search, $limit, $offset);
        $totalStudents = $this->studentModel->count($search);
        
        $data = [
            'title' => 'Manage Students',
            'page' => 'admin',
            'students' => $students,
            'search' => $search,
            'pagination' => paginate($totalStudents, $page, $limit, BASE_URL . '/admin/students')
        ];
        
        views('admin/students', $data);
    }
    
    /**
     * Verify student residency
     */
    public function verifyResidency($id) {
        if ($this->studentModel->verifyResidency($id)) {
            showMessage('Student residency verified successfully!', 'success');
            logActivity($_SESSION['user_id'], 'verify_residency', 'Student #' . $id . ' residency verified');
        } else {
            showMessage('Failed to verify residency.', 'danger');
        }
        
        redirect(BASE_URL . '/admin/students');
    }
    
    /**
     * Manage boarding houses
     */
    public function boardingHouses() {
        $status = sanitize($_GET['status'] ?? '');
        $search = sanitize($_GET['search'] ?? '');
        
        $filters = [];
        if ($status) {
            $filters['status'] = $status;
        }
        
        $boardingHouses = $this->boardingHouseModel->getAll($filters);
        
        $data = [
            'title' => 'Manage Boarding Houses',
            'page' => 'admin',
            'boarding_houses' => $boardingHouses,
            'status_filter' => $status
        ];
        
        views('admin/boarding_houses', $data);
    }
    
    /**
     * Approve boarding house
     */
    public function approveBoardingHouse($id) {
        if ($this->boardingHouseModel->updateAccreditationStatus($id, 'approved')) {
            $bh = $this->boardingHouseModel->getById($id);
            $owner = $this->ownerModel->getById($bh['owner_id']);
            
            if ($owner) {
                $user = $this->userModel->getById($owner['user_id']);
                if ($user) {
                    $this->notificationModel->send($user['id'], 'Accreditation Approved', 'Your boarding house has been accredited!', 'success');
                }
            }
            
            showMessage('Boarding house accredited successfully!', 'success');
            logActivity($_SESSION['user_id'], 'approve_boarding_house', 'BH #' . $id . ' approved');
        } else {
            showMessage('Failed to approve boarding house.', 'danger');
        }
        
        redirect(BASE_URL . '/admin/boarding-houses');
    }
    
    /**
     * Reject boarding house
     */
    public function rejectBoardingHouse($id) {
        if ($this->boardingHouseModel->updateAccreditationStatus($id, 'rejected')) {
            $bh = $this->boardingHouseModel->getById($id);
            $owner = $this->ownerModel->getById($bh['owner_id']);
            
            if ($owner) {
                $user = $this->userModel->getById($owner['user_id']);
                if ($user) {
                    $this->notificationModel->send($user['id'], 'Accreditation Rejected', 'Your boarding house accreditation has been rejected.', 'danger');
                }
            }
            
            showMessage('Boarding house accreditation rejected.', 'info');
            logActivity($_SESSION['user_id'], 'reject_boarding_house', 'BH #' . $id . ' rejected');
        } else {
            showMessage('Failed to reject boarding house.', 'danger');
        }
        
        redirect(BASE_URL . '/admin/boarding-houses');
    }
    
    /**
     * Manage reservations
     */
    public function reservations() {
        $status = sanitize($_GET['status'] ?? '');
        
        $filters = [];
        if ($status) {
            $filters['status'] = $status;
        }
        
        $reservations = $this->reservationModel->getAll($filters);
        
        $data = [
            'title' => 'Manage Reservations',
            'page' => 'admin',
            'reservations' => $reservations,
            'status_filter' => $status
        ];
        
        views('admin/reservations', $data);
    }
    
    /**
     * Cancel reservation (admin)
     */
    public function cancelReservation($id) {
        if ($this->reservationModel->cancel($id)) {
            showMessage('Reservation cancelled successfully!', 'success');
            logActivity($_SESSION['user_id'], 'cancel_reservation', 'Reservation #' . $id . ' cancelled');
        } else {
            showMessage('Failed to cancel reservation.', 'danger');
        }
        
        redirect(BASE_URL . '/admin/reservations');
    }
    
    /**
     * Manage payments
     */
    public function payments() {
        $status = sanitize($_GET['status'] ?? '');
        
        $filters = [];
        if ($status) {
            $filters['status'] = $status;
        }
        
        $payments = $this->paymentModel->getAll($filters);
        
        $data = [
            'title' => 'Manage Payments',
            'page' => 'admin',
            'payments' => $payments,
            'status_filter' => $status
        ];
        
        views('admin/payments', $data);
    }
    
    /**
     * Manage feedback
     */
    public function feedback() {
        $status = sanitize($_GET['status'] ?? '');
        
        $filters = [];
        if ($status) {
            $filters['status'] = $status;
        }
        
        $feedback = $this->feedbackModel->getAll($filters);
        
        $data = [
            'title' => 'Manage Feedback',
            'page' => 'admin',
            'feedback' => $feedback,
            'status_filter' => $status
        ];
        
        views('admin/feedback', $data);
    }
    
    /**
     * Approve feedback
     */
    public function approveFeedback($id) {
        if ($this->feedbackModel->approve($id)) {
            showMessage('Feedback approved!', 'success');
            logActivity($_SESSION['user_id'], 'approve_feedback', 'Feedback #' . $id . ' approved');
        } else {
            showMessage('Failed to approve feedback.', 'danger');
        }
        
        redirect(BASE_URL . '/admin/feedback');
    }
    
    /**
     * Hide feedback
     */
    public function hideFeedback($id) {
        if ($this->feedbackModel->hide($id)) {
            showMessage('Feedback hidden.', 'info');
            logActivity($_SESSION['user_id'], 'hide_feedback', 'Feedback #' . $id . ' hidden');
        } else {
            showMessage('Failed to hide feedback.', 'danger');
        }
        
        redirect(BASE_URL . '/admin/feedback');
    }
    
    /**
     * Emergency broadcast
     */
    public function emergency() {
        $data = [
            'title' => 'Emergency Broadcast',
            'page' => 'admin'
        ];
        
        views('admin/emergency', $data);
    }
    
    /**
     * Send emergency broadcast
     */
    public function sendEmergencyBroadcast() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            redirect(BASE_URL . '/admin/emergency');
        }
        
        if (!validateCSRFToken($_POST['csrf_token'] ?? '')) {
            showMessage('Invalid request.', 'danger');
            redirect(BASE_URL . '/admin/emergency');
        }
        
        $title = sanitize($_POST['title']);
        $message = sanitize($_POST['message']);
        $targetType = sanitize($_POST['target_type']);
        
        if (empty($title) || empty($message)) {
            showMessage('Please fill in all fields.', 'warning');
            redirect(BASE_URL . '/admin/emergency');
        }
        
        $db = getDB();
        $userIds = [];
        
        switch ($targetType) {
            case 'all':
                $users = $db->select('users', ['status' => 'active']);
                $userIds = array_column($users, 'id');
                break;
            case 'students':
                $students = $db->select('students', []);
                foreach ($students as $student) {
                    $userIds[] = $student['user_id'];
                }
                break;
            case 'boarding_house':
                $bhId = intval($_POST['boarding_house_id']);
                $reservations = $db->select('reservations', ['boarding_house_id' => $bhId, 'status' => 'approved']);
                foreach ($reservations as $res) {
                    $student = $db->select('students', ['id' => $res['student_id']]);
                    if ($student) {
                        $userIds[] = $student[0]['user_id'];
                    }
                }
                break;
        }
        
        if (!empty($userIds)) {
            $this->notificationModel->sendEmergency($userIds, $title, $message);
            
            // Log broadcast
            $db->insert('emergency_broadcasts', [
                'admin_id' => $_SESSION['user_id'],
                'title' => $title,
                'message' => $message,
                'target_type' => $targetType,
                'status' => 'sent',
                'sent_at' => date('Y-m-d H:i:s')
            ]);
            
            showMessage('Emergency broadcast sent to ' . count($userIds) . ' users!', 'success');
            logActivity($_SESSION['user_id'], 'emergency_broadcast', 'Broadcast sent to ' . count($userIds) . ' users');
        } else {
            showMessage('No users found to send broadcast.', 'warning');
        }
        
        redirect(BASE_URL . '/admin/emergency');
    }
    
    /**
     * Reports
     */
    public function reports() {
        $data = [
            'title' => 'Reports',
            'page' => 'admin'
        ];
        
        views('admin/reports', $data);
    }
    
    /**
     * Generate report
     */
    public function generateReport() {
        $reportType = sanitize($_GET['type'] ?? '');
        $format = sanitize($_GET['format'] ?? 'pdf');
        
        switch ($reportType) {
            case 'tenants':
                $this->generateTenantReport($format);
                break;
            case 'bona_fide':
                $this->generateBonaFideReport($format);
                break;
            case 'payments':
                $this->generatePaymentReport($format);
                break;
            case 'occupancy':
                $this->generateOccupancyReport($format);
                break;
            case 'boarding_houses':
                $this->generateBoardingHouseReport($format);
                break;
            default:
                showMessage('Invalid report type.', 'danger');
                redirect(BASE_URL . '/admin/reports');
        }
    }
    
    /**
     * Generate tenant report
     */
    private function generateTenantReport($format) {
        $reservations = $this->reservationModel->getAll(['status' => 'approved']);
        
        if ($format === 'excel') {
            header('Content-Type: application/vnd.ms-excel');
            header('Content-Disposition: attachment; filename="tenant_master_list.xls"');
            
            echo "Student ID\tName\tBoarding House\tRoom\tMove-in Date\tContact\n";
            foreach ($reservations as $r) {
                echo "{$r['student_id']}\t{$r['student_first_name']} {$r['student_last_name']}\t";
                echo "{$r['boarding_house_name']}\t{$r['room_number']}\t{$r['move_in_date']}\t{$r['student_phone']}\n";
            }
        } else {
            // PDF format would require a library like TCPDF or FPDF
            // For simplicity, we'll output as HTML that can be printed to PDF
            $data = [
                'title' => 'Tenant Master List',
                'reservations' => $reservations
            ];
            views('reports/tenant_list', $data);
        }
    }
    
    /**
     * Generate bona fide resident report
     */
    private function generateBonaFideReport($format) {
        $students = $this->studentModel->getVerifiedResidents();
        
        if ($format === 'excel') {
            header('Content-Type: application/vnd.ms-excel');
            header('Content-Disposition: attachment; filename="bona_fide_residents.xls"');
            
            echo "Student ID\tName\tCourse\tYear\tBoarding House\tVerified Date\n";
            foreach ($students as $s) {
                $res = $this->reservationModel->getAll(['student_id' => $s['id'], 'status' => 'approved']);
                $bhName = !empty($res) ? $res[0]['boarding_house_name'] : 'N/A';
                echo "{$s['student_id']}\t{$s['first_name']} {$s['last_name']}\t";
                echo "{$s['course']}\t{$s['year_level']}\t{$bhName}\t{$s['verified_at']}\n";
            }
        } else {
            $data = [
                'title' => 'Bona Fide Resident Report',
                'students' => $students
            ];
            views('reports/bona_fide', $data);
        }
    }
    
    /**
     * Generate payment report
     */
    private function generatePaymentReport($format) {
        $payments = $this->paymentModel->getAll(['status' => 'paid']);
        
        if ($format === 'excel') {
            header('Content-Type: application/vnd.ms-excel');
            header('Content-Disposition: attachment; filename="payment_report.xls"');
            
            echo "Date\tRecipient Type\tRecipient\tBoarding House\tBase Amount\tPenalty\tTotal Due\tAmount Paid\tPayment Method\tReference\n";
            foreach ($payments as $p) {
                $recipient = ($p['target_role'] ?? 'student') === 'owner'
                    ? ($p['owner_name'] ?? 'Owner')
                    : trim(($p['student_first_name'] ?? '') . ' ' . ($p['student_last_name'] ?? ''));
                echo "{$p['paid_date']}\t" . ($p['target_role'] ?? 'student') . "\t{$recipient}\t";
                $penalty = $p['penalty_amount'] ?? 0;
                $totalDue = (float)$p['amount'] + (float)$penalty;
                echo "{$p['boarding_house_name']}\t{$p['amount']}\t{$penalty}\t{$totalDue}\t{$p['amount_paid']}\t{$p['payment_method']}\t{$p['reference_number']}\n";
            }
        } else {
            $data = [
                'title' => 'Payment Report',
                'payments' => $payments
            ];
            views('reports/payments', $data);
        }
    }
    
    /**
     * Generate occupancy report
     */
    private function generateOccupancyReport($format) {
        $boardingHouses = $this->boardingHouseModel->getAll(['status' => 'approved']);
        
        if ($format === 'excel') {
            header('Content-Type: application/vnd.ms-excel');
            header('Content-Disposition: attachment; filename="occupancy_report.xls"');
            
            echo "Boarding House\tTotal Rooms\tTotal Capacity\tCurrent Occupancy\tOccupancy Rate\n";
            foreach ($boardingHouses as $bh) {
                $rate = $bh['total_capacity'] > 0 ? round(($bh['total_occupancy'] / $bh['total_capacity']) * 100) : 0;
                echo "{$bh['name']}\t{$bh['room_count']}\t{$bh['total_capacity']}\t{$bh['total_occupancy']}\t{$rate}%\n";
            }
        } else {
            $data = [
                'title' => 'Occupancy Report',
                'boarding_houses' => $boardingHouses
            ];
            views('reports/occupancy', $data);
        }
    }
    
    /**
     * Generate boarding house report
     */
    private function generateBoardingHouseReport($format) {
        $boardingHouses = $this->boardingHouseModel->getAll();
        
        if ($format === 'excel') {
            header('Content-Type: application/vnd.ms-excel');
            header('Content-Disposition: attachment; filename="boarding_house_list.xls"');
            
            echo "Name\tOwner\tAddress\tStatus\tRating\tDistance (km)\n";
            foreach ($boardingHouses as $bh) {
                echo "{$bh['name']}\t{$bh['owner_first_name']} {$bh['owner_last_name']}\t";
                echo "{$bh['address']}\t{$bh['accreditation_status']}\t{$bh['rating']}\t{$bh['distance_from_campus']}\n";
            }
        } else {
            $data = [
                'title' => 'Boarding House Accreditation List',
                'boarding_houses' => $boardingHouses
            ];
            views('reports/boarding_houses', $data);
        }
    }
    
    /**
     * Activity logs
     */
    public function logs() {
        $db = getDB();
        $logs = $db->select('activity_logs', [], 'created_at DESC', '100');
        
        $data = [
            'title' => 'Activity Logs',
            'page' => 'admin',
            'logs' => $logs
        ];
        
        views('admin/logs', $data);
    }
    
    /**
     * Settings
     */
    public function settings() {
        $data = [
            'title' => 'Settings',
            'page' => 'admin'
        ];
        
        views('admin/settings', $data);
    }
    
    /**
     * Update settings
     */
    public function updateSettings() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            redirect(BASE_URL . '/admin/settings');
        }
        
        if (!validateCSRFToken($_POST['csrf_token'] ?? '')) {
            showMessage('Invalid request.', 'danger');
            redirect(BASE_URL . '/admin/settings');
        }
        
        $keys = ['system_name', 'campus_name', 'campus_lat', 'campus_lng', 'radius_limit', 'emergency_contact'];
        
        foreach ($keys as $key) {
            if (isset($_POST[$key])) {
                updateSetting($key, sanitize($_POST[$key]));
            }
        }
        
        showMessage('Settings updated successfully!', 'success');
        logActivity($_SESSION['user_id'], 'update_settings', 'System settings updated');
        redirect(BASE_URL . '/admin/settings');
    }
    
    /**
     * Users management
     */
    public function users() {
        $role = sanitize($_GET['role'] ?? '');
        
        $users = $this->userModel->getAll($role);
        
        $data = [
            'title' => 'Manage Users',
            'page' => 'admin',
            'users' => $users,
            'role_filter' => $role
        ];
        
        views('admin/users', $data);
    }
    
    /**
     * Toggle user status
     */
    public function toggleUserStatus($id) {
        $user = $this->userModel->getById($id);
        
        if ($user) {
            $newStatus = $user['status'] === 'active' ? 'inactive' : 'active';
            $this->userModel->updateStatus($id, $newStatus);
            showMessage('User status updated!', 'success');
            logActivity($_SESSION['user_id'], 'toggle_user_status', 'User #' . $id . ' status changed to ' . $newStatus);
        } else {
            showMessage('User not found.', 'danger');
        }
        
        redirect(BASE_URL . '/admin/users');
    }
}
