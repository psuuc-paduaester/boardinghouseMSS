<?php
/**
 * Boarding House Management System
 * Main Entry Point
 */

// Set security headers first
header('X-Content-Type-Options: nosniff');
header('X-Frame-Options: SAMEORIGIN');
header('X-XSS-Protection: 1; mode=block');
header('Referrer-Policy: strict-origin-when-cross-origin');

if ($_SERVER['REQUEST_METHOD'] === 'GET' && !array_key_exists('page', $_GET)) {
    require __DIR__ . '/portfolio.php';
    exit;
}

// Load settings required before PHP initializes the session.
require_once 'config/config.php';

// Start session with secure settings
if (session_status() === PHP_SESSION_NONE) {
    ini_set('session.gc_maxlifetime', '86400');
    ini_set('session.use_only_cookies', '1');
    ini_set('session.cookie_httponly', 1);
    ini_set('session.cookie_secure', isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? 1 : 0);
    ini_set('session.use_strict_mode', 1);
    session_name(COOKIE_NAME);
    session_set_cookie_params([
        'lifetime' => 0,
        'path' => COOKIE_PATH,
        'domain' => COOKIE_DOMAIN,
        'secure' => isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on',
        'httponly' => COOKIE_HTTPONLY,
        'samesite' => COOKIE_SAMESITE
    ]);
    session_start();
}

// Load configuration and functions
require_once 'config/database.php';
require_once 'includes/functions.php';
require_once 'includes/views.php';

// Load models
require_once MODEL_PATH . 'User.php';
require_once MODEL_PATH . 'Student.php';
require_once MODEL_PATH . 'Owner.php';
require_once MODEL_PATH . 'BoardingHouse.php';
require_once MODEL_PATH . 'Room.php';
require_once MODEL_PATH . 'Reservation.php';
require_once MODEL_PATH . 'Payment.php';
require_once MODEL_PATH . 'AdminBill.php';
require_once MODEL_PATH . 'PasswordReset.php';
require_once MODEL_PATH . 'Feedback.php';
require_once MODEL_PATH . 'Notification.php';
require_once CONTROLLER_PATH . 'AuthController.php';

// Load AutoUpdater service for automatic data synchronization
require_once INCLUDE_PATH . 'AutoUpdater.php';

// Initialize database
$db = getDB();

if (isLoggedIn() && isset($_SESSION['last_activity'])) {
    $sessionLifetime = max(300, (int)getSystemSetting('session_lifetime', SESSION_LIFETIME));
    if (time() - (int)$_SESSION['last_activity'] > $sessionLifetime) {
        $_SESSION = [];
        session_destroy();
        session_start();
        showMessage('Your session expired. Please sign in again.', 'warning');
        redirect(BASE_URL . '/index.php?page=auth/login');
    }
    $_SESSION['last_activity'] = time();
}

// Get current page from URL
$page = isset($_GET['page']) ? sanitize($_GET['page']) : 'home';
$action = $_SERVER['REQUEST_METHOD'] === 'POST' ? sanitize($_POST['action'] ?? '') : '';

// Check if user is logged in - DEFINE BEFORE ANY USE
$isLoggedIn = isLoggedIn();
$userRole = $_SESSION['user_role'] ?? '';

// Re-check account status on every request so deactivated accounts lose access immediately.
if ($isLoggedIn) {
    $currentUser = (new User())->getById((int)$_SESSION['user_id']);
    if (!$currentUser || ($currentUser['status'] ?? '') !== 'active') {
        $_SESSION = [];
        session_regenerate_id(true);
        $isLoggedIn = false;
        $userRole = '';
        showMessage('Your account is inactive. Please contact an administrator.', 'warning');
    } else {
        $_SESSION['user_email'] = $currentUser['email'];
        $_SESSION['user_role'] = $currentUser['role'];
        $userRole = $currentUser['role'];
    }
}

if ($isLoggedIn && $userRole === 'student' && !isset($_SESSION['student_id'])) {
    $studentProfile = (new Student())->getByUserId((int)$_SESSION['user_id']);
    $_SESSION['student_id'] = (int)($studentProfile['id'] ?? 0);
} elseif ($isLoggedIn && $userRole === 'owner' && !isset($_SESSION['owner_id'])) {
    $ownerProfile = (new Owner())->getByUserId((int)$_SESSION['user_id']);
    $_SESSION['owner_id'] = (int)($ownerProfile['id'] ?? 0);
}

// Auto-update: Check and update overdue payments on each page load
if ($page !== 'api/change-version') {
    $paymentModel = new Payment();
    $paymentModel->updateOverdueStatus();
}

try {
    $pageVersionRow = $db->single('SELECT version FROM app_change_version WHERE id = 1');
    $pageRenderVersion = (string)($pageVersionRow['version'] ?? '0');
} catch (Throwable $e) {
    $pageRenderVersion = '0';
}

// Handle CRUD actions
if (!empty($action) && !empty($_POST['id']) && validateCSRFToken($_POST['csrf_token'] ?? '')) {
    $id = intval($_POST['id']);
    
    // Admin actions
    if ($page === 'admin/boarding-houses' && $isLoggedIn && $userRole === 'admin') {
        $bhModel = new BoardingHouse();
        
        if ($action === 'approve' || $action === 'reject') {
            $boardingHouse = $bhModel->getById($id);
            $decision = $action === 'approve' ? 'approved' : 'rejected';
            if ($boardingHouse && $bhModel->updateAccreditationStatus($id, $decision)) {
                showMessage('Boarding house ' . $decision . '.', $decision === 'approved' ? 'success' : 'info');
                logActivity($_SESSION['user_id'], $action . '_bh', ucfirst($decision) . ' BH #' . $id);
                $owner = (new Owner())->getById((int)$boardingHouse['owner_id']);
                if ($owner) {
                    (new Notification())->send(
                        (int)$owner['user_id'],
                        'Boarding House ' . ucfirst($decision),
                        'Your boarding house "' . $boardingHouse['name'] . '" was ' . $decision . ' by the administrator.',
                        $decision === 'approved' ? 'success' : 'danger'
                    );
                }
            } else {
                showMessage('This boarding house could not be updated. It may have already been reviewed.', 'warning');
            }
        } elseif ($action === 'toggle_active') {
            $boardingHouse = $bhModel->getById($id);
            if ($boardingHouse && $boardingHouse['accreditation_status'] === 'approved' && $bhModel->toggleActive($id)) {
                $newState = empty($boardingHouse['is_active']) ? 'activated' : 'deactivated';
                showMessage('Boarding house ' . $newState . '.', 'success');
                logActivity($_SESSION['user_id'], 'toggle_boarding_house', ucfirst($newState) . ' BH #' . $id);
            } else {
                showMessage('Only approved boarding houses can be activated or deactivated.', 'warning');
            }
        } elseif ($action === 'delete') {
            $bhModel->delete($id);
            showMessage('Boarding house deleted!', 'success');
            logActivity($_SESSION['user_id'], 'delete_bh', 'Deleted BH #' . $id);
        }
        
        redirect(BASE_URL . '/index.php?page=admin/boarding-houses');
    }
    
    if ($page === 'admin/students' && $isLoggedIn && $userRole === 'admin') {
        $studentModel = new Student();
        
        if ($action === 'verify') {
            $studentModel->verifyResidency($id);
            showMessage('Student verified!', 'success');
            logActivity($_SESSION['user_id'], 'verify_student', 'Verified student #' . $id);
        } elseif ($action === 'delete') {
            $studentModel->delete($id);
            showMessage('Student deleted!', 'success');
            logActivity($_SESSION['user_id'], 'delete_student', 'Deleted student #' . $id);
        }
        
        redirect(BASE_URL . '/index.php?page=admin/students');
    }
    
    if ($page === 'admin/users' && $isLoggedIn && $userRole === 'admin') {
        $userModel = new User();
        
        if ($action === 'approve_user') {
            $user = $userModel->getById($id);
            if ($user && $user['status'] === 'pending') {
                if ($userModel->updateStatus($id, 'active')) {
                    showMessage('User approved! They can now login.', 'success');
                    logActivity($_SESSION['user_id'], 'approve_user', 'Approved user #' . $id . ' (' . $user['email'] . ')');
                    (new Notification())->send($id, 'Account Approved', 'Your account has been approved by the administrator. You can now login.', 'success');
                } else {
                    showMessage('The user account could not be updated.', 'danger');
                }
            } else {
                showMessage('This user is no longer awaiting approval.', 'warning');
            }
        } elseif ($action === 'deactivate_user') {
            $user = $userModel->getById($id);
            if ($id === (int)$_SESSION['user_id']) {
                showMessage('You cannot deactivate your own account.', 'warning');
            } elseif ($user) {
                $userModel->updateStatus($id, 'inactive');
                showMessage('User deactivated!', 'success');
                logActivity($_SESSION['user_id'], 'deactivate_user', 'Deactivated user #' . $id . ' (' . $user['email'] . ')');
            }
        } elseif ($action === 'activate_user') {
            $user = $userModel->getById($id);
            $userModel->updateStatus($id, 'active');
            showMessage('User activated!', 'success');
            logActivity($_SESSION['user_id'], 'activate_user', 'Activated user #' . $id . ' (' . ($user['email'] ?? '') . ')');
        } elseif ($action === 'toggle_status') {
            $user = $userModel->getById($id);
            if ($id === (int)$_SESSION['user_id']) {
                showMessage('You cannot change your own account status.', 'warning');
            } elseif ($user) {
                $newStatus = ($user['status'] ?? '') === 'active' ? 'inactive' : 'active';
                $userModel->updateStatus($id, $newStatus);
                showMessage('User status updated!', 'success');
                logActivity($_SESSION['user_id'], 'toggle_user_status', 'User #' . $id . ' -> ' . $newStatus);
            }
        } elseif ($action === 'delete') {
            $user = $userModel->getById($id);
            if ($id === (int)$_SESSION['user_id']) {
                showMessage('You cannot delete your own account.', 'warning');
            } elseif ($user) {
                $userModel->delete($id);
                showMessage('User deleted!', 'success');
                logActivity($_SESSION['user_id'], 'delete_user', 'Deleted user #' . $id . ' (' . $user['email'] . ')');
            }
        }
        
        redirect(BASE_URL . '/index.php?page=admin/users');
    }
    
    if ($page === 'admin/reservations' && $isLoggedIn && $userRole === 'admin') {
        $resModel = new Reservation();
        
        if ($action === 'cancel') {
            if ($resModel->cancel($id)) {
                showMessage('Reservation cancelled!', 'success');
                logActivity($_SESSION['user_id'], 'cancel_reservation', 'Cancelled reservation #' . $id);
            } else {
                showMessage('Reservation could not be cancelled in its current state.', 'warning');
            }
        }
        
        redirect(BASE_URL . '/index.php?page=admin/reservations');
    }
    
    if ($page === 'admin/feedback' && $isLoggedIn && $userRole === 'admin') {
        $feedbackModel = new Feedback();
        
        if ($action === 'approve') {
            $feedbackModel->approve($id);
            showMessage('Feedback approved!', 'success');
            logActivity($_SESSION['user_id'], 'approve_feedback', 'Approved feedback #' . $id);
        } elseif ($action === 'hide') {
            $feedbackModel->hide($id);
            showMessage('Feedback hidden!', 'info');
            logActivity($_SESSION['user_id'], 'hide_feedback', 'Hidden feedback #' . $id);
        } elseif ($action === 'delete') {
            $feedbackModel->delete($id);
            showMessage('Feedback deleted!', 'success');
            logActivity($_SESSION['user_id'], 'delete_feedback', 'Deleted feedback #' . $id);
        }
        
        redirect(BASE_URL . '/index.php?page=admin/feedback');
    }
    
    // Owner actions
    if ($page === 'owner/rooms' && $isLoggedIn && $userRole === 'owner') {
        $roomModel = new Room();
        
        if ($action === 'delete') {
            $room = $roomModel->getById($id);
            $boardingHouse = (new BoardingHouse())->getByOwnerId($_SESSION['owner_id'] ?? 0);
            if ($room && $boardingHouse && (int)$room['boarding_house_id'] === (int)$boardingHouse['id']) {
                if ($roomModel->delete($id)) {
                    foreach (($room['images'] ?? []) as $roomImage) {
                        deleteStoredImageUpload($roomImage);
                    }
                    showMessage('Room deleted!', 'success');
                    logActivity($_SESSION['user_id'], 'delete_room', 'Deleted room #' . $id);
                } else {
                    showMessage('Room could not be deleted.', 'danger');
                }
            } else {
                showMessage('Room not found', 'danger');
            }
        }
        
        redirect(BASE_URL . '/index.php?page=owner/rooms');
    }
    
    if ($page === 'owner/reservations' && $isLoggedIn && $userRole === 'owner') {
        $resModel = new Reservation();
        
        if ($action === 'approve' || $action === 'reject' || $action === 'cancel') {
            $ownerId = $_SESSION['owner_id'] ?? 0;
            $boardingHouse = (new BoardingHouse())->getByOwnerId($ownerId);
            $reservation = $resModel->getById($id);
            if (!$boardingHouse || !$reservation || (int)$reservation['boarding_house_id'] !== (int)$boardingHouse['id']) {
                showMessage('Reservation not found', 'danger');
                redirect(BASE_URL . '/index.php?page=owner/reservations');
            }
        }
        
        if ($action === 'approve') {
            if ($resModel->approve($id, $_SESSION['user_id'])) {
                showMessage('Reservation approved!', 'success');
                logActivity($_SESSION['user_id'], 'approve_reservation', 'Approved reservation #' . $id);
            } else {
                showMessage('Reservation could not be approved. The selected room may no longer have capacity.', 'warning');
            }
        } elseif ($action === 'reject') {
            if ($resModel->reject($id, $_SESSION['user_id'])) {
                showMessage('Reservation rejected!', 'info');
                logActivity($_SESSION['user_id'], 'reject_reservation', 'Rejected reservation #' . $id);
            } else {
                showMessage('Reservation could not be rejected in its current state.', 'warning');
            }
        } elseif ($action === 'cancel') {
            if ($resModel->cancel($id)) {
                showMessage('Reservation cancelled!', 'info');
                logActivity($_SESSION['user_id'], 'cancel_reservation', 'Cancelled reservation #' . $id);
            } else {
                showMessage('Reservation could not be cancelled in its current state.', 'warning');
            }
        }
        
        redirect(BASE_URL . '/index.php?page=owner/reservations');
    }
    
    // Student actions
    if ($page === 'student/reservations' && $isLoggedIn && $userRole === 'student') {
        $resModel = new Reservation();
        
        if ($action === 'cancel') {
            $reservation = $resModel->getById($id);
            $studentId = (int)($_SESSION['student_id'] ?? 0);
            if (!$reservation || (int)$reservation['student_id'] !== $studentId) {
                showMessage('Reservation not found', 'danger');
                redirect(BASE_URL . '/index.php?page=student/reservations');
            }
            if ($resModel->cancel($id, $studentId)) {
                showMessage('Reservation cancelled!', 'info');
                logActivity($_SESSION['user_id'], 'cancel_reservation', 'Cancelled reservation #' . $id);

                $boardingHouse = (new BoardingHouse())->getById($reservation['boarding_house_id']);
                $owner = $boardingHouse ? (new Owner())->getById($boardingHouse['owner_id']) : null;
                if ($owner) {
                    (new Notification())->send($owner['user_id'], 'Reservation Cancelled', 'A student cancelled reservation #' . $id . '.', 'warning');
                }
            } else {
                showMessage('This reservation cannot be cancelled online. Approved reservations must be cancelled before move-in and before any payment is recorded; contact the boarding-house owner otherwise.', 'warning');
            }
        }
        
        redirect(BASE_URL . '/index.php?page=student/reservations');
    }

    if ($page === 'admin/reservations' && $isLoggedIn && $userRole === 'admin' && $action === 'cancel') {
        if ((new Reservation())->cancel($id)) {
            showMessage('Reservation and its unpaid charges were cancelled.', 'success');
            logActivity($_SESSION['user_id'], 'cancel_reservation', 'Admin cancelled reservation #' . $id);
        } else {
            showMessage('Reservation could not be cancelled. Payments may already have been recorded.', 'warning');
        }
        redirect(BASE_URL . '/index.php?page=admin/reservations');
    }
}

// Handle POST form submissions
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['form_action'])) {
    $formAction = $_POST['form_action'];

    if ($page === 'auth/forgot-password' && $formAction === 'send_reset_code') {
        $resetPage = BASE_URL . '/index.php?page=auth/forgot-password' . (!empty($_GET['change']) ? '&change=1' : '');
        if (!validateCSRFToken($_POST['csrf_token'] ?? '')) {
            showMessage('Invalid security token. Please try again.', 'danger');
            redirect($resetPage);
        }

        $requestLimit = isRateLimited('password_reset', 3, 900);
        if ($requestLimit['limited']) {
            showMessage('Too many password recovery requests. Please wait 15 minutes before trying again.', 'warning');
            redirect($resetPage);
        }
        recordFailedAttempt('password_reset');

        $userModel = new User();
        $user = null;
        if (!empty($_GET['change']) && $isLoggedIn) {
            $user = $userModel->getById((int)$_SESSION['user_id']);
        } else {
            $email = strtolower(trim((string)($_POST['email'] ?? '')));
            if (!validateEmail($email)) {
                showMessage('Enter a valid email address.', 'danger');
                redirect($resetPage);
            }
            $candidate = $userModel->getByEmail($email);
            if ($candidate && strtolower((string)$candidate['email']) === $email) {
                $user = $candidate;
            }
        }

        $resetUserId = $user && ($user['status'] ?? '') === 'active' ? (int)$user['id'] : 0;
        $resetEmail = $resetUserId > 0
            ? (string)$user['email']
            : strtolower(trim((string)($_POST['email'] ?? '')));
        if ($resetUserId > 0 && !empty($_GET['change']) && $isLoggedIn) {
            $resetEmail = (string)$user['email'];
        }

        $_SESSION['pending_password_reset'] = [
            'user_id' => $resetUserId,
            'email' => $resetEmail
        ];

        if ($resetUserId > 0) {
            $code = str_pad((string)random_int(0, 999999), 6, '0', STR_PAD_LEFT);
            $passwordReset = new PasswordReset();
            if ($passwordReset->issueCode($resetUserId, $code)) {
                $emailSent = sendSystemEmail(
                    $resetEmail,
                    'BHMSS password recovery code',
                    "Your password recovery code is {$code}.\n\nIt expires in 10 minutes and can only be used once. If you did not request this, ignore this email."
                );
                if (!$emailSent) {
                    if (!$passwordReset->invalidateCode($resetUserId)) {
                        error_log('BHMSS undelivered password reset code could not be invalidated.');
                    }
                }
            }
        }

        showMessage(
            'If an active account matches that email address, a recovery code will be sent. Check your inbox and spam folder; if no code arrives, contact an administrator to verify email delivery settings.',
            'info'
        );
        redirect($resetPage);
    }

    if ($page === 'auth/forgot-password' && $formAction === 'reset_password') {
        $resetPage = BASE_URL . '/index.php?page=auth/forgot-password' . (!empty($_GET['change']) ? '&change=1' : '');
        if (!validateCSRFToken($_POST['csrf_token'] ?? '')) {
            showMessage('Invalid security token. Please try again.', 'danger');
            redirect($resetPage);
        }

        $pendingReset = $_SESSION['pending_password_reset'] ?? null;
        if (!is_array($pendingReset)) {
            showMessage('Request a new recovery code before changing your password.', 'warning');
            redirect($resetPage);
        }

        $password = is_string($_POST['password'] ?? null) ? $_POST['password'] : '';
        $confirmPassword = is_string($_POST['confirm_password'] ?? null) ? $_POST['confirm_password'] : '';
        $passwordErrors = validatePassword($password);
        if ($passwordErrors !== true) {
            showMessage(implode('. ', $passwordErrors) . '.', 'danger');
            redirect($resetPage);
        }
        if ($password !== $confirmPassword) {
            showMessage('The new passwords do not match.', 'danger');
            redirect($resetPage);
        }

        $verificationLimit = isRateLimited('password_reset_verify', 5, 900);
        if ($verificationLimit['limited']) {
            showMessage('Too many incorrect codes. Request a new code after 15 minutes.', 'warning');
            redirect($resetPage);
        }
        recordFailedAttempt('password_reset_verify');

        $resetUserId = (int)($pendingReset['user_id'] ?? 0);
        $otp = is_string($_POST['otp'] ?? null) ? trim($_POST['otp']) : '';
        if (!preg_match('/\A[0-9]{6}\z/', $otp)
            || !(new PasswordReset())->resetPassword($resetUserId, $otp, $password)) {
            showMessage('The recovery code is invalid, expired, or has reached its attempt limit. Request a new code and try again.', 'danger');
            redirect($resetPage);
        }

        $keepCurrentSession = $isLoggedIn && (int)$_SESSION['user_id'] === $resetUserId;
        unset($_SESSION['pending_password_reset'], $_SESSION['show_password_reset_prompt']);
        clearRateLimit('password_reset_verify');
        clearRateLimit('password_reset');
        logActivity($resetUserId, 'password_reset', 'Password reset completed using email verification');
        showMessage(
            $keepCurrentSession
                ? 'Your password has been updated.'
                : 'Your password has been updated. You can now sign in with your new password.',
            'success'
        );

        if ($keepCurrentSession) {
            redirect(BASE_URL . '/index.php?page=' . $userRole . '/dashboard');
        }
        redirect(BASE_URL . '/index.php?page=auth/login');
    }

    if (in_array($formAction, ['mark_notification_read', 'mark_all_notifications_read', 'delete_notification'], true) && $isLoggedIn) {
        if (!validateCSRFToken($_POST['csrf_token'] ?? '')) {
            showMessage('Invalid security token', 'danger');
        } elseif ($formAction === 'mark_all_notifications_read') {
            (new Notification())->markAllAsRead((int)$_SESSION['user_id']);
            showMessage('All notifications marked as read.', 'success');
        } elseif ($formAction === 'delete_notification') {
            $notification = (new Notification())->getById((int)($_POST['notification_id'] ?? 0));
            if ($notification && (int)$notification['user_id'] === (int)$_SESSION['user_id']) {
                (new Notification())->delete((int)$notification['id']);
                showMessage('Notification removed.', 'success');
            }
        } else {
            $notification = (new Notification())->getById((int)($_POST['notification_id'] ?? 0));
            if ($notification && (int)$notification['user_id'] === (int)$_SESSION['user_id']) {
                (new Notification())->markAsRead((int)$notification['id']);
                showMessage('Notification marked as read.', 'success');
            }
        }
        redirect(BASE_URL . '/index.php?page=' . urlencode($page));
    }

    if (($formAction === 'update_feedback' || $formAction === 'delete_feedback') && $isLoggedIn && $userRole === 'student') {
        if (!validateCSRFToken($_POST['csrf_token'] ?? '')) {
            showMessage('Invalid security token', 'danger');
            redirect(BASE_URL . '/index.php?page=student/feedback');
        }

        $feedbackModel = new Feedback();
        $feedbackId = (int)($_POST['feedback_id'] ?? 0);
        $feedback = $feedbackModel->getById($feedbackId);
        $studentId = (int)($_SESSION['student_id'] ?? 0);
        if (!$feedback || (int)$feedback['student_id'] !== $studentId || ($feedback['status'] ?? '') !== 'pending') {
            showMessage('Only your pending feedback can be changed.', 'warning');
        } elseif ($formAction === 'delete_feedback') {
            $feedbackModel->delete($feedbackId);
            showMessage('Feedback deleted.', 'success');
            logActivity($_SESSION['user_id'], 'delete_feedback', 'Deleted own pending feedback #' . $feedbackId);
        } else {
            $rating = (int)($_POST['rating'] ?? 0);
            $comment = sanitize($_POST['comment'] ?? '');
            if ($rating < 1 || $rating > 5 || trim($comment) === '') {
                showMessage('Choose a rating and enter a comment.', 'danger');
            } else {
                $feedbackModel->update($feedbackId, ['rating' => $rating, 'comment' => $comment]);
                showMessage('Feedback updated.', 'success');
                logActivity($_SESSION['user_id'], 'update_feedback', 'Updated own feedback #' . $feedbackId);
            }
        }
        redirect(BASE_URL . '/index.php?page=student/feedback');
    }

    if ($formAction === 'update_admin_profile' && $isLoggedIn && $userRole === 'admin') {
        if (!validateCSRFToken($_POST['csrf_token'] ?? '')) {
            showMessage('Invalid security token', 'danger');
            redirect(BASE_URL . '/index.php?page=admin/profile');
        }

        $email = strtolower(trim((string)($_POST['email'] ?? '')));
        $password = is_string($_POST['new_password'] ?? null) ? $_POST['new_password'] : '';
        $confirmPassword = is_string($_POST['confirm_password'] ?? null) ? $_POST['confirm_password'] : '';
        $userModel = new User();
        $user = $userModel->getById((int)$_SESSION['user_id']);
        if (!$user) {
            showMessage('Administrator account was not found.', 'danger');
        } elseif (strlen($email) > 100 || !validateEmail($email)) {
            showMessage('Enter a valid email address.', 'danger');
        } elseif ($userModel->emailExists($email, (int)$_SESSION['user_id'])) {
            showMessage('That email address is already in use.', 'danger');
        } elseif (($password !== '' || $confirmPassword !== '')
            && ($password === '' || validatePassword($password) !== true || $password !== $confirmPassword)) {
            $passwordValidation = $password === '' ? ['Enter a new password.'] : validatePassword($password);
            showMessage($password !== $confirmPassword
                ? 'New password and confirmation must match.'
                : implode(' ', $passwordValidation), 'danger');
        } else {
            $data = ['email' => $email];
            if ($password !== '') {
                $data['password'] = $password;
            }
            if ($userModel->update((int)$_SESSION['user_id'], $data)) {
                $_SESSION['user_email'] = $email;
                showMessage('Profile updated successfully.', 'success');
                logActivity($_SESSION['user_id'], 'update_profile', 'Updated admin profile');
            } else {
                showMessage('Profile could not be updated. Please try again.', 'danger');
            }
        }
        redirect(BASE_URL . '/index.php?page=admin/profile');
    }

    if ($formAction === 'save_settings' && $isLoggedIn && $userRole === 'admin') {
        if (!validateCSRFToken($_POST['csrf_token'] ?? '')) {
            showMessage('Invalid security token', 'danger');
            redirect(BASE_URL . '/index.php?page=admin/settings');
        }

        $group = (string)($_POST['settings_group'] ?? '');
        if ($group === 'general') {
            $values = [
                'system_name' => trim((string)($_POST['system_name'] ?? '')),
                'campus_name' => trim((string)($_POST['campus_name'] ?? '')),
                'campus_lat' => filter_var($_POST['campus_lat'] ?? null, FILTER_VALIDATE_FLOAT),
                'campus_lng' => filter_var($_POST['campus_lng'] ?? null, FILTER_VALIDATE_FLOAT),
                'radius_limit' => filter_var($_POST['radius_limit'] ?? null, FILTER_VALIDATE_FLOAT),
                'emergency_contact' => trim((string)($_POST['emergency_contact'] ?? '')),
                'default_rental_single' => filter_var($_POST['rental_single'] ?? null, FILTER_VALIDATE_FLOAT),
                'default_rental_double' => filter_var($_POST['rental_double'] ?? null, FILTER_VALIDATE_FLOAT),
                'default_rental_triple' => filter_var($_POST['rental_triple'] ?? null, FILTER_VALIDATE_FLOAT)
            ];
            $valid = $values['system_name'] !== '' && $values['campus_name'] !== '' && strlen($values['system_name']) <= 150 && strlen($values['campus_name']) <= 150;
            $valid = $valid && $values['campus_lat'] !== false && $values['campus_lat'] >= -90 && $values['campus_lat'] <= 90
                && $values['campus_lng'] !== false && $values['campus_lng'] >= -180 && $values['campus_lng'] <= 180
                && $values['radius_limit'] !== false && $values['radius_limit'] > 0 && $values['radius_limit'] <= 100
                && $values['emergency_contact'] !== '' && strlen($values['emergency_contact']) <= 20;
            foreach (['default_rental_single', 'default_rental_double', 'default_rental_triple'] as $key) {
                $valid = $valid && $values[$key] !== false && $values[$key] > 0 && $values[$key] <= 10000000;
            }
            $types = ['system_name' => 'string', 'campus_name' => 'string', 'campus_lat' => 'decimal', 'campus_lng' => 'decimal', 'radius_limit' => 'decimal', 'emergency_contact' => 'string', 'default_rental_single' => 'decimal', 'default_rental_double' => 'decimal', 'default_rental_triple' => 'decimal'];
        } elseif ($group === 'security') {
            $values = [
                'session_lifetime' => filter_var($_POST['session_lifetime'] ?? null, FILTER_VALIDATE_INT),
                'password_min_length' => filter_var($_POST['password_min_length'] ?? null, FILTER_VALIDATE_INT)
            ];
            $valid = $values['session_lifetime'] !== false && $values['session_lifetime'] >= 300 && $values['session_lifetime'] <= 86400
                && $values['password_min_length'] !== false && $values['password_min_length'] >= 8 && $values['password_min_length'] <= 128;
            $types = array_fill_keys(array_keys($values), 'integer');
        } else {
            showMessage('Invalid settings section.', 'danger');
            redirect(BASE_URL . '/index.php?page=admin/settings');
        }

        if (!$valid) {
            showMessage('Settings contain invalid or out-of-range values.', 'danger');
            redirect(BASE_URL . '/index.php?page=admin/settings');
        }

        $db->beginTransaction();
        try {
            foreach ($values as $key => $value) {
                if (!updateSetting($key, $value, $types[$key])) {
                    throw new RuntimeException('A setting could not be saved.');
                }
            }
            if ($group === 'general') {
                $db->query('SELECT id, latitude, longitude FROM boarding_houses WHERE latitude IS NOT NULL AND longitude IS NOT NULL');
                foreach ($db->resultSet() as $house) {
                    $distance = calculateDistance($house['latitude'], $house['longitude'], $values['campus_lat'], $values['campus_lng']);
                    if (!$db->update('boarding_houses', [
                        'distance_from_campus' => $distance,
                        'is_within_radius' => $distance <= $values['radius_limit'] ? 1 : 0
                    ], ['id' => $house['id']])) {
                        throw new RuntimeException('Boarding-house distances could not be refreshed.');
                    }
                }
            }
            $db->commit();
            logActivity($_SESSION['user_id'], 'update_settings', 'Updated ' . $group . ' settings');
            showMessage('Settings updated successfully.', 'success');
        } catch (Throwable $e) {
            if ($db->getConnection()->inTransaction()) {
                $db->rollBack();
            }
            error_log('BHMSS settings update failed: ' . $e->getMessage());
            showMessage('Settings could not be saved. Please try again.', 'danger');
        }
        redirect(BASE_URL . '/index.php?page=admin/settings');
    }
    
    // Owner boarding house save
    if ($formAction === 'save_boarding_house' && $isLoggedIn && $userRole === 'owner') {
        if (!validateCSRFToken($_POST['csrf_token'] ?? '')) {
            showMessage('Invalid security token', 'danger');
            redirect(BASE_URL . '/index.php?page=owner/boarding-house');
        }
        
        $ownerId = $_SESSION['owner_id'] ?? 0;
        $bhModel = new BoardingHouse();
        
        $existing = $bhModel->getByOwnerId($ownerId);

        $rates = [
            'rental_single' => filter_var($_POST['rental_single'] ?? null, FILTER_VALIDATE_FLOAT),
            'rental_double' => filter_var($_POST['rental_double'] ?? null, FILTER_VALIDATE_FLOAT),
            'rental_triple' => filter_var($_POST['rental_triple'] ?? null, FILTER_VALIDATE_FLOAT)
        ];
        $address = trim((string)($_POST['address'] ?? ''));
        if (trim((string)($_POST['name'] ?? '')) === '' || $address === '') {
            showMessage('Boarding house name and address are required.', 'danger');
            redirect(BASE_URL . '/index.php?page=owner/boarding-house');
        }
        foreach ($rates as $rate) {
            if ($rate === false || $rate <= 0 || $rate > 10000000) {
                showMessage('Enter valid positive rental rates.', 'danger');
                redirect(BASE_URL . '/index.php?page=owner/boarding-house');
            }
        }

        $latitude = filter_var($_POST['latitude'] ?? null, FILTER_VALIDATE_FLOAT);
        $longitude = filter_var($_POST['longitude'] ?? null, FILTER_VALIDATE_FLOAT);
        if ($latitude === false || $longitude === false || $latitude === null || $longitude === null
            || !is_finite((float)$latitude) || !is_finite((float)$longitude)
            || abs((float)$latitude) > 90) {
            showMessage('Enter valid decimal-degree coordinates: latitude must be between -90 and 90; longitude must be a number.', 'warning');
            redirect(BASE_URL . '/index.php?page=owner/boarding-house');
        }
        $longitude = fmod((float)$longitude + 180, 360);
        if ($longitude < 0) $longitude += 360;
        $longitude -= 180;

        $contactPerson = trim((string)($_POST['contact_person'] ?? ''));
        $contactPhone = sanitize($_POST['contact_phone'] ?? '');
        if ($contactPerson === '' || strlen($contactPerson) > 100 || !validatePhone($contactPhone)) {
            showMessage('Enter a contact person and a valid Philippine phone number.', 'warning');
            redirect(BASE_URL . '/index.php?page=owner/boarding-house');
        }

        $existingHouseImages = is_array($existing['images'] ?? null) ? $existing['images'] : [];
        $selectedHouseImageCount = 0;
        if (is_array($_FILES['house_images']['name'] ?? null)) {
            foreach ($_FILES['house_images']['name'] as $index => $fileName) {
                if (trim((string)$fileName) !== ''
                    && (int)($_FILES['house_images']['error'][$index] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_NO_FILE) {
                    $selectedHouseImageCount++;
                }
            }
        }
        if (count($existingHouseImages) + $selectedHouseImageCount > 10) {
            showMessage('A boarding house can have at most 10 property photos.', 'danger');
            redirect(BASE_URL . '/index.php?page=owner/boarding-house');
        }

        $uploadedHouseImages = storePublicImageUploads(
            $_FILES['house_images'] ?? null,
            10,
            'Owners_PayMethod/' . (int)$ownerId . '/property_images'
        );
        if (isset($uploadedHouseImages['error'])) {
            showMessage($uploadedHouseImages['error'], 'danger');
            redirect(BASE_URL . '/index.php?page=owner/boarding-house');
        }
        
        $data = [
            'name' => sanitize($_POST['name'] ?? ''),
            'address' => sanitize($address),
            'barangay' => sanitize($_POST['barangay'] ?? ''),
            'description' => sanitize($_POST['description'] ?? ''),
            'rental_single' => floatval($_POST['rental_single'] ?? getSystemSetting('default_rental_single', DEFAULT_RENTAL_SINGLE)),
            'rental_double' => floatval($_POST['rental_double'] ?? getSystemSetting('default_rental_double', DEFAULT_RENTAL_DOUBLE)),
            'rental_triple' => floatval($_POST['rental_triple'] ?? getSystemSetting('default_rental_triple', DEFAULT_RENTAL_TRIPLE)),
            'contact_person' => sanitize($contactPerson),
            'contact_phone' => $contactPhone,
            'latitude' => (float)$latitude,
            'longitude' => (float)$longitude,
            'images' => array_merge(
                is_array($existing['images'] ?? null) ? $existing['images'] : [],
                $uploadedHouseImages
            )
        ];
        
        if ($existing) {
            if (!$bhModel->update($existing['id'], $data)) {
                foreach ($uploadedHouseImages as $houseImage) {
                    deleteStoredImageUpload($houseImage);
                }
                showMessage('Boarding house update failed.', 'danger');
                redirect(BASE_URL . '/index.php?page=owner/boarding-house');
            }
            showMessage('Boarding house updated!', 'success');
            logActivity($_SESSION['user_id'], 'update_bh', 'Updated boarding house');
        } else {
            $data['owner_id'] = $ownerId;
            $data['accreditation_status'] = 'pending';
            if (!$bhModel->create($data)) {
                foreach ($uploadedHouseImages as $houseImage) {
                    deleteStoredImageUpload($houseImage);
                }
                showMessage('Boarding house could not be submitted.', 'danger');
                redirect(BASE_URL . '/index.php?page=owner/boarding-house');
            }
            showMessage('Boarding house submitted for accreditation!', 'success');
            logActivity($_SESSION['user_id'], 'create_bh', 'Created boarding house');
        }
        
        redirect(BASE_URL . '/index.php?page=owner/boarding-house');
    }
    
    // Owner room save
    if ($formAction === 'save_room' && $isLoggedIn && $userRole === 'owner') {
        if (!validateCSRFToken($_POST['csrf_token'] ?? '')) {
            showMessage('Invalid security token', 'danger');
            redirect(BASE_URL . '/index.php?page=owner/rooms');
        }
        
        $roomId = intval($_POST['room_id'] ?? 0);
        $ownerId = $_SESSION['owner_id'] ?? 0;
        
        $bhModel = new BoardingHouse();
        $boardingHouse = $bhModel->getByOwnerId($ownerId);
        
        if (!$boardingHouse) {
            showMessage('Please set up your boarding house first', 'warning');
            redirect(BASE_URL . '/index.php?page=owner/boarding-house');
        }
        
        $roomModel = new Room();
        
        $roomNumber = trim((string)($_POST['room_number'] ?? ''));
        $roomType = (string)($_POST['room_type'] ?? '');
        $capacity = filter_var($_POST['capacity'] ?? null, FILTER_VALIDATE_INT);
        $price = filter_var($_POST['price'] ?? null, FILTER_VALIDATE_FLOAT);
        if ($roomNumber === '' || strlen($roomNumber) > 20 || !in_array($roomType, ['single', 'double', 'triple'], true)
            || $capacity === false || $capacity < 1 || $capacity > 100 || $price === false || $price <= 0 || $price > 10000000) {
            showMessage('Enter a valid room number, type, capacity, and positive monthly price.', 'danger');
            redirect(BASE_URL . '/index.php?page=owner/rooms');
        }

        $data = [
            'boarding_house_id' => $boardingHouse['id'],
            'room_number' => sanitize($roomNumber),
            'room_type' => $roomType,
            'floor' => intval($_POST['floor'] ?? 1),
            'capacity' => $capacity,
            'price' => $price,
            'description' => sanitize($_POST['description'] ?? '')
        ];
        
        $existingRoom = null;
        $existingImages = [];
        if ($roomId > 0) {
            $existingRoom = $roomModel->getById($roomId);
            if (!$existingRoom || (int)$existingRoom['boarding_house_id'] !== (int)$boardingHouse['id']) {
                showMessage('Room not found', 'danger');
                redirect(BASE_URL . '/index.php?page=owner/rooms');
            }
            if ($capacity < (int)$existingRoom['current_occupancy']) {
                showMessage('Capacity cannot be lower than current occupancy.', 'danger');
                redirect(BASE_URL . '/index.php?page=owner/rooms');
            }
            if ($roomModel->roomNumberExists($boardingHouse['id'], $roomNumber, $roomId)) {
                showMessage('That room number is already in use.', 'danger');
                redirect(BASE_URL . '/index.php?page=owner/rooms');
            }
            $existingImages = is_array($existingRoom['images'] ?? null) ? $existingRoom['images'] : [];
        } else {
            if ($roomModel->roomNumberExists($boardingHouse['id'], $roomNumber)) {
                showMessage('That room number is already in use.', 'danger');
                redirect(BASE_URL . '/index.php?page=owner/rooms');
            }
        }

        $uploadedImages = storePublicImageUploads(
            $_FILES['room_images'] ?? null,
            10,
            'Owners_PayMethod/' . (int)$ownerId . '/room_images'
        );
        if (isset($uploadedImages['error'])) {
            showMessage($uploadedImages['error'], 'danger');
            redirect(BASE_URL . '/index.php?page=owner/rooms');
        }

        $roomImages = array_merge($existingImages, $uploadedImages);
        if (count($roomImages) < 1) {
            foreach ($uploadedImages as $roomImage) {
                deleteStoredImageUpload($roomImage);
            }
            showMessage('Each room must have at least 1 photo.', 'danger');
            redirect(BASE_URL . '/index.php?page=owner/rooms');
        }

        $data['images'] = $roomImages;
        if ($roomId > 0) {
            if (!$roomModel->update($roomId, $data)) {
                foreach ($uploadedImages as $roomImage) {
                    deleteStoredImageUpload($roomImage);
                }
                showMessage('Room update failed.', 'danger');
                redirect(BASE_URL . '/index.php?page=owner/rooms');
            }
            showMessage('Room updated!', 'success');
            logActivity($_SESSION['user_id'], 'update_room', 'Updated room #' . $roomId);
        } else {
            $data['current_occupancy'] = 0;
            $data['is_available'] = 1;
            if (!$roomModel->create($data)) {
                foreach ($uploadedImages as $roomImage) {
                    deleteStoredImageUpload($roomImage);
                }
                showMessage('Room could not be added. Check the room number and try again.', 'danger');
                redirect(BASE_URL . '/index.php?page=owner/rooms');
            }
            showMessage('Room added!', 'success');
            logActivity($_SESSION['user_id'], 'create_room', 'Created room');
        }
        
        redirect(BASE_URL . '/index.php?page=owner/rooms');
    }
    
    // Owner handle reservation (approve/reject/cancel)
    if ($formAction === 'handle_reservation' && $isLoggedIn && $userRole === 'owner') {
        if (!validateCSRFToken($_POST['csrf_token'] ?? '')) {
            showMessage('Invalid security token', 'danger');
            redirect(BASE_URL . '/index.php?page=owner/reservations');
        }
        
        $reservationId = intval($_POST['reservation_id'] ?? 0);
        $action = sanitize($_POST['action'] ?? '');
        $notes = sanitize($_POST['notes'] ?? '');
        
        if ($reservationId === 0 || empty($action)) {
            showMessage('Invalid request', 'danger');
            redirect(BASE_URL . '/index.php?page=owner/reservations');
        }
        
        $ownerId = $_SESSION['owner_id'] ?? 0;
        $bhModel = new BoardingHouse();
        $boardingHouse = $bhModel->getByOwnerId($ownerId);
        
        if (!$boardingHouse) {
            showMessage('Boarding house not found', 'danger');
            redirect(BASE_URL . '/index.php?page=owner/reservations');
        }
        
        $resModel = new Reservation();
        $reservation = $resModel->getById($reservationId);
        
        if (!$reservation || $reservation['boarding_house_id'] != $boardingHouse['id']) {
            showMessage('Reservation not found', 'danger');
            redirect(BASE_URL . '/index.php?page=owner/reservations');
        }
        
        if ($action === 'approve') {
            if (!$resModel->approve($reservationId, $_SESSION['user_id'], $notes)) {
                showMessage('Reservation could not be approved. The selected room may no longer have capacity.', 'warning');
                redirect(BASE_URL . '/index.php?page=owner/reservations');
            }
            
            // Notify student
            $studentModel = new Student();
            $student = $studentModel->getById($reservation['student_id']);
            if ($student) {
                $userModel = new User();
                $user = $userModel->getById($student['user_id']);
                if ($user) {
                    $notificationModel = new Notification();
                    $notificationModel->send($user['id'], 'Reservation Approved', 'Your reservation has been approved!', 'success');
                }
            }
            
            showMessage('Reservation approved!', 'success');
            logActivity($_SESSION['user_id'], 'approve_reservation', 'Approved reservation #' . $reservationId);
        } elseif ($action === 'reject') {
            if (!$resModel->reject($reservationId, $_SESSION['user_id'], $notes)) {
                showMessage('Reservation could not be rejected in its current state.', 'warning');
                redirect(BASE_URL . '/index.php?page=owner/reservations');
            }
            
            // Notify student
            $studentModel = new Student();
            $student = $studentModel->getById($reservation['student_id']);
            if ($student) {
                $userModel = new User();
                $user = $userModel->getById($student['user_id']);
                if ($user) {
                    $notificationModel = new Notification();
                    $notificationModel->send($user['id'], 'Reservation Rejected', 'Your reservation has been rejected.', 'danger');
                }
            }
            
            showMessage('Reservation rejected!', 'info');
            logActivity($_SESSION['user_id'], 'reject_reservation', 'Rejected reservation #' . $reservationId);
        } elseif ($action === 'cancel') {
            if (!$resModel->cancel($reservationId)) {
                showMessage('Reservation could not be cancelled in its current state.', 'warning');
                redirect(BASE_URL . '/index.php?page=owner/reservations');
            }
            
            showMessage('Reservation cancelled!', 'info');
            logActivity($_SESSION['user_id'], 'cancel_reservation', 'Cancelled reservation #' . $reservationId);
        }
        
        redirect(BASE_URL . '/index.php?page=owner/reservations');
    }
    
    if ($formAction === 'update_owner_payment_qr' && $isLoggedIn && $userRole === 'owner') {
        if (!validateCSRFToken($_POST['csrf_token'] ?? '')) {
            showMessage('Invalid security token.', 'danger');
            redirect(BASE_URL . '/index.php?page=owner/payments');
        }

        $owner = (new Owner())->getByUserId((int)$_SESSION['user_id']);
        $ownerId = (int)($owner['id'] ?? 0);
        $boardingHouse = $ownerId ? (new BoardingHouse())->getByOwnerId($ownerId) : null;
        if (!$boardingHouse) {
            showMessage('Register a boarding house before adding payment QR codes.', 'warning');
            redirect(BASE_URL . '/index.php?page=owner/payments');
        }

        $changes = [];
        $newImages = [];
        foreach (['gcash_qr_image', 'bank_qr_image'] as $field) {
            $storedImage = storePublicImageUpload(
                $_FILES[$field] ?? null,
                'Owners_PayMethod/' . $ownerId . '/qr_codes'
            );
            if (isset($storedImage['error'])) {
                foreach ($newImages as $relativePath) {
                    deleteStoredImageUpload($relativePath);
                }
                showMessage($storedImage['error'], 'danger');
                redirect(BASE_URL . '/index.php?page=owner/payments');
            }
            if (is_array($storedImage) && isset($storedImage['name'])) {
                $changes[$field] = $storedImage['name'];
                $newImages[] = $storedImage['name'];
            }
        }

        if (!$changes) {
            showMessage('Select at least one new QR image to upload.', 'warning');
            redirect(BASE_URL . '/index.php?page=owner/payments');
        }

        if (!getDB()->update('boarding_houses', $changes, ['id' => (int)$boardingHouse['id'], 'owner_id' => $ownerId])) {
            foreach ($newImages as $relativePath) {
                deleteStoredImageUpload($relativePath);
            }
            showMessage('QR codes could not be updated. Please try again.', 'danger');
            redirect(BASE_URL . '/index.php?page=owner/payments');
        }

        foreach (array_keys($changes) as $field) {
            $oldImage = $boardingHouse[$field] ?? '';
            if (is_string($oldImage)
                && preg_match('#\AOwners_PayMethod/' . $ownerId . '/qr_codes/[a-f0-9]{32}\.(?:jpg|png|gif|webp)\z#D', $oldImage)) {
                deleteStoredImageUpload($oldImage);
            }
        }
        logActivity($_SESSION['user_id'], 'update_owner_payment_qr', 'Updated boarding-house payment QR codes');
        showMessage('Payment QR codes updated.', 'success');
        redirect(BASE_URL . '/index.php?page=owner/payments');
    }

    // Owner submits charges for administrator review.
    if ($formAction === 'submit_payment_request' && $isLoggedIn && $userRole === 'owner') {
        if (!validateCSRFToken($_POST['csrf_token'] ?? '')) {
            showMessage('Invalid security token', 'danger');
            redirect(BASE_URL . '/index.php?page=owner/payments');
        }

        $reservationId = filter_var($_POST['reservation_id'] ?? null, FILTER_VALIDATE_INT);
        $amount = filter_var($_POST['amount'] ?? null, FILTER_VALIDATE_FLOAT);
        $dueDate = is_string($_POST['due_date'] ?? null) ? trim($_POST['due_date']) : '';
        $paymentType = is_string($_POST['payment_type'] ?? null) ? $_POST['payment_type'] : '';
        $monthCovered = is_string($_POST['month_covered'] ?? null) ? trim($_POST['month_covered']) : '';
        $notes = sanitize($_POST['notes'] ?? '');
        $dueDateObject = DateTime::createFromFormat('!Y-m-d', $dueDate);
        $dueDateErrors = DateTime::getLastErrors();
        if (!$reservationId || $amount === false || $amount <= 0 || $amount > 10000000
            || !$dueDateObject || ($dueDateErrors && ($dueDateErrors['warning_count'] || $dueDateErrors['error_count']))
            || $dueDateObject->format('Y-m-d') !== $dueDate
            || !in_array($paymentType, ['monthly', 'deposit', 'advance', 'other'], true)) {
            showMessage('Enter a valid reservation, amount, payment type, and due date.', 'danger');
            redirect(BASE_URL . '/index.php?page=owner/payments');
        }
        if ($monthCovered !== '') {
            $monthDate = DateTime::createFromFormat('!Y-m', $monthCovered);
            $monthErrors = DateTime::getLastErrors();
            if (!$monthDate || ($monthErrors && ($monthErrors['warning_count'] || $monthErrors['error_count']))
                || $monthDate->format('Y-m') !== $monthCovered) {
                showMessage('Enter a valid month covered.', 'danger');
                redirect(BASE_URL . '/index.php?page=owner/payments');
            }
            $monthCovered = $monthDate->format('Y-m-01');
        } else {
            $monthCovered = null;
        }

        $boardingHouse = (new BoardingHouse())->getByOwnerId((int)($_SESSION['owner_id'] ?? 0));
        $reservation = $reservationId ? (new Reservation())->getById($reservationId) : null;
        if (!$boardingHouse || !$reservation || (int)$reservation['boarding_house_id'] !== (int)$boardingHouse['id']
            || $reservation['status'] !== 'approved') {
            showMessage('Choose an active approved reservation from your boarding house.', 'danger');
            redirect(BASE_URL . '/index.php?page=owner/payments');
        }

        $file = $_FILES['payment_document'] ?? null;
        if (!is_array($file) || ($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK
            || !is_uploaded_file($file['tmp_name'] ?? '') || (int)($file['size'] ?? 0) < 1
            || (int)$file['size'] > UPLOAD_MAX_SIZE) {
            showMessage('Upload a payment document no larger than 5 MB.', 'danger');
            redirect(BASE_URL . '/index.php?page=owner/payments');
        }

        $finfo = new finfo(FILEINFO_MIME_TYPE);
        $mime = $finfo->file($file['tmp_name']);
        $allowedDocuments = [
            'application/pdf' => 'pdf',
            'image/jpeg' => 'jpg',
            'image/png' => 'png',
            'image/webp' => 'webp'
        ];
        if (!isset($allowedDocuments[$mime])) {
            showMessage('Payment documents must be PDF, JPEG, PNG, or WebP files.', 'danger');
            redirect(BASE_URL . '/index.php?page=owner/payments');
        }

        if (!is_dir(PAYMENT_DOCUMENTS_PATH) && !mkdir(PAYMENT_DOCUMENTS_PATH, 0700, true) && !is_dir(PAYMENT_DOCUMENTS_PATH)) {
            showMessage('Private document storage is unavailable.', 'danger');
            redirect(BASE_URL . '/index.php?page=owner/payments');
        }
        $documentName = bin2hex(random_bytes(16)) . '.' . $allowedDocuments[$mime];
        $documentPath = PAYMENT_DOCUMENTS_PATH . $documentName;
        if (!move_uploaded_file($file['tmp_name'], $documentPath)) {
            showMessage('The payment document could not be saved.', 'danger');
            redirect(BASE_URL . '/index.php?page=owner/payments');
        }

        $paymentModel = new Payment();
        $paymentId = $paymentModel->createOwnerSubmission([
            'reservation_id' => (int)$reservation['id'],
            'student_id' => (int)$reservation['student_id'],
            'boarding_house_id' => (int)$boardingHouse['id'],
            'amount' => number_format((float)$amount, 2, '.', ''),
            'payment_type' => $paymentType,
            'month_covered' => $monthCovered,
            'due_date' => $dueDate,
            'receipt_image' => $documentName,
            'notes' => $notes,
            'recorded_by' => (int)$_SESSION['user_id']
        ]);
        if (!$paymentId) {
            @unlink($documentPath);
            showMessage('Payment request could not be submitted.', 'danger');
            redirect(BASE_URL . '/index.php?page=owner/payments');
        }

        logActivity($_SESSION['user_id'], 'submit_payment_request', 'Submitted payment request #' . $paymentId . ' for reservation #' . $reservationId);
        showMessage('Payment request submitted to the administrator for review. The student will see it after approval.', 'success');
        redirect(BASE_URL . '/index.php?page=owner/payments');
    }

    if ($formAction === 'review_payment' && $isLoggedIn && $userRole === 'admin') {
        if (!validateCSRFToken($_POST['csrf_token'] ?? '')) {
            showMessage('Invalid security token', 'danger');
            redirect(BASE_URL . '/index.php?page=admin/payments');
        }
        $paymentId = filter_var($_POST['payment_id'] ?? null, FILTER_VALIDATE_INT);
        $decision = is_string($_POST['decision'] ?? null) ? $_POST['decision'] : '';
        $reviewNotes = sanitize($_POST['review_notes'] ?? '');
        $paymentModel = new Payment();
        $payment = $paymentId ? $paymentModel->getById($paymentId) : null;
        if (!$payment || $payment['approval_status'] !== 'pending'
            || !$paymentModel->reviewSubmission($paymentId, $decision, (int)$_SESSION['user_id'], $reviewNotes)) {
            showMessage('Payment request was not found or has already been reviewed.', 'warning');
            redirect(BASE_URL . '/index.php?page=admin/payments');
        }

        $student = (new Student())->getById($payment['student_id']);
        $owner = (new Owner())->getByUserId((int)$payment['recorded_by']);
        if ($decision === 'approved' && $student) {
            (new Notification())->send($student['user_id'], 'New Payment Due', 'A payment request for ' . formatCurrency((float)$payment['amount'] + (float)($payment['penalty_amount'] ?? 0)) . ' was approved and is now available in your payments.', 'warning');
        } elseif ($decision === 'rejected' && $owner) {
            (new Notification())->send($owner['user_id'], 'Payment Request Rejected', 'Payment request #' . $paymentId . ' was rejected by the administrator.', 'danger');
        }
        logActivity($_SESSION['user_id'], $decision . '_payment_request', ucfirst($decision) . ' payment request #' . $paymentId);
        showMessage('Payment request ' . $decision . '.', 'success');
        redirect(BASE_URL . '/index.php?page=admin/payments');
    }

    if ($formAction === 'manage_payment_penalty' && $isLoggedIn && $userRole === 'admin') {
        if (!validateCSRFToken($_POST['csrf_token'] ?? '')) {
            showMessage('Invalid security token', 'danger');
            redirect(BASE_URL . '/index.php?page=admin/payments');
        }

        $paymentId = filter_var($_POST['payment_id'] ?? null, FILTER_VALIDATE_INT);
        $decision = is_string($_POST['decision'] ?? null) ? $_POST['decision'] : '';
        $reason = is_string($_POST['reason'] ?? null) ? trim($_POST['reason']) : '';
        $paymentModel = new Payment();
        $payment = $paymentId ? $paymentModel->getById($paymentId) : null;
        $amount = $decision === 'apply' ? filter_var($_POST['penalty_amount'] ?? null, FILTER_VALIDATE_FLOAT) : null;

        if (!$payment || $reason === '' || strlen($reason) > 500) {
            showMessage('A valid payment and a reason of 1–500 characters are required.', 'danger');
            redirect(BASE_URL . '/index.php?page=admin/payments');
        }

        if ($decision === 'apply' && $amount !== false && $amount !== null && $amount > 0) {
            $success = $paymentModel->applyPenalty($paymentId, $amount, $reason, (int)$_SESSION['user_id']);
            $actionName = 'apply_payment_penalty';
            $description = 'Applied penalty ' . formatCurrency($amount) . ' to payment #' . $paymentId . '. Reason: ' . $reason;
            $message = 'Penalty applied.';
        } elseif ($decision === 'cancel') {
            $success = $paymentModel->cancelPenalty($paymentId, $reason, (int)$_SESSION['user_id']);
            $actionName = 'cancel_payment_penalty';
            $description = 'Cancelled penalty on payment #' . $paymentId . '. Reason: ' . $reason;
            $message = 'Penalty cancelled.';
        } else {
            showMessage('Choose a valid penalty action and amount.', 'danger');
            redirect(BASE_URL . '/index.php?page=admin/payments');
        }

        if (!$success) {
            showMessage($decision === 'cancel'
                ? 'Penalty could not be cancelled. It may already be settled or the payment may no longer be eligible.'
                : 'Penalty could not be applied. The payment may already be settled or have an active penalty.', 'warning');
            redirect(BASE_URL . '/index.php?page=admin/payments');
        }

        logActivity($_SESSION['user_id'], $actionName, $description);
        $notice = $decision === 'apply'
            ? 'An administrator added a penalty of ' . formatCurrency($amount) . ' to payment #' . $paymentId . '. Reason: ' . $reason
            : 'An administrator cancelled the penalty on payment #' . $paymentId . '. Reason: ' . $reason;
        if (($payment['target_role'] ?? 'student') === 'owner') {
            $owner = (new Owner())->getById((int)$payment['owner_id']);
            if ($owner) {
                (new Notification())->send($owner['user_id'], $decision === 'apply' ? 'Payment Penalty Added' : 'Payment Penalty Cancelled', $notice, $decision === 'apply' ? 'warning' : 'info');
            }
        } else {
            $student = (new Student())->getById((int)$payment['student_id']);
            if ($student) {
                (new Notification())->send($student['user_id'], $decision === 'apply' ? 'Payment Penalty Added' : 'Payment Penalty Cancelled', $notice, $decision === 'apply' ? 'warning' : 'info');
            }
        }
        showMessage($message, 'success');
        redirect(BASE_URL . '/index.php?page=admin/payments');
    }

    if ($formAction === 'submit_student_payment_proof' && $isLoggedIn && $userRole === 'student') {
        if (!validateCSRFToken($_POST['csrf_token'] ?? '')) {
            showMessage('Invalid security token.', 'danger');
            redirect(BASE_URL . '/index.php?page=student/payments');
        }

        $paymentId = filter_var($_POST['payment_id'] ?? null, FILTER_VALIDATE_INT);
        $amount = filter_var($_POST['proof_amount'] ?? null, FILTER_VALIDATE_FLOAT);
        $method = is_string($_POST['payment_method'] ?? null) ? $_POST['payment_method'] : '';
        $otherMethod = is_string($_POST['payment_method_other'] ?? null) ? trim($_POST['payment_method_other']) : '';
        $reference = is_string($_POST['reference_number'] ?? null) ? trim($_POST['reference_number']) : '';
        if (!$paymentId || $amount === false || $amount <= 0) {
            showMessage('Enter a valid payment amount and method.', 'danger');
            redirect(BASE_URL . '/index.php?page=student/payments');
        }

        $storedProof = storePrivatePaymentDocument($_FILES['payment_proof'] ?? null);
        if (isset($storedProof['error'])) {
            showMessage($storedProof['error'], 'danger');
            redirect(BASE_URL . '/index.php?page=student/payments');
        }

        $paymentModel = new Payment();
        $payment = $paymentModel->getById($paymentId);
        if (!$payment || !$paymentModel->submitStudentProof(
            $paymentId,
            (int)($_SESSION['student_id'] ?? 0),
            $amount,
            $method,
            $otherMethod,
            $reference,
            $storedProof['name']
        )) {
            if (is_file($storedProof['path']) && !unlink($storedProof['path'])) {
                error_log('BHMSS rejected payment proof file could not be removed.');
            }
            showMessage('Proof was not accepted. Check the unpaid balance and try again.', 'warning');
            redirect(BASE_URL . '/index.php?page=student/payments');
        }

        $previousProof = basename((string)($payment['proof_image'] ?? ''));
        if (in_array(($payment['proof_status'] ?? ''), ['rejected', 'approved'], true)
            && preg_match('/\A[a-f0-9]{32}\.(pdf|jpg|png|webp)\z/', $previousProof)
            && $previousProof !== $storedProof['name']
            && is_file(PAYMENT_DOCUMENTS_PATH . $previousProof)
            && !unlink(PAYMENT_DOCUMENTS_PATH . $previousProof)) {
            error_log('BHMSS replaced payment proof file could not be removed.');
        }

        $house = (new BoardingHouse())->getById((int)$payment['boarding_house_id']);
        $owner = $house ? (new Owner())->getById((int)$house['owner_id']) : null;
        if ($owner) {
            (new Notification())->send(
                (int)$owner['user_id'],
                'Student payment proof submitted',
                'A student submitted payment proof for payment #' . (int)$paymentId . '.',
                'info',
                BASE_URL . '/index.php?page=owner/payments'
            );
        }
        logActivity($_SESSION['user_id'], 'submit_student_payment_proof', 'Submitted proof for payment #' . (int)$paymentId);
        showMessage('Payment proof submitted to your boarding-house owner for confirmation.', 'success');
        redirect(BASE_URL . '/index.php?page=student/payments');
    }

    if ($formAction === 'review_student_payment_proof' && $isLoggedIn && $userRole === 'owner') {
        if (!validateCSRFToken($_POST['csrf_token'] ?? '')) {
            showMessage('Invalid security token.', 'danger');
            redirect(BASE_URL . '/index.php?page=owner/payments');
        }

        $paymentId = filter_var($_POST['payment_id'] ?? null, FILTER_VALIDATE_INT);
        $decision = is_string($_POST['decision'] ?? null) ? $_POST['decision'] : '';
        $notes = is_string($_POST['review_notes'] ?? null) ? trim($_POST['review_notes']) : '';
        $paymentModel = new Payment();
        $payment = $paymentId ? $paymentModel->getById($paymentId) : null;
        if (!$payment || strlen($notes) > 2000 || ($decision === 'rejected' && trim($notes) === '')
            || !$paymentModel->reviewStudentProof($paymentId, $decision, (int)$_SESSION['user_id'], $notes)) {
            showMessage('The proof could not be reviewed; it may already have been handled.', 'warning');
            redirect(BASE_URL . '/index.php?page=owner/payments');
        }

        $student = (new Student())->getById((int)$payment['student_id']);
        if ($student) {
            $approved = $decision === 'approved';
            (new Notification())->send(
                (int)$student['user_id'],
                $approved ? 'Payment confirmed by owner' : 'Payment proof rejected',
                $approved
                    ? 'Your payment proof for payment #' . (int)$paymentId . ' was confirmed by the owner.'
                    : 'Your payment proof for payment #' . (int)$paymentId . ' was rejected. ' . $notes,
                $approved ? 'success' : 'warning',
                BASE_URL . '/index.php?page=student/payments'
            );
        }
        logActivity(
            $_SESSION['user_id'],
            $decision . '_student_payment_proof',
            ucfirst($decision) . ' proof for payment #' . (int)$paymentId
        );
        showMessage('Payment proof ' . $decision . '.', 'success');
        redirect(BASE_URL . '/index.php?page=owner/payments');
    }

    if ($formAction === 'create_admin_bills' && $isLoggedIn && $userRole === 'admin') {
        if (!validateCSRFToken($_POST['csrf_token'] ?? '')) {
            showMessage('Invalid security token.', 'danger');
            redirect(BASE_URL . '/index.php?page=admin/payments');
        }

        $amount = filter_var($_POST['bill_amount'] ?? null, FILTER_VALIDATE_FLOAT);
        $title = is_string($_POST['bill_title'] ?? null) ? trim($_POST['bill_title']) : '';
        $description = is_string($_POST['bill_description'] ?? null) ? trim($_POST['bill_description']) : '';
        $dueDate = is_string($_POST['bill_due_date'] ?? null) ? trim($_POST['bill_due_date']) : '';
        $date = DateTime::createFromFormat('!Y-m-d', $dueDate);
        $dateErrors = DateTime::getLastErrors();
        if ($amount === false || $amount <= 0 || $amount > 10000000
            || $title === '' || strlen($title) > 150 || strlen($description) > 2000
            || !$date || ($dateErrors && ($dateErrors['warning_count'] || $dateErrors['error_count']))
            || $date->format('Y-m-d') !== $dueDate || $dueDate < date('Y-m-d')) {
            showMessage('Enter a title, valid amount, and due date that is today or later.', 'danger');
            redirect(BASE_URL . '/index.php?page=admin/payments');
        }

        $batch = (new AdminBill())->createBatch(
            $_POST['recipient_user_ids'] ?? [],
            is_string($_POST['recipient_scope'] ?? null) ? $_POST['recipient_scope'] : '',
            is_string($_POST['bill_batch_token'] ?? null) ? $_POST['bill_batch_token'] : '',
            (int)$_SESSION['user_id'],
            $title,
            $description,
            $amount,
            $dueDate
        );
        if (!$batch) {
            showMessage('Bills were not issued. Choose a valid recipient group or active recipients and refresh before retrying.', 'warning');
            redirect(BASE_URL . '/index.php?page=admin/payments');
        }

        $notificationFailures = 0;
        foreach ($batch['recipients'] as $recipient) {
            try {
                $recipientPage = $recipient['role'] === 'owner' ? 'owner/payments' : 'student/payments';
                if (!(new Notification())->send(
                    (int)$recipient['id'],
                    'New bill from administration',
                    'A bill for ' . formatCurrency((float)$amount) . ' is due ' . formatDate($dueDate) . '.',
                    'warning',
                    BASE_URL . '/index.php?page=' . $recipientPage
                )) {
                    $notificationFailures++;
                }
            } catch (Throwable $e) {
                $notificationFailures++;
                error_log('BHMSS admin bill notification failed: ' . $e->getMessage());
            }
        }
        logActivity($_SESSION['user_id'], 'issue_admin_bills', 'Issued bills to ' . count($batch['recipients']) . ' active users');
        showMessage(
            'Bills issued to ' . count($batch['recipients']) . ' users.'
                . ($notificationFailures ? ' ' . $notificationFailures . ' notification(s) could not be delivered.' : ''),
            $notificationFailures ? 'warning' : 'success'
        );
        redirect(BASE_URL . '/index.php?page=admin/payments');
    }

    if ($formAction === 'submit_admin_bill_proof' && $isLoggedIn
        && in_array($userRole, ['student', 'owner'], true)) {
        $paymentPage = $userRole === 'owner' ? 'owner/payments' : 'student/payments';
        if (!validateCSRFToken($_POST['csrf_token'] ?? '')) {
            showMessage('Invalid security token.', 'danger');
            redirect(BASE_URL . '/index.php?page=' . $paymentPage);
        }

        $billId = filter_var($_POST['bill_id'] ?? null, FILTER_VALIDATE_INT);
        $billModel = new AdminBill();
        $bill = $billId ? $billModel->getForUser($billId, (int)$_SESSION['user_id']) : null;
        if (!$bill || !in_array($bill['display_status'], ['unpaid', 'overdue'], true)
            || !in_array($bill['proof_status'], ['none', 'rejected'], true)) {
            showMessage('Choose an unpaid administration bill that is not already under review.', 'warning');
            redirect(BASE_URL . '/index.php?page=' . $paymentPage);
        }

        $method = is_string($_POST['payment_method'] ?? null) ? $_POST['payment_method'] : '';
        $otherMethod = is_string($_POST['payment_method_other'] ?? null) ? trim($_POST['payment_method_other']) : '';
        $reference = is_string($_POST['reference_number'] ?? null) ? trim($_POST['reference_number']) : '';
        $storedProof = storePrivatePaymentDocument($_FILES['payment_proof'] ?? null);
        if (isset($storedProof['error'])) {
            showMessage($storedProof['error'], 'danger');
            redirect(BASE_URL . '/index.php?page=' . $paymentPage);
        }
        if (!$billModel->submitProof(
            $billId,
            (int)$_SESSION['user_id'],
            $method,
            $otherMethod,
            $reference,
            $storedProof['name']
        )) {
            if (is_file($storedProof['path']) && !unlink($storedProof['path'])) {
                error_log('BHMSS rejected admin bill proof could not be removed.');
            }
            showMessage('Administration bill proof could not be submitted.', 'warning');
            redirect(BASE_URL . '/index.php?page=' . $paymentPage);
        }

        $previousProof = basename((string)($bill['proof_image'] ?? ''));
        if ($bill['proof_status'] === 'rejected'
            && preg_match('/\A[a-f0-9]{32}\.(pdf|jpg|png|webp)\z/', $previousProof)
            && $previousProof !== $storedProof['name']
            && is_file(PAYMENT_DOCUMENTS_PATH . $previousProof)
            && !unlink(PAYMENT_DOCUMENTS_PATH . $previousProof)) {
            error_log('BHMSS replaced admin bill proof file could not be removed.');
        }

        $admins = $db->resultSet("SELECT id FROM users WHERE role = 'admin' AND status = 'active'");
        foreach ($admins as $admin) {
            try {
                (new Notification())->send(
                    (int)$admin['id'],
                    'Admin bill payment proof submitted',
                    'A user submitted payment proof for administration bill #' . (int)$billId . '.',
                    'info',
                    BASE_URL . '/index.php?page=admin/payments'
                );
            } catch (Throwable $e) {
                error_log('BHMSS admin bill proof notification failed: ' . $e->getMessage());
            }
        }
        logActivity($_SESSION['user_id'], 'submit_admin_bill_proof', 'Submitted proof for admin bill #' . (int)$billId);
        showMessage('Administration bill proof submitted for administrator review.', 'success');
        redirect(BASE_URL . '/index.php?page=' . $paymentPage);
    }

    if ($formAction === 'review_admin_bill_proof' && $isLoggedIn && $userRole === 'admin') {
        if (!validateCSRFToken($_POST['csrf_token'] ?? '')) {
            showMessage('Invalid security token.', 'danger');
            redirect(BASE_URL . '/index.php?page=admin/payments');
        }

        $billId = filter_var($_POST['bill_id'] ?? null, FILTER_VALIDATE_INT);
        $decision = is_string($_POST['decision'] ?? null) ? $_POST['decision'] : '';
        $notes = is_string($_POST['review_notes'] ?? null) ? trim($_POST['review_notes']) : '';
        $billModel = new AdminBill();
        $bill = $billId ? $billModel->getById($billId) : null;
        if (!$bill || strlen($notes) > 2000
            || !$billModel->reviewProof($billId, $decision, (int)$_SESSION['user_id'], $notes)) {
            showMessage('Administration bill proof could not be reviewed; it may already be handled.', 'warning');
            redirect(BASE_URL . '/index.php?page=admin/payments');
        }

        $recipientPage = $bill['recipient_role'] === 'owner' ? 'owner/payments' : 'student/payments';
        try {
            (new Notification())->send(
                (int)$bill['recipient_user_id'],
                'Admin bill payment ' . ucfirst($decision),
                $decision === 'approved'
                    ? 'Your payment for "' . $bill['title'] . '" has been confirmed.'
                    : 'Your payment proof for "' . $bill['title'] . '" was rejected. ' . $notes,
                $decision === 'approved' ? 'success' : 'warning',
                BASE_URL . '/index.php?page=' . $recipientPage
            );
        } catch (Throwable $e) {
            error_log('BHMSS admin bill review notification failed: ' . $e->getMessage());
        }
        logActivity($_SESSION['user_id'], $decision . '_admin_bill_proof', ucfirst($decision) . ' proof for admin bill #' . (int)$billId);
        showMessage('Admin bill proof ' . $decision . '.', 'success');
        redirect(BASE_URL . '/index.php?page=admin/payments');
    }

    // Student profile update
    if ($formAction === 'update_profile' && $isLoggedIn && $userRole === 'student') {
        if (!validateCSRFToken($_POST['csrf_token'] ?? '')) {
            showMessage('Invalid security token', 'danger');
            redirect(BASE_URL . '/index.php?page=student/profile');
        }
        
        $studentId = (int)($_SESSION['student_id'] ?? 0);
        $studentModel = new Student();
        $student = $studentModel->getById($studentId);
        $email = is_string($_POST['email'] ?? null) ? strtolower(trim($_POST['email'])) : '';
        $password = is_string($_POST['new_password'] ?? null) ? $_POST['new_password'] : '';
        $confirmPassword = is_string($_POST['confirm_password'] ?? null) ? $_POST['confirm_password'] : '';
        $firstName = is_string($_POST['first_name'] ?? null) ? trim($_POST['first_name']) : '';
        $lastName = is_string($_POST['last_name'] ?? null) ? trim($_POST['last_name']) : '';
        $middleName = is_string($_POST['middle_name'] ?? null) ? trim($_POST['middle_name']) : '';
        $phone = is_string($_POST['phone'] ?? null) ? trim($_POST['phone']) : '';
        $address = is_string($_POST['address'] ?? null) ? trim($_POST['address']) : null;
        $course = is_string($_POST['course'] ?? null) ? trim($_POST['course']) : '';
        $yearLevel = filter_var($_POST['year_level'] ?? null, FILTER_VALIDATE_INT);
        $gender = is_string($_POST['gender'] ?? null) ? $_POST['gender'] : '';
        $emergencyContactName = is_string($_POST['emergency_contact_name'] ?? null)
            ? trim($_POST['emergency_contact_name'])
            : '';
        $emergencyContactPhone = is_string($_POST['emergency_contact_phone'] ?? null)
            ? trim($_POST['emergency_contact_phone'])
            : '';
        $userModel = new User();

        if (!$student) {
            showMessage('Student profile not found.', 'danger');
            redirect(BASE_URL . '/index.php?page=student/profile');
        }
        if ($firstName === '' || strlen($firstName) > 50 || $lastName === '' || strlen($lastName) > 50
            || strlen($middleName) > 50 || ($phone !== '' && !validatePhone($phone))
            || $address === null || strlen($address) > 2000
            || strlen($course) > 100 || !in_array($yearLevel, [1, 2, 3, 4], true)
            || !in_array($gender, ['male', 'female', 'other'], true)
            || strlen($emergencyContactName) > 100
            || ($emergencyContactPhone !== '' && !validatePhone($emergencyContactPhone))) {
            showMessage('Check the name, phone, address, course, year level, gender, and emergency-contact fields.', 'danger');
            redirect(BASE_URL . '/index.php?page=student/profile');
        }
        if (strlen($email) > 100 || !validateEmail($email) || $userModel->emailExists($email, (int)$_SESSION['user_id'])) {
            showMessage('Enter a valid email address that is not already in use.', 'danger');
            redirect(BASE_URL . '/index.php?page=student/profile');
        }
        if (($password !== '' || $confirmPassword !== '')
            && ($password === '' || validatePassword($password) !== true || $password !== $confirmPassword)) {
            $passwordValidation = $password === '' ? ['Enter a new password.'] : validatePassword($password);
            showMessage($password !== $confirmPassword
                ? 'New password and confirmation must match.'
                : implode(' ', $passwordValidation), 'danger');
            redirect(BASE_URL . '/index.php?page=student/profile');
        }

        $photoUpload = storePublicImageUpload(
            $_FILES['profile_photo'] ?? null,
            'Images/Students/' . $studentId . '/profile_images'
        );
        if (isset($photoUpload['error'])) {
            showMessage($photoUpload['error'], 'danger');
            redirect(BASE_URL . '/index.php?page=student/profile');
        }
        
        $data = [
            'first_name' => sanitize($firstName),
            'last_name' => sanitize($lastName),
            'middle_name' => sanitize($middleName),
            'phone' => sanitize($phone),
            'address' => sanitize($_POST['address'] ?? ''),
            'course' => sanitize($course),
            'year_level' => $yearLevel,
            'gender' => $gender,
            'emergency_contact_name' => sanitize($emergencyContactName),
            'emergency_contact_phone' => sanitize($emergencyContactPhone)
        ];
        if (isset($photoUpload['name'])) {
            $data['photo'] = $photoUpload['name'];
        }
        
        $userData = ['email' => $email];
        if ($password !== '') {
            $userData['password'] = $password;
        }

        $db->beginTransaction();
        try {
            if (!$studentModel->update($studentId, $data)
                || !$userModel->update((int)$_SESSION['user_id'], $userData)
                || !$db->commit()) {
                throw new RuntimeException('Student profile update could not be saved.');
            }
        } catch (Throwable $e) {
            if ($db->getConnection()->inTransaction()) {
                $db->rollBack();
            }
            if (isset($photoUpload['name'])) {
                deleteStoredImageUpload($photoUpload['name']);
            }
            error_log('BHMSS student profile update failed: ' . $e->getMessage());
            showMessage('Profile could not be updated. Please try again.', 'danger');
            redirect(BASE_URL . '/index.php?page=student/profile');
        }
        if (isset($photoUpload['name']) && !empty($student['photo'])) {
            deleteStoredImageUpload($student['photo']);
        }
        $_SESSION['user_email'] = $email;
        showMessage('Profile updated successfully.', 'success');
        logActivity($_SESSION['user_id'], 'update_profile', 'Updated profile');
        
        redirect(BASE_URL . '/index.php?page=student/profile');
    }
    
    // Owner profile update
    if ($formAction === 'update_owner_profile' && $isLoggedIn && $userRole === 'owner') {
        if (!validateCSRFToken($_POST['csrf_token'] ?? '')) {
            showMessage('Invalid security token', 'danger');
            redirect(BASE_URL . '/index.php?page=owner/profile');
        }
        
        $ownerId = (int)($_SESSION['owner_id'] ?? 0);
        $ownerModel = new Owner();
        $owner = $ownerModel->getById($ownerId);
        $password = is_string($_POST['new_password'] ?? null) ? $_POST['new_password'] : '';
        $confirmPassword = is_string($_POST['confirm_password'] ?? null) ? $_POST['confirm_password'] : '';
        $firstName = is_string($_POST['first_name'] ?? null) ? trim($_POST['first_name']) : '';
        $lastName = is_string($_POST['last_name'] ?? null) ? trim($_POST['last_name']) : '';
        $middleName = is_string($_POST['middle_name'] ?? null) ? trim($_POST['middle_name']) : '';
        $phone = is_string($_POST['phone'] ?? null) ? trim($_POST['phone']) : '';
        $address = is_string($_POST['address'] ?? null) ? trim($_POST['address']) : '';
        $gender = is_string($_POST['gender'] ?? null) ? $_POST['gender'] : '';
        if (!$owner) {
            showMessage('Owner profile not found.', 'danger');
            redirect(BASE_URL . '/index.php?page=owner/profile');
        }
        if ($firstName === '' || strlen($firstName) > 50 || $lastName === '' || strlen($lastName) > 50
            || strlen($middleName) > 50 || !validatePhone($phone) || $address === ''
            || strlen($address) > 2000 || !in_array($gender, ['male', 'female', 'other'], true)) {
            showMessage('Enter valid name, phone, address, and gender details.', 'danger');
            redirect(BASE_URL . '/index.php?page=owner/profile');
        }
        if (($password !== '' || $confirmPassword !== '')
            && ($password === '' || validatePassword($password) !== true || $password !== $confirmPassword)) {
            $passwordValidation = $password === '' ? ['Enter a new password.'] : validatePassword($password);
            showMessage($password !== $confirmPassword
                ? 'New password and confirmation must match.'
                : implode(' ', $passwordValidation), 'danger');
            redirect(BASE_URL . '/index.php?page=owner/profile');
        }

        $photoUpload = storePublicImageUpload(
            $_FILES['profile_photo'] ?? null,
            'Owners_PayMethod/' . $ownerId . '/profile_images'
        );
        if (isset($photoUpload['error'])) {
            showMessage($photoUpload['error'], 'danger');
            redirect(BASE_URL . '/index.php?page=owner/profile');
        }
        
        $data = [
            'first_name' => sanitize($firstName),
            'last_name' => sanitize($lastName),
            'middle_name' => sanitize($middleName),
            'phone' => sanitize($phone),
            'address' => sanitize($address),
            'gender' => $gender
        ];
        if (isset($photoUpload['name'])) {
            $data['photo'] = $photoUpload['name'];
        }
        
        $db->beginTransaction();
        try {
            if (!$ownerModel->update($ownerId, $data)) {
                throw new RuntimeException('Owner profile update could not be saved.');
            }
            if ($password !== '' && !(new User())->update((int)$_SESSION['user_id'], ['password' => $password])) {
                throw new RuntimeException('Owner password update could not be saved.');
            }
            if (!$db->commit()) {
                throw new RuntimeException('Owner profile update could not be committed.');
            }
        } catch (Throwable $e) {
            if ($db->getConnection()->inTransaction()) {
                $db->rollBack();
            }
            if (isset($photoUpload['name'])) {
                deleteStoredImageUpload($photoUpload['name']);
            }
            error_log('BHMSS owner profile update failed: ' . $e->getMessage());
            showMessage('Profile could not be updated. Please try again.', 'danger');
            redirect(BASE_URL . '/index.php?page=owner/profile');
        }
        if (isset($photoUpload['name']) && !empty($owner['photo'])) {
            deleteStoredImageUpload($owner['photo']);
        }
        showMessage('Profile updated successfully.', 'success');
        logActivity($_SESSION['user_id'], 'update_profile', 'Updated profile');
        
        redirect(BASE_URL . '/index.php?page=owner/profile');
    }
    
    // Student reservation
    if ($formAction === 'submit_reservation' && $isLoggedIn && $userRole === 'student') {
        if (!validateCSRFToken($_POST['csrf_token'] ?? '')) {
            showMessage('Invalid security token', 'danger');
            redirect(BASE_URL . '/index.php?page=student/search');
        }
        
        $studentId = $_SESSION['student_id'] ?? 0;
        $bhId = intval($_POST['boarding_house_id'] ?? 0);
        $roomId = intval($_POST['room_id'] ?? 0);
        $moveInDate = trim((string)($_POST['move_in_date'] ?? ''));
        $duration = intval($_POST['duration'] ?? 1);

        $date = DateTime::createFromFormat('!Y-m-d', $moveInDate);
        $dateErrors = DateTime::getLastErrors();
        if (!$date || ($dateErrors && ($dateErrors['warning_count'] || $dateErrors['error_count'])) || $date->format('Y-m-d') !== $moveInDate || $date < new DateTime('today') || $duration < 1 || $duration > 24) {
            showMessage('Choose a valid move-in date and a duration between 1 and 24 months.', 'danger');
            redirect(BASE_URL . '/index.php?page=student/boarding-house&id=' . $bhId);
        }

        $bhModel = new BoardingHouse();
        $boardingHouse = $bhModel->getById($bhId);
        if (!$boardingHouse || $boardingHouse['accreditation_status'] !== 'approved' || !(int)$boardingHouse['is_active']) {
            showMessage('That boarding house is not currently accepting reservations.', 'danger');
            redirect(BASE_URL . '/index.php?page=student/search');
        }

        $roomModel = new Room();
        $room = $roomModel->getById($roomId);
        if (!$room || (int)$room['boarding_house_id'] !== $bhId || !(int)$room['is_available'] || (int)$room['current_occupancy'] >= (int)$room['capacity']) {
            showMessage('Choose an available room in this boarding house.', 'danger');
            redirect(BASE_URL . '/index.php?page=student/boarding-house&id=' . $bhId);
        }

        $resModel = new Reservation();
        
        $moveIn = new DateTime($moveInDate);
        $moveOut = clone $moveIn;
        $moveOut->add(new DateInterval('P' . $duration . 'M'));
        
        $data = [
            'student_id' => $studentId,
            'boarding_house_id' => $bhId,
            'room_id' => $roomId > 0 ? $roomId : null,
            'move_in_date' => $moveInDate,
            'move_out_date' => $moveOut->format('Y-m-d'),
            'duration_months' => $duration,
            'status' => 'pending',
            'notes' => sanitize($_POST['notes'] ?? '')
        ];
        
        $db->beginTransaction();
        try {
            $db->query('SELECT id FROM students WHERE id = :student_id FOR UPDATE');
            $db->bind('student_id', $studentId);
            if (!$db->single()) {
                throw new RuntimeException('Student profile not found.');
            }
            $db->query("SELECT id FROM reservations WHERE student_id = :student_id AND status IN ('pending', 'approved') LIMIT 1");
            $db->bind('student_id', $studentId);
            if ($db->single()) {
                $db->rollBack();
                showMessage('You already have a pending or approved reservation.', 'warning');
                redirect(BASE_URL . '/index.php?page=student/reservations');
            }
            if (!$resModel->create($data)) {
                throw new RuntimeException('Reservation could not be created.');
            }
            $db->commit();
        } catch (Throwable $e) {
            if ($db->getConnection()->inTransaction()) {
                $db->rollBack();
            }
            error_log('BHMSS reservation submission failed: ' . $e->getMessage());
            showMessage('Reservation could not be saved. Please try again.', 'danger');
            redirect(BASE_URL . '/index.php?page=student/boarding-house&id=' . $bhId);
        }
        showMessage('Reservation submitted!', 'success');
        logActivity($_SESSION['user_id'], 'submit_reservation', 'Submitted reservation for BH #' . $bhId);
        
        redirect(BASE_URL . '/index.php?page=student/reservations');
    }
    
    // Admin reject user (POST form)
    if ($formAction === 'reject_user' && $isLoggedIn && $userRole === 'admin') {
        if (!validateCSRFToken($_POST['csrf_token'] ?? '')) {
            showMessage('Invalid security token', 'danger');
            redirect(BASE_URL . '/index.php?page=admin/users');
        }
        
        $userId = intval($_POST['user_id'] ?? 0);
        $reason = sanitize($_POST['rejection_reason'] ?? '');
        
        if ($userId > 0) {
            $userModel = new User();
            $user = $userModel->getById($userId);
            
            if ($user) {
                // Retain the account record for audit and preserve related registration data.
                $notificationModel = new Notification();
                $notificationModel->send($userId, 'Registration Rejected', 'Your registration has been rejected. Reason: ' . ($reason !== '' ? $reason : 'No reason was provided.'), 'danger');
                $userModel->updateStatus($userId, 'rejected');
                showMessage('User registration rejected.', 'info');
                logActivity($_SESSION['user_id'], 'reject_user', 'Rejected user #' . $userId . ' (' . $user['email'] . ') - Reason: ' . $reason);
            }
        }
        
        redirect(BASE_URL . '/index.php?page=admin/users');
    }
    
    // Student feedback
    if ($formAction === 'submit_feedback' && $isLoggedIn && $userRole === 'student') {
        if (!validateCSRFToken($_POST['csrf_token'] ?? '')) {
            showMessage('Invalid security token', 'danger');
            redirect(BASE_URL . '/index.php?page=student/search');
        }
        
        $studentId = $_SESSION['student_id'] ?? 0;
        $bhId = intval($_POST['boarding_house_id'] ?? 0);
        $rating = intval($_POST['rating'] ?? 5);
        $comment = sanitize($_POST['comment'] ?? '');
        $feedbackModel = new Feedback();
        $bhModel = new BoardingHouse();
        $boardingHouse = $bhModel->getById($bhId);

        if ($bhId < 1 || !$boardingHouse || ($boardingHouse['accreditation_status'] ?? '') !== 'approved') {
            showMessage('Please select an approved boarding house.', 'danger');
            redirect(BASE_URL . '/index.php?page=student/feedback');
        }
        if ($rating < 1 || $rating > 5) {
            showMessage('Rating must be between 1 and 5.', 'danger');
            redirect(BASE_URL . '/index.php?page=student/feedback');
        }
        if ($feedbackModel->hasReviewed($studentId, $bhId)) {
            showMessage('You have already submitted feedback for this boarding house.', 'warning');
            redirect(BASE_URL . '/index.php?page=student/feedback');
        }
        
        $data = [
            'student_id' => $studentId,
            'boarding_house_id' => $bhId,
            'rating' => $rating,
            'comment' => $comment,
            'status' => 'pending'
        ];
        
        $feedbackModel->create($data);
        showMessage('Thank you for your feedback!', 'success');
        logActivity($_SESSION['user_id'], 'submit_feedback', 'Submitted feedback for BH #' . $bhId);
        redirect(BASE_URL . '/index.php?page=student/feedback');
    }

    if ($formAction === 'send_emergency' && $isLoggedIn && $userRole === 'admin') {
        if (!validateCSRFToken($_POST['csrf_token'] ?? '')) {
            showMessage('Invalid security token', 'danger');
            redirect(BASE_URL . '/index.php?page=admin/emergency');
        }

        $title = trim((string)($_POST['title'] ?? ''));
        $message = trim((string)($_POST['message'] ?? ''));
        $target = (string)($_POST['target_type'] ?? '');
        $priority = (string)($_POST['priority'] ?? 'medium');
        if ($title === '' || $message === '' || strlen($title) > 150 || !in_array($target, ['all', 'student', 'owner'], true) || !in_array($priority, ['low', 'medium', 'high', 'critical'], true)) {
            showMessage('Provide a title, message, valid audience, and priority.', 'danger');
            redirect(BASE_URL . '/index.php?page=admin/emergency');
        }

        $roleCondition = $target === 'all' ? '' : ' AND role = :role';
        $db->query("SELECT id FROM users WHERE status = 'active'" . $roleCondition);
        if ($target !== 'all') {
            $db->bind('role', $target);
        }
        $recipientIds = array_column($db->resultSet(), 'id');
        if (!$recipientIds) {
            showMessage('There are no active users in the selected audience.', 'warning');
            redirect(BASE_URL . '/index.php?page=admin/emergency');
        }

        $broadcastTitle = strtoupper($priority) === 'MEDIUM' ? sanitize($title) : '[' . strtoupper($priority) . '] ' . sanitize($title);
        (new Notification())->sendEmergency($recipientIds, $broadcastTitle, sanitize($message));
        $db->insert('emergency_broadcasts', [
            'admin_id' => $_SESSION['user_id'],
            'title' => $broadcastTitle,
            'message' => sanitize($message),
            'target_type' => $target === 'owner' ? 'owner' : ($target === 'student' ? 'student' : 'all'),
            'status' => 'sent',
            'sent_at' => date('Y-m-d H:i:s')
        ]);
        logActivity($_SESSION['user_id'], 'emergency_broadcast', 'Broadcast sent to ' . count($recipientIds) . ' users');
        showMessage('Emergency broadcast sent to ' . count($recipientIds) . ' active users.', 'success');
        redirect(BASE_URL . '/index.php?page=admin/emergency');
    }
}

// Auth routes (no authentication required)
$authPages = ['home', 'auth/login', 'auth/register', 'auth/register-owner'];

// Redirect to appropriate dashboard if already logged in
if ($isLoggedIn && in_array($page, ['home', 'auth/login', 'auth/register', 'auth/register-owner'])) {
    if ($userRole === 'admin') {
        redirect(BASE_URL . '/admin/dashboard');
    } elseif ($userRole === 'owner') {
        redirect(BASE_URL . '/owner/dashboard');
    } elseif ($userRole === 'student') {
        redirect(BASE_URL . '/student/dashboard');
    }
}

// Route handling
switch ($page) {
    // Public pages
    case 'home':
        if ($isLoggedIn) {
            if ($userRole === 'admin') redirect(BASE_URL . '/admin/dashboard');
            elseif ($userRole === 'owner') redirect(BASE_URL . '/owner/dashboard');
            elseif ($userRole === 'student') redirect(BASE_URL . '/student/dashboard');
        }
        $homeStats = [
            'houses' => (int)($db->single("SELECT COUNT(*) AS count FROM boarding_houses WHERE accreditation_status = 'approved' AND is_active = 1")['count'] ?? 0),
            'students' => (int)($db->single("SELECT COUNT(*) AS count FROM students s JOIN users u ON s.user_id = u.id WHERE u.status = 'active'")['count'] ?? 0),
            'rooms' => (int)($db->single("SELECT COUNT(*) AS count FROM rooms r JOIN boarding_houses bh ON r.boarding_house_id = bh.id WHERE r.is_available = 1 AND r.current_occupancy < r.capacity AND bh.accreditation_status = 'approved' AND bh.is_active = 1")['count'] ?? 0),
            'radius' => getSystemSetting('radius_limit', RADIUS_LIMIT)
        ];
        include VIEW_PATH . 'home.php';
        break;
        
    case 'auth/login':
        include VIEW_PATH . 'auth/login.php';
        break;

    case 'auth/forgot-password':
        include VIEW_PATH . 'auth/forgot_password.php';
        break;
        
    case 'auth/register':
        include VIEW_PATH . 'auth/register.php';
        break;
        
    case 'auth/register-owner':
        include VIEW_PATH . 'auth/register_owner.php';
        break;
        
    case 'login':
        (new AuthController())->handleLogin();
        break;
        
    case 'register':
        // Handle student registration
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = [
                'role' => 'student',
                'email' => strtolower(trim((string)($_POST['email'] ?? ''))),
                'password' => $_POST['password'] ?? '',
                'status' => 'active'
            ];
            
            if (!validateCSRFToken($_POST['csrf_token'] ?? '')) {
                showMessage('Invalid security token', 'danger');
                redirect(BASE_URL . '/index.php?page=auth/register');
            }
            $password = is_string($_POST['password'] ?? null) ? $_POST['password'] : '';
            $confirmPassword = is_string($_POST['confirm_password'] ?? null) ? $_POST['confirm_password'] : '';
            if (!validateEmail($data['email'])) {
                showMessage('Please enter a valid email address.', 'danger');
                redirect(BASE_URL . '/index.php?page=auth/register');
            }
            $passwordValidation = validatePassword($password);
            if ($passwordValidation !== true) {
                showMessage(implode(' ', $passwordValidation), 'danger');
                redirect(BASE_URL . '/index.php?page=auth/register');
            }
            if ($password !== $confirmPassword) {
                showMessage('Passwords do not match', 'danger');
                redirect(BASE_URL . '/index.php?page=auth/register');
            }
            $data['password'] = $password;
            
            $userModel = new User();
            $studentIdValue = is_string($_POST['student_id'] ?? null) ? trim($_POST['student_id']) : '';
            $firstName = is_string($_POST['first_name'] ?? null) ? trim($_POST['first_name']) : '';
            $lastName = is_string($_POST['last_name'] ?? null) ? trim($_POST['last_name']) : '';
            $yearLevel = filter_var($_POST['year_level'] ?? null, FILTER_VALIDATE_INT);
            $gender = (string)sanitize($_POST['gender'] ?? 'other');
            $phone = (string)sanitize($_POST['phone'] ?? '');
            if (!validateStudentId($studentIdValue) || $firstName === '' || $lastName === '' || strlen($firstName) > 50 || strlen($lastName) > 50
                || $yearLevel === false || $yearLevel < 1 || $yearLevel > 4 || !in_array($gender, ['male', 'female', 'other'], true)
                || ($phone !== '' && !validatePhone($phone))) {
                showMessage('Enter a valid student ID, name, year level, gender, and phone number.', 'danger');
                redirect(BASE_URL . '/index.php?page=auth/register');
            }
            if ($userModel->emailExists($data['email'])) {
                showMessage('Email already registered', 'danger');
                redirect(BASE_URL . '/index.php?page=auth/register');
            }
            $studentModel = new Student();
            if ($studentModel->studentIdExists($studentIdValue)) {
                showMessage('Student ID already registered.', 'danger');
                redirect(BASE_URL . '/index.php?page=auth/register');
            }

            $db->beginTransaction();
            try {
                $userId = $userModel->create($data);
                $studentData = [
                    'user_id' => $userId,
                    'student_id' => sanitize($studentIdValue),
                    'first_name' => sanitize($firstName),
                    'last_name' => sanitize($lastName),
                    'middle_name' => sanitize($_POST['middle_name'] ?? ''),
                    'phone' => sanitize($_POST['phone'] ?? ''),
                    'course' => sanitize($_POST['course'] ?? ''),
                    'year_level' => $yearLevel,
                    'gender' => $gender,
                    'address' => sanitize($_POST['address'] ?? ''),
                    'is_unifast_scholar' => isset($_POST['is_unifast_scholar']) ? 1 : 0
                ];
                $profileId = $userId ? $studentModel->create($studentData) : false;
                if (!$userId || !$profileId) {
                    throw new RuntimeException('Student registration could not be completed.');
                }
                $db->commit();
                logActivity($userId, 'register', 'Student registered');
                showMessage('Registration successful! Please login.', 'success');
                redirect(BASE_URL . '/index.php?page=auth/login');
            } catch (Throwable $e) {
                if ($db->getConnection()->inTransaction()) {
                    $db->rollBack();
                }
                error_log('BHMSS student registration failed: ' . $e->getMessage());
                showMessage('Registration failed. Please try again.', 'danger');
                redirect(BASE_URL . '/index.php?page=auth/register');
            }
        }
        break;
        
    case 'register-owner':
        // Handle owner registration
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = [
                'role' => 'owner',
                'email' => strtolower(trim((string)($_POST['email'] ?? ''))),
                'password' => $_POST['password'] ?? '',
                'status' => 'pending' // Requires admin approval
            ];
            
            if (!validateCSRFToken($_POST['csrf_token'] ?? '')) {
                showMessage('Invalid security token', 'danger');
                redirect(BASE_URL . '/index.php?page=auth/register-owner');
            }
            $password = is_string($_POST['password'] ?? null) ? $_POST['password'] : '';
            $confirmPassword = is_string($_POST['confirm_password'] ?? null) ? $_POST['confirm_password'] : '';
            if (!validateEmail($data['email'])) {
                showMessage('Please enter a valid email address', 'danger');
                redirect(BASE_URL . '/index.php?page=auth/register-owner');
            }
            $passwordValidation = validatePassword($password);
            if ($passwordValidation !== true) {
                showMessage(implode(' ', $passwordValidation), 'danger');
                redirect(BASE_URL . '/index.php?page=auth/register-owner');
            }
            if ($password !== $confirmPassword) {
                showMessage('Passwords do not match', 'danger');
                redirect(BASE_URL . '/index.php?page=auth/register-owner');
            }
            $data['password'] = $password;
            
            $requiredOwnerFields = ['first_name', 'last_name', 'phone', 'address', 'boarding_house_name', 'boarding_house_address'];
            foreach ($requiredOwnerFields as $field) {
                if (!is_string($_POST[$field] ?? null) || trim($_POST[$field]) === '') {
                    showMessage('Please complete all required owner and boarding house details.', 'danger');
                    redirect(BASE_URL . '/index.php?page=auth/register-owner');
                }
            }

            $ownerPhone = sanitize($_POST['phone'] ?? '');
            $ownerRates = [
                'rental_single' => filter_var($_POST['rental_single'] ?? getSystemSetting('default_rental_single', DEFAULT_RENTAL_SINGLE), FILTER_VALIDATE_FLOAT),
                'rental_double' => filter_var($_POST['rental_double'] ?? getSystemSetting('default_rental_double', DEFAULT_RENTAL_DOUBLE), FILTER_VALIDATE_FLOAT),
                'rental_triple' => filter_var($_POST['rental_triple'] ?? getSystemSetting('default_rental_triple', DEFAULT_RENTAL_TRIPLE), FILTER_VALIDATE_FLOAT)
            ];
            if (!validatePhone($ownerPhone)) {
                showMessage('Enter a valid Philippine phone number.', 'danger');
                redirect(BASE_URL . '/index.php?page=auth/register-owner');
            }
            foreach ($ownerRates as $rate) {
                if ($rate === false || $rate <= 0 || $rate > 10000000) {
                    showMessage('Enter valid positive monthly room rates.', 'danger');
                    redirect(BASE_URL . '/index.php?page=auth/register-owner');
                }
            }

            $userModel = new User();
            if ($userModel->emailExists($data['email'])) {
                showMessage('Email already registered', 'danger');
                redirect(BASE_URL . '/index.php?page=auth/register-owner');
            }

            $permitUpload = storePrivateBusinessPermitImage($_FILES['business_permit'] ?? null);
            if (isset($permitUpload['error'])) {
                showMessage($permitUpload['error'], 'danger');
                redirect(BASE_URL . '/index.php?page=auth/register-owner');
            }
            $permitName = $permitUpload['name'];
            $registrationCommitted = false;

            try {
                $db->beginTransaction();
                $userId = $userModel->create($data);
                if (!$userId) {
                    throw new RuntimeException('Owner account could not be created.');
                }
                $ownerModel = new Owner();
                $ownerData = [
                    'user_id' => $userId,
                    'first_name' => sanitize($_POST['first_name'] ?? ''),
                    'last_name' => sanitize($_POST['last_name'] ?? ''),
                    'phone' => sanitize($_POST['phone'] ?? ''),
                    'address' => sanitize($_POST['address'] ?? ''),
                    'business_permit' => $permitName
                ];
                
                $ownerId = $ownerModel->create($ownerData);
                if (!$ownerId) {
                    throw new RuntimeException('Owner profile could not be created.');
                }
                $bhModel = new BoardingHouse();
                $bhData = [
                    'owner_id' => $ownerId,
                    'name' => sanitize($_POST['boarding_house_name']),
                    'address' => sanitize($_POST['boarding_house_address']),
                    'description' => sanitize($_POST['description'] ?? ''),
                    'rental_single' => $ownerRates['rental_single'],
                    'rental_double' => $ownerRates['rental_double'],
                    'rental_triple' => $ownerRates['rental_triple'],
                    'accreditation_status' => 'pending'
                ];
                if (!$bhModel->create($bhData)) {
                    throw new RuntimeException('Boarding house could not be created.');
                }
                $db->commit();
                $registrationCommitted = true;
                logActivity($userId, 'register', 'Owner registered');
                showMessage('Registration submitted! Your account requires admin approval.', 'success');
                redirect(BASE_URL . '/index.php?page=auth/login');
            } catch (Throwable $e) {
                if ($db->getConnection()->inTransaction()) {
                    $db->rollBack();
                }
                if (!$registrationCommitted) {
                    deletePrivateBusinessPermitImage($permitName);
                }
                error_log('BHMSS owner registration failed: ' . $e->getMessage());
                showMessage('Registration failed. Please try again.', 'danger');
                redirect(BASE_URL . '/index.php?page=auth/register-owner');
            }
        }
        break;
        
    case 'logout':
        // Require POST method for logout security
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            redirect(BASE_URL . '/index.php?page=auth/login');
        }
        
        // Validate CSRF token
        if (!validateCSRFToken($_POST['csrf_token'] ?? '')) {
            showMessage('Invalid security token', 'danger');
            redirect(BASE_URL . '/index.php?page=auth/login');
        }
        
        if ($isLoggedIn) {
            logActivity($_SESSION['user_id'], 'logout', 'User logged out');
        }
        session_destroy();
        showMessage('You have been logged out', 'info');
        redirect(BASE_URL . '/index.php?page=auth/login');
        break;

    case 'business-permit':
        if (!$isLoggedIn || $userRole !== 'admin') {
            http_response_code(403);
            exit;
        }

        $permitOwnerId = filter_var($_GET['owner_id'] ?? null, FILTER_VALIDATE_INT);
        $permitOwner = $permitOwnerId ? (new Owner())->getById($permitOwnerId) : null;
        $permitName = (string)($permitOwner['business_permit'] ?? '');
        $permitPath = resolvePrivateBusinessPermitPath($permitName);
        if (!$permitOwner || $permitPath === null) {
            http_response_code(404);
            exit;
        }

        $permitMime = (new finfo(FILEINFO_MIME_TYPE))->file($permitPath);
        $permitMimeTypes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
        if (!in_array($permitMime, $permitMimeTypes, true)) {
            http_response_code(404);
            exit;
        }
        header('Content-Type: ' . $permitMime);
        header('Content-Length: ' . filesize($permitPath));
        header('Content-Disposition: inline; filename="business-permit-' . (int)$permitOwnerId . '.' . pathinfo($permitName, PATHINFO_EXTENSION) . '"');
        header('Cache-Control: private, no-store');
        header('X-Content-Type-Options: nosniff');
        header("Content-Security-Policy: sandbox; default-src 'none'");
        readfile($permitPath);
        exit;

    case 'storage-image':
        $relativePath = is_string($_GET['path'] ?? null) ? $_GET['path'] : '';
        $imagePath = resolveStoredImagePath($relativePath);
        if ($imagePath === null || !is_file($imagePath)) {
            http_response_code(404);
            exit;
        }
        $mime = (new finfo(FILEINFO_MIME_TYPE))->file($imagePath);
        $imageTypes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
        if (!in_array($mime, $imageTypes, true)) {
            http_response_code(404);
            exit;
        }
        header('Content-Type: ' . $mime);
        header('Content-Length: ' . filesize($imagePath));
        header('Cache-Control: public, max-age=3600');
        header('X-Content-Type-Options: nosniff');
        readfile($imagePath);
        exit;

    case 'payment-document':
        if (!$isLoggedIn) {
            http_response_code(403);
            exit;
        }
        $paymentId = filter_var($_GET['id'] ?? null, FILTER_VALIDATE_INT);
        $payment = $paymentId ? (new Payment())->getById($paymentId) : null;
        $canView = false;
        if ($payment && $userRole === 'admin') {
            $canView = true;
        } elseif ($payment && $userRole === 'owner') {
            $owner = (new Owner())->getByUserId((int)$_SESSION['user_id']);
            $house = $owner ? (new BoardingHouse())->getByOwnerId((int)$owner['id']) : null;
            $canView = $house && (int)$house['id'] === (int)$payment['boarding_house_id']
                && (($payment['target_role'] ?? 'student') === 'student'
                    || (int)($payment['owner_id'] ?? 0) === (int)$owner['id']);
        } elseif ($payment && $userRole === 'student') {
            $student = (new Student())->getByUserId((int)$_SESSION['user_id']);
            $canView = $student && ($payment['target_role'] ?? 'student') === 'student'
                && (int)$student['id'] === (int)$payment['student_id'] && $payment['approval_status'] === 'approved';
        }

        $documentName = basename((string)($payment['receipt_image'] ?? ''));
        $documentPath = PAYMENT_DOCUMENTS_PATH . $documentName;
        if (!$payment || !$canView || !preg_match('/\A[a-f0-9]{32}\.(pdf|jpg|png|webp)\z/', $documentName)
            || !is_file($documentPath)) {
            http_response_code(404);
            exit;
        }
        $mime = (new finfo(FILEINFO_MIME_TYPE))->file($documentPath);
        $mimeTypes = ['application/pdf', 'image/jpeg', 'image/png', 'image/webp'];
        if (!in_array($mime, $mimeTypes, true)) {
            http_response_code(404);
            exit;
        }
        header('Content-Type: ' . $mime);
        header('Content-Length: ' . filesize($documentPath));
        header('Content-Disposition: attachment; filename="payment-' . (int)$payment['id'] . '.' . pathinfo($documentName, PATHINFO_EXTENSION) . '"');
        header('X-Content-Type-Options: nosniff');
        header("Content-Security-Policy: sandbox; default-src 'none'");
        readfile($documentPath);
        exit;

    case 'payment-proof':
        if (!$isLoggedIn) {
            http_response_code(403);
            exit;
        }
        $paymentId = filter_var($_GET['id'] ?? null, FILTER_VALIDATE_INT);
        $payment = $paymentId ? (new Payment())->getById($paymentId) : null;
        $canView = false;
        if ($payment && $userRole === 'admin') {
            $canView = true;
        } elseif ($payment && $userRole === 'owner') {
            $owner = (new Owner())->getByUserId((int)$_SESSION['user_id']);
            $house = $owner ? (new BoardingHouse())->getByOwnerId((int)$owner['id']) : null;
            $canView = $house && (int)$house['id'] === (int)$payment['boarding_house_id']
                && ($payment['target_role'] ?? '') === 'student';
        } elseif ($payment && $userRole === 'student') {
            $student = (new Student())->getByUserId((int)$_SESSION['user_id']);
            $canView = $student && ($payment['target_role'] ?? '') === 'student'
                && (int)$student['id'] === (int)$payment['student_id']
                && $payment['approval_status'] === 'approved';
        }

        $proofName = basename((string)($payment['proof_image'] ?? ''));
        $proofPath = PAYMENT_DOCUMENTS_PATH . $proofName;
        if (!$payment || !$canView || !preg_match('/\A[a-f0-9]{32}\.(pdf|jpg|png|webp)\z/', $proofName)
            || !is_file($proofPath)) {
            http_response_code(404);
            exit;
        }
        $mime = (new finfo(FILEINFO_MIME_TYPE))->file($proofPath);
        if (!in_array($mime, ['application/pdf', 'image/jpeg', 'image/png', 'image/webp'], true)) {
            http_response_code(404);
            exit;
        }
        header('Content-Type: ' . $mime);
        header('Content-Length: ' . filesize($proofPath));
        header('Content-Disposition: attachment; filename="payment-proof-' . (int)$payment['id'] . '.' . pathinfo($proofName, PATHINFO_EXTENSION) . '"');
        header('X-Content-Type-Options: nosniff');
        header("Content-Security-Policy: sandbox; default-src 'none'");
        readfile($proofPath);
        exit;

    case 'admin-bill-proof':
        if (!$isLoggedIn || !in_array($userRole, ['admin', 'student', 'owner'], true)) {
            http_response_code(403);
            exit;
        }
        $billId = filter_var($_GET['id'] ?? null, FILTER_VALIDATE_INT);
        $billModel = new AdminBill();
        $bill = $billId
            ? ($userRole === 'admin'
                ? $billModel->getById($billId)
                : $billModel->getForUser($billId, (int)$_SESSION['user_id']))
            : null;
        $documentName = basename((string)($bill['proof_image'] ?? ''));
        $documentPath = PAYMENT_DOCUMENTS_PATH . $documentName;
        if (!$bill || !preg_match('/\A[a-f0-9]{32}\.(pdf|jpg|png|webp)\z/', $documentName)
            || !is_file($documentPath)) {
            http_response_code(404);
            exit;
        }
        $mime = (new finfo(FILEINFO_MIME_TYPE))->file($documentPath);
        if (!in_array($mime, ['application/pdf', 'image/jpeg', 'image/png', 'image/webp'], true)) {
            http_response_code(404);
            exit;
        }
        header('Content-Type: ' . $mime);
        header('Content-Length: ' . filesize($documentPath));
        header('Content-Disposition: attachment; filename="admin-bill-proof-' . (int)$bill['id'] . '.' . pathinfo($documentName, PATHINFO_EXTENSION) . '"');
        header('X-Content-Type-Options: nosniff');
        header("Content-Security-Policy: sandbox; default-src 'none'");
        readfile($documentPath);
        exit;
        
    // API Routes for real-time data
    case 'api/change-version':
        header('Content-Type: application/json; charset=utf-8');
        header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
        header('Pragma: no-cache');
        if (!$isLoggedIn) {
            http_response_code(401);
            echo json_encode(['error' => 'Unauthorized']);
            exit;
        }
        try {
            $changeVersion = $db->single('SELECT version FROM app_change_version WHERE id = 1');
            if (!$changeVersion) {
                throw new RuntimeException('Live change marker is not initialized.');
            }
            echo json_encode(['version' => (string)$changeVersion['version']]);
        } catch (Throwable $e) {
            error_log('BHMSS live change version unavailable: ' . $e->getMessage());
            http_response_code(503);
            echo json_encode(['error' => 'Live update service is unavailable']);
        }
        exit;

    case 'api/admin-stats':
        if (!$isLoggedIn || $userRole !== 'admin') {
            header('Content-Type: application/json');
            echo json_encode(['error' => 'Unauthorized']);
            exit;
        }
        header('Content-Type: application/json');
        echo json_encode(getAdminStatsAPI());
        exit;
        
    case 'api/owner-stats':
        if (!$isLoggedIn || $userRole !== 'owner') {
            header('Content-Type: application/json');
            echo json_encode(['error' => 'Unauthorized']);
            exit;
        }
        $ownerId = $_SESSION['owner_id'] ?? 0;
        $bhModel = new BoardingHouse();
        $boardingHouse = $bhModel->getByOwnerId($ownerId);
        $bhId = $boardingHouse['id'] ?? 0;
        header('Content-Type: application/json');
        echo json_encode(getOwnerStatsAPI($bhId));
        exit;
        
    case 'api/student-stats':
        if (!$isLoggedIn || $userRole !== 'student') {
            header('Content-Type: application/json');
            echo json_encode(['error' => 'Unauthorized']);
            exit;
        }
        $studentId = $_SESSION['student_id'] ?? 0;
        header('Content-Type: application/json');
        echo json_encode(getStudentStatsAPI($studentId));
        exit;
        
    case 'api/notifications':
        if (!$isLoggedIn) {
            header('Content-Type: application/json');
            echo json_encode(['error' => 'Unauthorized']);
            exit;
        }
        header('Content-Type: application/json');
        echo json_encode([
            'count' => getUnreadNotificationCountAPI($_SESSION['user_id']),
            'notifications' => getNotificationsAPI($_SESSION['user_id'], 5)
        ]);
        exit;
        
    case 'api/refresh':
        // This endpoint mutates shared state and must never be triggerable by a cross-site GET.
        $refreshToken = $_POST['csrf_token'] ?? ($_SERVER['HTTP_X_CSRF_TOKEN'] ?? '');
        if (!$isLoggedIn || $userRole !== 'admin' || $_SERVER['REQUEST_METHOD'] !== 'POST' || !validateCSRFToken($refreshToken)) {
            http_response_code(403);
            header('Content-Type: application/json');
            echo json_encode(['error' => 'Unauthorized']);
            exit;
        }
        // Run auto-updates
        $updater = new AutoUpdater();
        $updater->runAllUpdates();
        
        header('Content-Type: application/json');
        echo json_encode([
            'success' => true,
            'timestamp' => time()
        ]);
        exit;
        
    // Admin routes
    case 'admin/dashboard':
        if (!$isLoggedIn || $userRole !== 'admin') {
            redirect(BASE_URL . '/index.php?page=auth/login');
        }
        
        $title = 'Dashboard';
        // Use fresh stats from API
        $stats = getAdminStatsAPI();
        
        $recent_activities = $db->resultSet("SELECT al.*, u.email as user_email 
            FROM activity_logs al 
            LEFT JOIN users u ON al.user_id = u.id 
            ORDER BY al.created_at DESC LIMIT 10");
        
        include VIEW_PATH . 'layout/header.php';
        include VIEW_PATH . 'admin/dashboard.php';
        include VIEW_PATH . 'layout/footer.php';
        break;

    case 'admin/report':
        if (!$isLoggedIn || $userRole !== 'admin') {
            redirect(BASE_URL . '/index.php?page=auth/login');
        }

        $reportType = (string)($_GET['type'] ?? '');
        $headers = [];
        $rows = [];
        switch ($reportType) {
            case 'students':
                $headers = ['Student ID', 'First Name', 'Last Name', 'Email', 'Phone', 'Course', 'Year Level', 'Residency Verified'];
                $rows = array_map(static function ($student) {
                    return [$student['student_id'], $student['first_name'], $student['last_name'], $student['email'], $student['phone'], $student['course'], $student['year_level'], $student['residency_verified'] ? 'Yes' : 'No'];
                }, (new Student())->getAll());
                break;
            case 'boarding_houses':
                $headers = ['Name', 'Owner', 'Address', 'Accreditation Status', 'Rating', 'Distance (km)'];
                $rows = array_map(static function ($house) {
                    return [$house['name'], trim(($house['owner_first_name'] ?? '') . ' ' . ($house['owner_last_name'] ?? '')), $house['address'], $house['accreditation_status'], $house['rating'], $house['distance_from_campus']];
                }, (new BoardingHouse())->getAll());
                break;
            case 'reservations':
                $headers = ['Student ID', 'Student Name', 'Boarding House', 'Room', 'Move-in Date', 'Duration (months)', 'Status'];
                $rows = array_map(static function ($reservation) {
                    return [$reservation['student_id'], trim($reservation['student_first_name'] . ' ' . $reservation['student_last_name']), $reservation['boarding_house_name'], $reservation['room_number'], $reservation['move_in_date'], $reservation['duration_months'], $reservation['status']];
                }, (new Reservation())->getAll());
                break;
            case 'payments':
                $headers = ['Student ID', 'Student Name', 'Boarding House', 'Base Amount', 'Penalty', 'Total Due', 'Amount Paid', 'Status', 'Due Date', 'Paid Date', 'Method', 'Reference'];
                $rows = array_map(static function ($payment) {
                    return [$payment['student_id'], trim($payment['student_first_name'] . ' ' . $payment['student_last_name']), $payment['boarding_house_name'], $payment['amount'], $payment['penalty_amount'] ?? 0, (float)$payment['amount'] + (float)($payment['penalty_amount'] ?? 0), $payment['amount_paid'], $payment['status'], $payment['due_date'], $payment['paid_date'], $payment['payment_method'], $payment['reference_number']];
                }, (new Payment())->getAll());
                break;
            case 'occupancy':
                $headers = ['Boarding House', 'Rooms', 'Capacity', 'Current Occupancy', 'Occupancy Rate (%)'];
                $houses = (new BoardingHouse())->getAll(['status' => 'approved']);
                $rows = array_map(static function ($house) {
                    $capacity = (int)($house['total_capacity'] ?? 0);
                    $occupancy = (int)($house['total_occupancy'] ?? 0);
                    return [$house['name'], $house['room_count'], $capacity, $occupancy, $capacity > 0 ? round($occupancy / $capacity * 100, 1) : 0];
                }, $houses);
                break;
            default:
                showMessage('Unknown report type.', 'danger');
                redirect(BASE_URL . '/index.php?page=admin/reports');
        }

        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename="bhmss_' . $reportType . '_report.csv"');
        $output = fopen('php://output', 'w');
        fwrite($output, "\xEF\xBB\xBF");
        fputcsv($output, $headers);
        foreach ($rows as $row) {
            $safeRow = array_map(static function ($cell) {
                $value = (string)($cell ?? '');
                return preg_match('/^[\s]*[=+@\-]/', $value) ? "'" . $value : $value;
            }, $row);
            fputcsv($output, $safeRow);
        }
        fclose($output);
        exit;
        
    case 'admin/boarding-houses':
        if (!$isLoggedIn || $userRole !== 'admin') {
            redirect(BASE_URL . '/index.php?page=auth/login');
        }
        
        $title = 'Boarding Houses';
        $bhModel = new BoardingHouse();
        $status = $_GET['status'] ?? '';
        $filters = [];
        if ($status) $filters['status'] = $status;
        
        $boarding_houses = $bhModel->getAll($filters);
        
        include VIEW_PATH . 'layout/header.php';
        include VIEW_PATH . 'admin/boarding_houses.php';
        include VIEW_PATH . 'layout/footer.php';
        break;
        
    case 'admin/students':
        if (!$isLoggedIn || $userRole !== 'admin') {
            redirect(BASE_URL . '/index.php?page=auth/login');
        }
        
        $title = 'Students';
        $studentModel = new Student();
        $search = $_GET['search'] ?? '';
        $students = $studentModel->getAll($search);
        
        include VIEW_PATH . 'layout/header.php';
        include VIEW_PATH . 'admin/students.php';
        include VIEW_PATH . 'layout/footer.php';
        break;
        
    case 'admin/reservations':
        if (!$isLoggedIn || $userRole !== 'admin') {
            redirect(BASE_URL . '/index.php?page=auth/login');
        }
        
        $title = 'Reservations';
        $resModel = new Reservation();
        $reservations = $resModel->getAll();
        
        include VIEW_PATH . 'layout/header.php';
        include VIEW_PATH . 'admin/reservations.php';
        include VIEW_PATH . 'layout/footer.php';
        break;
        
    case 'admin/payments':
        if (!$isLoggedIn || $userRole !== 'admin') {
            redirect(BASE_URL . '/index.php?page=auth/login');
        }
        
        $title = 'Payments';
        $paymentModel = new Payment();
        $payments = $paymentModel->getAll(['target_role' => 'student']);
        $adminBillModel = new AdminBill();
        $billable_users = $adminBillModel->getBillableUsers();
        $admin_bills = $adminBillModel->getAll();
        $bill_batch_token = bin2hex(random_bytes(16));
        
        include VIEW_PATH . 'layout/header.php';
        include VIEW_PATH . 'admin/payments.php';
        include VIEW_PATH . 'layout/footer.php';
        break;
        
    // Owner routes
    case 'owner/dashboard':
        if (!$isLoggedIn || $userRole !== 'owner') {
            redirect(BASE_URL . '/index.php?page=auth/login');
        }
        
        $title = 'Dashboard';
        
        $ownerModel = new Owner();
        $owner = $ownerModel->getByUserId($_SESSION['user_id']);
        
        // Handle case where owner record doesn't exist yet
        if (!$owner) {
            $owner = ['id' => 0, 'first_name' => 'Owner'];
            $_SESSION['owner_id'] = 0;
        } else {
            $_SESSION['owner_id'] = $owner['id'];
        }
        
        $bhModel = new BoardingHouse();
        $boarding_house = $bhModel->getByOwnerId($owner['id'] ?? 0);
        
        $bhId = $boarding_house['id'] ?? 0;
        
        // Use fresh stats from API
        $stats = getOwnerStatsAPI($bhId);
        
        include VIEW_PATH . 'layout/header.php';
        include VIEW_PATH . 'owner/dashboard.php';
        include VIEW_PATH . 'layout/footer.php';
        break;
        
    case 'owner/boarding-house':
        if (!$isLoggedIn || $userRole !== 'owner') {
            redirect(BASE_URL . '/index.php?page=auth/login');
        }
        
        $title = 'My Boarding House';
        $ownerId = $_SESSION['owner_id'] ?? 0;
        
        $bhModel = new BoardingHouse();
        $boarding_house = $bhModel->getByOwnerId($ownerId);
        
        // Get boarding house statistics
        $room_count = 0;
        $tenant_count = 0;
        $pending_payments = 0;
        
        if ($boarding_house) {
            $roomModel = new Room();
            $rooms = $roomModel->getByBoardingHouseId($boarding_house['id']);
            $room_count = count($rooms);
            
            // Count tenants from approved reservations
            $resModel = new Reservation();
            $reservations = $resModel->getByBoardingHouseId($boarding_house['id']);
            $tenant_count = count(array_filter($reservations, function($r) {
                return $r['status'] === 'approved';
            }));
            
            // Count pending payments
            $paymentModel = new Payment();
            $payments = $paymentModel->getByBoardingHouseId($boarding_house['id']);
            $pending_payments = count(array_filter($payments, function($p) {
                return in_array($p['status'], ['unpaid', 'partial', 'overdue']);
            }));
        }
        
        include VIEW_PATH . 'layout/header.php';
        include VIEW_PATH . 'owner/boarding_house.php';
        include VIEW_PATH . 'layout/footer.php';
        break;
        
    case 'owner/rooms':
        if (!$isLoggedIn || $userRole !== 'owner') {
            redirect(BASE_URL . '/index.php?page=auth/login');
        }
        
        $title = 'Rooms';
        $ownerId = $_SESSION['owner_id'] ?? 0;
        
        $bhModel = new BoardingHouse();
        $boarding_house = $bhModel->getByOwnerId($ownerId);
        
        $roomModel = new Room();
        $rooms = $roomModel->getByBoardingHouseId($boarding_house['id'] ?? 0);
        
        include VIEW_PATH . 'layout/header.php';
        include VIEW_PATH . 'owner/rooms.php';
        include VIEW_PATH . 'layout/footer.php';
        break;
        
    case 'owner/reservations':
        if (!$isLoggedIn || $userRole !== 'owner') {
            redirect(BASE_URL . '/index.php?page=auth/login');
        }
        
        $title = 'Reservations';
        $ownerId = $_SESSION['owner_id'] ?? 0;
        
        $bhModel = new BoardingHouse();
        $boarding_house = $bhModel->getByOwnerId($ownerId);
        
        $resModel = new Reservation();
        $reservations = $resModel->getByBoardingHouseId($boarding_house['id'] ?? 0);
        
        include VIEW_PATH . 'layout/header.php';
        include VIEW_PATH . 'owner/reservations.php';
        include VIEW_PATH . 'layout/footer.php';
        break;
        
    // Student routes
    case 'student/dashboard':
        if (!$isLoggedIn || $userRole !== 'student') {
            redirect(BASE_URL . '/index.php?page=auth/login');
        }
        
        $title = 'Dashboard';
        $studentModel = new Student();
        $student = $studentModel->getByUserId($_SESSION['user_id']);
        $_SESSION['student_id'] = $student['id'] ?? 0;
        
        $stats = [
            'total_reservations' => (new Reservation())->count(['student_id' => $student['id'] ?? 0]),
            'active_reservations' => (new Reservation())->count(['student_id' => $student['id'] ?? 0, 'status' => 'approved']),
            'pending_reservations' => (new Reservation())->count(['student_id' => $student['id'] ?? 0, 'status' => 'pending']),
            'balance' => (new Payment())->getStudentBalance($student['id'] ?? 0)
        ];
        
        $resModel = new Reservation();
        $reservations = $resModel->getByStudentId($student['id'] ?? 0);
        
        include VIEW_PATH . 'layout/header.php';
        include VIEW_PATH . 'student/dashboard.php';
        include VIEW_PATH . 'layout/footer.php';
        break;
        
    case 'student/search':
        if (!$isLoggedIn || $userRole !== 'student') {
            redirect(BASE_URL . '/index.php?page=auth/login');
        }
        
        $title = 'Search Boarding Houses';
        $search = $_GET['search'] ?? '';
        $filters = [
            'max_price' => $_GET['max_price'] ?? '',
            'within_radius' => isset($_GET['within_radius']) ? 1 : 0
        ];
        
        $bhModel = new BoardingHouse();
        $boarding_houses = $bhModel->search($search, $filters);
        
        include VIEW_PATH . 'layout/header.php';
        include VIEW_PATH . 'student/search.php';
        include VIEW_PATH . 'layout/footer.php';
        break;

    case 'student/boarding-house':
        if (!$isLoggedIn || $userRole !== 'student') {
            redirect(BASE_URL . '/index.php?page=auth/login');
        }

        $bhModel = new BoardingHouse();
        $boarding_house = $bhModel->getById(max(0, (int)($_GET['id'] ?? 0)));
        if (!$boarding_house || $boarding_house['accreditation_status'] !== 'approved' || !(int)$boarding_house['is_active']) {
            http_response_code(404);
            showMessage('Boarding house not found.', 'warning');
            redirect(BASE_URL . '/index.php?page=student/search');
        }
        $rooms = (new Room())->getAvailable($boarding_house['id']);
        $title = 'Boarding House Details';
        include VIEW_PATH . 'layout/header.php';
        include VIEW_PATH . 'student/boarding_house.php';
        include VIEW_PATH . 'layout/footer.php';
        break;
        
    case 'student/reservations':
        if (!$isLoggedIn || $userRole !== 'student') {
            redirect(BASE_URL . '/index.php?page=auth/login');
        }
        
        $title = 'My Reservations';
        $studentId = $_SESSION['student_id'] ?? 0;
        
        $resModel = new Reservation();
        $reservations = $resModel->getByStudentId($studentId);
        
        include VIEW_PATH . 'layout/header.php';
        include VIEW_PATH . 'student/reservations.php';
        include VIEW_PATH . 'layout/footer.php';
        break;
        
    case 'student/payments':
        if (!$isLoggedIn || $userRole !== 'student') {
            redirect(BASE_URL . '/index.php?page=auth/login');
        }
        
        $title = 'My Payments';
        $studentId = $_SESSION['student_id'] ?? 0;
        
        $paymentModel = new Payment();
        $payments = $paymentModel->getByStudentId($studentId);
        $admin_bills = (new AdminBill())->getByUserId((int)$_SESSION['user_id']);
        $payment_qr_images = [];
        foreach (array_unique(array_map('intval', array_column($payments, 'boarding_house_id'))) as $houseId) {
            $house = (new BoardingHouse())->getById($houseId);
            if (!$house) {
                continue;
            }
            $payment_qr_images[$houseId]['boarding_house_name'] = $house['name'];
            $legacyQrImages = getLegacyOwnerPaymentQrImages((int)$house['owner_id']);
            foreach (['gcash_qr_image', 'bank_qr_image'] as $qrField) {
                $qrPath = $house[$qrField] ?? ($legacyQrImages[$qrField] ?? '');
                if ($qrPath !== '' && resolveStoredImagePath($qrPath) !== null) {
                    $payment_qr_images[$houseId][$qrField] = $qrPath;
                }
            }
        }
        
        include VIEW_PATH . 'layout/header.php';
        include VIEW_PATH . 'student/payments.php';
        include VIEW_PATH . 'layout/footer.php';
        break;
        
    case 'student/feedback':
        if (!$isLoggedIn || $userRole !== 'student') {
            redirect(BASE_URL . '/index.php?page=auth/login');
        }
        
        $title = 'Feedback';
        $my_feedbacks = (new Feedback())->getByStudentId((int)($_SESSION['student_id'] ?? 0));
        
        include VIEW_PATH . 'layout/header.php';
        include VIEW_PATH . 'student/feedback.php';
        include VIEW_PATH . 'layout/footer.php';
        break;
        
    case 'student/profile':
        if (!$isLoggedIn || $userRole !== 'student') {
            redirect(BASE_URL . '/index.php?page=auth/login');
        }
        
        $title = 'My Profile';
        $studentModel = new Student();
        $student = $studentModel->getByUserId($_SESSION['user_id']);
        
        include VIEW_PATH . 'layout/header.php';
        include VIEW_PATH . 'student/profile.php';
        include VIEW_PATH . 'layout/footer.php';
        break;
        
    // Owner additional routes
    case 'owner/payments':
        if (!$isLoggedIn || $userRole !== 'owner') {
            redirect(BASE_URL . '/index.php?page=auth/login');
        }
        
        $title = 'Payments';
        $ownerId = $_SESSION['owner_id'] ?? 0;
        
        $bhModel = new BoardingHouse();
        $boarding_house = $bhModel->getByOwnerId($ownerId);
        
        $paymentModel = new Payment();
        $payments = $paymentModel->getByBoardingHouseId($boarding_house['id'] ?? 0);
        $eligible_reservations = (new Reservation())->getActive($boarding_house['id'] ?? 0);
        $admin_bills = (new AdminBill())->getByUserId((int)$_SESSION['user_id']);
        $payment_qr_images = [];
        if ($boarding_house) {
            $legacyQrImages = getLegacyOwnerPaymentQrImages((int)$ownerId);
            foreach (['gcash_qr_image', 'bank_qr_image'] as $qrField) {
                $qrPath = $boarding_house[$qrField] ?? ($legacyQrImages[$qrField] ?? '');
                if ($qrPath !== '' && resolveStoredImagePath($qrPath) !== null) {
                    $payment_qr_images[$qrField] = $qrPath;
                }
            }
        }
        
        include VIEW_PATH . 'layout/header.php';
        include VIEW_PATH . 'owner/payments.php';
        include VIEW_PATH . 'layout/footer.php';
        break;

    case 'owner/reports':
        if (!$isLoggedIn || $userRole !== 'owner') {
            redirect(BASE_URL . '/index.php?page=auth/login');
        }

        $title = 'Financial Reports';
        $reportOwner = (new Owner())->getByUserId((int)$_SESSION['user_id']);
        $reportHouse = $reportOwner
            ? (new BoardingHouse())->getByOwnerId((int)$reportOwner['id'])
            : null;
        $reportRooms = [];
        $reportReservations = [];
        $reportAllPayments = [];

        if ($reportHouse) {
            $reportHouseId = (int)$reportHouse['id'];
            $reportRooms = (new Room())->getByBoardingHouseId($reportHouseId);
            $reportReservations = (new Reservation())->getByBoardingHouseId($reportHouseId);
            $reportAllPayments = (new Payment())->getByBoardingHouseId($reportHouseId);
        }

        $isValidReportDate = static function ($value) {
            return is_string($value)
                && preg_match('/\A\d{4}-\d{2}-\d{2}\z/', $value)
                && checkdate((int)substr($value, 5, 2), (int)substr($value, 8, 2), (int)substr($value, 0, 4));
        };
        $reportStartDate = $isValidReportDate($_GET['from'] ?? '') ? $_GET['from'] : '';
        $reportEndDate = $isValidReportDate($_GET['to'] ?? '') ? $_GET['to'] : '';
        if ($reportStartDate !== '' && $reportEndDate !== '' && $reportStartDate > $reportEndDate) {
            showMessage('The start due date must be on or before the end due date.', 'warning');
            redirect(BASE_URL . '/owner/reports');
        }
        $reportStudentId = filter_var($_GET['student_id'] ?? null, FILTER_VALIDATE_INT);
        $reportStudentId = $reportStudentId !== false && $reportStudentId > 0 ? (int)$reportStudentId : 0;
        $allowedReportStatuses = ['unpaid', 'partial', 'overdue', 'paid'];
        $reportStatus = is_string($_GET['status'] ?? null)
            && in_array($_GET['status'], $allowedReportStatuses, true)
                ? $_GET['status']
                : '';

        $reportStudentsById = [];
        foreach ($reportAllPayments as $payment) {
            $studentId = (int)($payment['student_id'] ?? 0);
            if ($studentId > 0) {
                $reportStudentsById[$studentId] = [
                    'id' => $studentId,
                    'student_id_number' => $payment['student_id_number'] ?? '',
                    'name' => $payment['student_name'] ?? 'Unknown student'
                ];
            }
        }
        $reportStudents = array_values($reportStudentsById);
        usort($reportStudents, static function ($left, $right) {
            return strcasecmp($left['name'], $right['name']);
        });

        $reportPayments = array_values(array_filter($reportAllPayments, static function ($payment) use (
            $reportStartDate,
            $reportEndDate,
            $reportStudentId,
            $reportStatus
        ) {
            if (($payment['approval_status'] ?? '') !== 'approved'
                || ($payment['status'] ?? '') === 'cancelled') {
                return false;
            }
            if ($reportStudentId > 0 && (int)($payment['student_id'] ?? 0) !== $reportStudentId) {
                return false;
            }
            if ($reportStatus !== '' && ($payment['status'] ?? '') !== $reportStatus) {
                return false;
            }
            $dueDate = substr((string)($payment['due_date'] ?? ''), 0, 10);
            if ($reportStartDate !== '' && ($dueDate === '' || $dueDate < $reportStartDate)) {
                return false;
            }
            if ($reportEndDate !== '' && ($dueDate === '' || $dueDate > $reportEndDate)) {
                return false;
            }
            return true;
        }));

        $reportPendingCharges = count(array_filter($reportAllPayments, static function ($payment) {
            return ($payment['approval_status'] ?? '') === 'pending';
        }));
        $reportPendingProofs = count(array_filter($reportAllPayments, static function ($payment) {
            return ($payment['approval_status'] ?? '') === 'approved'
                && ($payment['proof_status'] ?? '') === 'submitted';
        }));

        if (($_GET['format'] ?? '') === 'csv') {
            if (!$reportHouse) {
                showMessage('Set up your boarding house before generating a financial statement.', 'warning');
                redirect(BASE_URL . '/owner/boarding-house');
            }

            $headers = [
                'Boarding House', 'Student ID', 'Student Name', 'Charge ID', 'Description',
                'Type', 'Month Covered', 'Due Date', 'Base Amount', 'Penalty', 'Total Due',
                'Amount Collected', 'Outstanding Balance', 'Status', 'Paid Date',
                'Payment Method', 'Reference'
            ];
            $rows = [];
            foreach ($reportPayments as $payment) {
                $amount = (float)($payment['amount'] ?? 0);
                $penalty = (float)($payment['penalty_amount'] ?? 0);
                $amountPaid = (float)($payment['amount_paid'] ?? 0);
                $rows[] = [
                    $reportHouse['name'],
                    $payment['student_id_number'] ?? '',
                    $payment['student_name'] ?? '',
                    $payment['id'],
                    $payment['notes'] ?? '',
                    $payment['payment_type'] ?? '',
                    $payment['month_covered'] ?? '',
                    $payment['due_date'] ?? '',
                    number_format($amount, 2, '.', ''),
                    number_format($penalty, 2, '.', ''),
                    number_format($amount + $penalty, 2, '.', ''),
                    number_format($amountPaid, 2, '.', ''),
                    number_format(max(0, $amount + $penalty - $amountPaid), 2, '.', ''),
                    $payment['status'] ?? '',
                    $payment['paid_date'] ?? '',
                    $payment['payment_method'] ?? '',
                    $payment['reference_number'] ?? ''
                ];
            }

            header('Content-Type: text/csv; charset=utf-8');
            header('Content-Disposition: attachment; filename="bhmss_owner_financial_statement_' . date('Ymd') . '.csv"');
            $output = fopen('php://output', 'w');
            fwrite($output, "\xEF\xBB\xBF");
            fputcsv($output, $headers);
            foreach ($rows as $row) {
                $safeRow = array_map(static function ($cell) {
                    $value = (string)($cell ?? '');
                    return preg_match('/^[\s]*[=+@\-]/', $value) ? "'" . $value : $value;
                }, $row);
                fputcsv($output, $safeRow);
            }
            fclose($output);
            exit;
        }

        $reportGeneratedAt = date('Y-m-d H:i:s');
        include VIEW_PATH . 'layout/header.php';
        include VIEW_PATH . 'owner/reports.php';
        include VIEW_PATH . 'layout/footer.php';
        break;
        
    case 'owner/feedback':
        if (!$isLoggedIn || $userRole !== 'owner') {
            redirect(BASE_URL . '/index.php?page=auth/login');
        }
        
        $title = 'Feedback';
        
        include VIEW_PATH . 'layout/header.php';
        include VIEW_PATH . 'owner/feedback.php';
        include VIEW_PATH . 'layout/footer.php';
        break;
        
    case 'owner/profile':
        if (!$isLoggedIn || $userRole !== 'owner') {
            redirect(BASE_URL . '/index.php?page=auth/login');
        }
        
        $title = 'My Profile';
        $ownerModel = new Owner();
        $owner = $ownerModel->getByUserId($_SESSION['user_id']);
        
        include VIEW_PATH . 'layout/header.php';
        include VIEW_PATH . 'owner/profile.php';
        include VIEW_PATH . 'layout/footer.php';
        break;
        
    // Admin additional routes
    case 'admin/feedback':
        if (!$isLoggedIn || $userRole !== 'admin') {
            redirect(BASE_URL . '/index.php?page=auth/login');
        }
        
        $title = 'Feedback';
        $feedbackModel = new Feedback();
        $feedbacks = $feedbackModel->getAll();
        
        include VIEW_PATH . 'layout/header.php';
        include VIEW_PATH . 'admin/feedback.php';
        include VIEW_PATH . 'layout/footer.php';
        break;
        
    case 'admin/emergency':
        if (!$isLoggedIn || $userRole !== 'admin') {
            redirect(BASE_URL . '/index.php?page=auth/login');
        }
        
        $title = 'Emergency';
        
        include VIEW_PATH . 'layout/header.php';
        include VIEW_PATH . 'admin/emergency.php';
        include VIEW_PATH . 'layout/footer.php';
        break;
        
    case 'admin/reports':
        if (!$isLoggedIn || $userRole !== 'admin') {
            redirect(BASE_URL . '/index.php?page=auth/login');
        }
        
        $title = 'Reports';
        $adminReportStudents = (new Student())->getAll();
        $adminReportHouses = (new BoardingHouse())->getAll();
        $adminReportReservations = (new Reservation())->getAll();
        $adminReportPayments = (new Payment())->getAll();
        $adminReportOwners = (new Owner())->getAll();
        $adminReportAdminBills = (new AdminBill())->getAll();
        
        include VIEW_PATH . 'layout/header.php';
        include VIEW_PATH . 'admin/reports.php';
        include VIEW_PATH . 'layout/footer.php';
        break;
        
    case 'admin/users':
        if (!$isLoggedIn || $userRole !== 'admin') {
            redirect(BASE_URL . '/index.php?page=auth/login');
        }
        
        $title = 'Users';
        
        include VIEW_PATH . 'layout/header.php';
        include VIEW_PATH . 'admin/users.php';
        include VIEW_PATH . 'layout/footer.php';
        break;
        
    case 'admin/logs':
        if (!$isLoggedIn || $userRole !== 'admin') {
            redirect(BASE_URL . '/index.php?page=auth/login');
        }
        
        $title = 'Activity Logs';
        $logs = $db->resultSet("SELECT * FROM activity_logs ORDER BY created_at DESC LIMIT 100");
        
        include VIEW_PATH . 'layout/header.php';
        include VIEW_PATH . 'admin/logs.php';
        include VIEW_PATH . 'layout/footer.php';
        break;
        
    case 'admin/settings':
        if (!$isLoggedIn || $userRole !== 'admin') {
            redirect(BASE_URL . '/index.php?page=auth/login');
        }
        
        $title = 'Settings';
        
        include VIEW_PATH . 'layout/header.php';
        include VIEW_PATH . 'admin/settings.php';
        include VIEW_PATH . 'layout/footer.php';
        break;
        
    case 'admin/profile':
        if (!$isLoggedIn || $userRole !== 'admin') {
            redirect(BASE_URL . '/index.php?page=auth/login');
        }
        
        $title = 'My Profile';
        
        include VIEW_PATH . 'layout/header.php';
        include VIEW_PATH . 'admin/profile.php';
        include VIEW_PATH . 'layout/footer.php';
        break;
        
    // Default - 404
    default:
        http_response_code(404);
        echo '<div class="container py-5"><div class="alert alert-danger"><h4>404 - Page Not Found</h4><p>The page you are looking for does not exist.</p></div></div>';
        break;
}
