<?php
/**
 * Helper Functions
 * Boarding House Management System
 */

require_once CONFIG_PATH . 'config.php';
require_once CONFIG_PATH . 'database.php';

// Start session with secure settings
if (session_status() === PHP_SESSION_NONE) {
    // Set secure session parameters before starting
    ini_set('session.cookie_httponly', 1);
    ini_set('session.cookie_secure', isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? 1 : 0);
    ini_set('session.cookie_samesite', COOKIE_SAMESITE);
    ini_set('session.use_strict_mode', 1);
    
    session_start();
}

/**
 * Regenerate session ID to prevent session fixation
 */
function regenerateSession() {
    if (session_status() === PHP_SESSION_ACTIVE) {
        session_regenerate_id(true);
    }
}

/**
 * Secure session start with additional checks
 */
function secureSessionStart() {
    if (session_status() === PHP_SESSION_NONE) {
        ini_set('session.cookie_httponly', 1);
        ini_set('session.cookie_secure', isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? 1 : 0);
        ini_set('session.cookie_samesite', COOKIE_SAMESITE);
        ini_set('session.use_strict_mode', 1);
        session_start();
        
        // Set session expiration
        if (!isset($_SESSION['session_created'])) {
            $_SESSION['session_created'] = time();
        } else {
            if (time() - $_SESSION['session_created'] > (int)getSystemSetting('session_lifetime', SESSION_LIFETIME)) {
                session_destroy();
                session_start();
                $_SESSION['session_created'] = time();
            }
        }
        
        // Update last activity
        $_SESSION['last_activity'] = time();
    }
}

/**
 * Check if session has expired
 */
function isSessionExpired() {
    if (isset($_SESSION['last_activity'])) {
        return (time() - $_SESSION['last_activity']) > (int)getSystemSetting('session_lifetime', SESSION_LIFETIME);
    }
    return true;
}

/**
 * Generate CSRF Token
 */
function generateCSRFToken() {
    if (!isset($_SESSION[CSRF_TOKEN_NAME])) {
        $_SESSION[CSRF_TOKEN_NAME] = bin2hex(random_bytes(32));
        $_SESSION['csrf_token_time'] = time();
    }
    return $_SESSION[CSRF_TOKEN_NAME];
}

/**
 * Validate CSRF Token
 */
function validateCSRFToken($token) {
    // Check token exists and matches
    if (!is_string($token) || !isset($_SESSION[CSRF_TOKEN_NAME]) || $token === '') {
        return false;
    }
    
    // Check if token is too old (optional: expires after 1 hour)
    if (isset($_SESSION['csrf_token_time']) && (time() - $_SESSION['csrf_token_time']) > 3600) {
        // Regenerate token if too old
        $_SESSION[CSRF_TOKEN_NAME] = bin2hex(random_bytes(32));
        $_SESSION['csrf_token_time'] = time();
        return false;
    }
    
    return hash_equals($_SESSION[CSRF_TOKEN_NAME], $token);
}

/**
 * Sanitize Input
 */
function sanitize($data) {
    if (!is_scalar($data) || $data === null) {
        return '';
    }
    return htmlspecialchars(trim((string)$data), ENT_QUOTES, 'UTF-8');
}

/**
 * Get Current User
 */
function getCurrentUser() {
    if (isset($_SESSION['user_id'])) {
        $db = getDB();
        $user = $db->select('users', ['id' => $_SESSION['user_id']]);
        if (!empty($user)) {
            return $user[0];
        }
    }
    return null;
}

/**
 * Check if user is logged in
 */
function isLoggedIn() {
    return isset($_SESSION['user_id']) && isset($_SESSION['user_role']);
}

/**
 * Check user role
 */
function hasRole($role) {
    return isset($_SESSION['user_role']) && $_SESSION['user_role'] === $role;
}

/**
 * Redirect
 */
function redirect($url) {
    header("Location: {$url}");
    exit();
}

/**
 * Redirect back
 */
function redirectBack() {
    if (isset($_SERVER['HTTP_REFERER'])) {
        redirect($_SERVER['HTTP_REFERER']);
    } else {
        redirect(BASE_URL);
    }
}

/**
 * Show message
 */
function showMessage($message, $type = 'info') {
    $_SESSION['message'] = $message;
    $_SESSION['message_type'] = $type;
}

/**
 * Display message
 */
function displayMessage() {
    if (isset($_SESSION['message'])) {
        $type = $_SESSION['message_type'] ?? 'info';
        $allowedTypes = ['success', 'danger', 'warning', 'info'];
        if (!in_array($type, $allowedTypes, true)) {
            $type = 'info';
        }
        $message = $_SESSION['message'];
        unset($_SESSION['message'], $_SESSION['message_type']);

        $messageLabels = [
            'success' => ['Success', 'bi-check-circle-fill'],
            'danger' => ['Something went wrong', 'bi-x-circle-fill'],
            'warning' => ['Please note', 'bi-exclamation-triangle-fill'],
            'info' => ['Information', 'bi-info-circle-fill']
        ];
        [$label, $icon] = $messageLabels[$type];
        $liveMode = in_array($type, ['danger', 'warning'], true) ? 'assertive' : 'polite';

        return "<div class='app-flash-toast alert alert-{$type} alert-dismissible fade show d-flex align-items-start gap-3' role='alert' aria-live='{$liveMode}' aria-atomic='true' style='position:fixed;top:1rem;right:1rem;z-index:2100;width:min(440px,calc(100vw - 2rem));max-height:calc(100vh - 2rem);overflow-y:auto;'>
            <i class='bi {$icon} fs-4 flex-shrink-0' aria-hidden='true'></i>
            <div class='flex-grow-1 pe-3'><div class='fw-semibold mb-1'>{$label}</div><div class='app-flash-message'>" . escape($message) . "</div></div>
            <button type='button' class='btn-close flex-shrink-0' data-bs-dismiss='alert' aria-label='Dismiss message'></button>
        </div>";
    }
    return '';
}

/**
 * Format Date
 */
function formatDate($date, $format = DISPLAY_DATE_FORMAT) {
    if (empty($date)) return '';
    $timestamp = strtotime($date);
    return date($format, $timestamp);
}

/**
 * Format DateTime
 */
function formatDateTime($datetime, $format = DISPLAY_DATETIME_FORMAT) {
    if (empty($datetime)) return '';
    $timestamp = strtotime($datetime);
    return date($format, $timestamp);
}

/**
 * Calculate Distance (Haversine formula)
 */
function calculateDistance($lat1, $lng1, $lat2, $lng2) {
    $earthRadius = 6371;
    $lat1Rad = deg2rad($lat1);
    $lat2Rad = deg2rad($lat2);
    $deltaLat = deg2rad($lat2 - $lat1);
    $deltaLng = deg2rad($lng2 - $lng1);
    
    $a = sin($deltaLat / 2) * sin($deltaLat / 2) +
         cos($lat1Rad) * cos($lat2Rad) *
         sin($deltaLng / 2) * sin($deltaLng / 2);
    $c = 2 * atan2(sqrt($a), sqrt(1 - $a));
    
    return $earthRadius * $c;
}

/**
 * Format Currency
 */
function formatCurrency($amount) {
    return CURRENCY . ' ' . number_format($amount, 2);
}

/**
 * Get Status Badge
 */
function getStatusBadge($status) {
    $badges = [
        'pending' => '<span class="badge bg-warning">Pending</span>',
        'approved' => '<span class="badge bg-success">Approved</span>',
        'rejected' => '<span class="badge bg-danger">Rejected</span>',
        'cancelled' => '<span class="badge bg-secondary">Cancelled</span>',
        'terminated' => '<span class="badge bg-dark">Terminated</span>',
        'completed' => '<span class="badge bg-info">Completed</span>',
        'expired' => '<span class="badge bg-dark">Expired</span>',
        'active' => '<span class="badge bg-success">Active</span>',
        'inactive' => '<span class="badge bg-secondary">Inactive</span>',
        'paid' => '<span class="badge bg-success">Paid</span>',
        'partial' => '<span class="badge bg-warning">Partial</span>',
        'overdue' => '<span class="badge bg-danger">Overdue</span>',
        'unpaid' => '<span class="badge bg-secondary">Unpaid</span>',
    ];
    return $badges[$status] ?? '<span class="badge bg-secondary">' . ucfirst($status) . '</span>';
}

/**
 * Log Activity
 */
function logActivity($userId, $action, $description = '') {
    $db = getDB();
    $ipAddress = $_SERVER['REMOTE_ADDR'] ?? '';
    $userAgent = $_SERVER['HTTP_USER_AGENT'] ?? '';
    
    $db->insert('activity_logs', [
        'user_id' => $userId,
        'action' => $action,
        'description' => $description,
        'ip_address' => $ipAddress,
        'user_agent' => $userAgent
    ]);
}

/**
 * Time ago
 */
function timeAgo($datetime) {
    $timestamp = strtotime($datetime);
    $diff = time() - $timestamp;
    
    if ($diff < 60) {
        return 'Just now';
    } elseif ($diff < 3600) {
        return floor($diff / 60) . ' minutes ago';
    } elseif ($diff < 86400) {
        return floor($diff / 3600) . ' hours ago';
    } elseif ($diff < 604800) {
        return floor($diff / 86400) . ' days ago';
    } else {
        return formatDate($datetime);
    }
}

/**
 * JSON Response
 */
function jsonResponse($data, $status = 200) {
    http_response_code($status);
    header('Content-Type: application/json');
    echo json_encode($data);
    exit();
}

/**
 * Input Validation Functions
 */

/**
 * Validate email address
 */
function validateEmail($email) {
    if (!is_string($email) || trim($email) === '') {
        return false;
    }
    return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
}

/**
 * Validate the email address or account code accepted by the login form.
 */
function validateLoginIdentifier($identifier) {
    if (!is_string($identifier) || $identifier === '' || strlen($identifier) > 100) {
        return false;
    }

    return validateEmail($identifier)
        || preg_match('/\A(?:(?:SB|LL)\d{5,}|ADMIN\d{2,})\z/i', $identifier) === 1;
}

/**
 * Normalize login identifiers so account codes are case-insensitive.
 */
function normalizeLoginIdentifier($identifier) {
    if (!is_string($identifier)) {
        return '';
    }

    $identifier = trim($identifier);
    if (validateEmail($identifier)) {
        return strtolower($identifier);
    }

    return preg_match('/\A(?:(?:SB|LL)\d{5,}|ADMIN\d{2,})\z/i', $identifier) === 1
        ? strtoupper($identifier)
        : $identifier;
}

/**
 * Validate required field
 */
function validateRequired($value) {
    return is_scalar($value) && trim((string)$value) !== '';
}

/**
 * Validate minimum length
 */
function validateMinLength($value, $minLength) {
    return is_scalar($value) && strlen(trim((string)$value)) >= $minLength;
}

/**
 * Validate maximum length
 */
function validateMaxLength($value, $maxLength) {
    return is_scalar($value) && strlen(trim((string)$value)) <= $maxLength;
}

/**
 * Validate password strength
 */
function validatePassword($password) {
    $errors = [];
    if (!is_string($password)) {
        return ['Password must be a string.'];
    }
    $minimumLength = (int)getSystemSetting('password_min_length', PASSWORD_MIN_LENGTH);
    
    if (strlen($password) < $minimumLength) {
        $errors[] = "Password must be at least " . $minimumLength . " characters";
    }
    if (strlen($password) > 72) {
        $errors[] = "Password must not exceed 72 characters";
    }
    if (!preg_match('/[a-z]/', $password)) {
        $errors[] = "Password must contain a lowercase letter";
    }
    if (!preg_match('/[A-Z]/', $password)) {
        $errors[] = "Password must contain an uppercase letter";
    }
    if (!preg_match('/[0-9]/', $password)) {
        $errors[] = "Password must contain a number";
    }
    if (!preg_match('/[^a-zA-Z0-9]/', $password)) {
        $errors[] = "Password must contain a special character";
    }
    
    return empty($errors) ? true : $errors;
}

function validateGmailAddress($email) {
    return is_string($email)
        && filter_var($email, FILTER_VALIDATE_EMAIL) !== false
        && strtolower(substr(strrchr($email, '@') ?: '', 1)) === 'gmail.com';
}

function bhmssSmtpReadResponse($socket) {
    $lines = [];
    do {
        $line = fgets($socket, 515);
        if ($line === false) {
            return false;
        }
        $line = rtrim($line, "\r\n");
        $lines[] = $line;
        if (count($lines) > 100) {
            return false;
        }
    } while (strlen($line) >= 4 && $line[3] === '-');

    return [
        'code' => strlen($lines[0]) >= 3 ? (int)substr($lines[0], 0, 3) : 0,
        'lines' => $lines
    ];
}

function bhmssSmtpWrite($socket, $data) {
    $length = strlen($data);
    $written = 0;
    while ($written < $length) {
        $result = fwrite($socket, substr($data, $written));
        if ($result === false || $result === 0) {
            return false;
        }
        $written += $result;
    }
    return true;
}

function bhmssSmtpCommand($socket, $command, $expectedCodes, $operation) {
    if (!bhmssSmtpWrite($socket, $command . "\r\n")) {
        error_log('BHMSS SMTP delivery failed while sending ' . $operation . '.');
        return false;
    }
    $response = bhmssSmtpReadResponse($socket);
    if ($response === false || !in_array($response['code'], $expectedCodes, true)) {
        $code = $response === false ? 'no response' : (string)$response['code'];
        error_log('BHMSS SMTP server rejected ' . $operation . ' (response ' . $code . ').');
        return false;
    }
    return true;
}

function sendSystemEmail($to, $subject, $body) {
    if (!filter_var($to, FILTER_VALIDATE_EMAIL)) {
        error_log('BHMSS SMTP delivery skipped: recipient address is invalid.');
        return false;
    }

    $host = trim((string)(getenv('BHMSS_SMTP_HOST') ?: 'smtp.gmail.com'));
    $portValue = getenv('BHMSS_SMTP_PORT');
    $port = $portValue === false || $portValue === '' ? 587 : filter_var($portValue, FILTER_VALIDATE_INT);
    $encryption = strtolower(trim((string)(getenv('BHMSS_SMTP_ENCRYPTION') ?: 'tls')));
    $username = trim((string)(getenv('BHMSS_SMTP_USERNAME') ?: ''));
    $password = (string)(getenv('BHMSS_SMTP_PASSWORD') ?: '');
    $from = trim((string)(getenv('BHMSS_MAIL_FROM') ?: $username));
    $fromName = trim((string)(getenv('BHMSS_MAIL_FROM_NAME') ?: 'BHMSS'));

    if (!preg_match('/\A[a-z0-9.-]+\z/i', $host)
        || $port === false || $port < 1 || $port > 65535
        || !in_array($encryption, ['tls', 'ssl'], true)
        || $username === '' || $password === ''
        || !filter_var($from, FILTER_VALIDATE_EMAIL)) {
        error_log('BHMSS SMTP delivery unavailable: configure valid SMTP host, port, encryption, credentials, and sender.');
        return false;
    }

    $fromName = str_replace(["\r", "\n"], '', $fromName);
    $subject = str_replace(["\r", "\n"], '', (string)$subject);
    $hostname = preg_replace('/[^a-z0-9.-]/i', '-', (string)(gethostname() ?: 'localhost'));
    if ($hostname === '') {
        $hostname = 'localhost';
    }
    $transport = $encryption === 'ssl' ? 'ssl://' : 'tcp://';
    $sslContext = stream_context_create([
        'ssl' => [
            'peer_name' => $host,
            'verify_peer' => true,
            'verify_peer_name' => true,
            'allow_self_signed' => false
        ]
    ]);
    $socket = @stream_socket_client(
        $transport . $host . ':' . $port,
        $errorCode,
        $errorMessage,
        15,
        STREAM_CLIENT_CONNECT,
        $sslContext
    );
    if (!$socket) {
        error_log('BHMSS SMTP connection failed (' . (int)$errorCode . '): ' . $errorMessage);
        return false;
    }

    stream_set_timeout($socket, 15);
    try {
        $greeting = bhmssSmtpReadResponse($socket);
        if ($greeting === false || $greeting['code'] !== 220) {
            error_log('BHMSS SMTP server did not provide a valid greeting.');
            return false;
        }
        if (!bhmssSmtpCommand($socket, 'EHLO ' . $hostname, [250], 'EHLO')) {
            return false;
        }
        if ($encryption === 'tls') {
            if (!bhmssSmtpCommand($socket, 'STARTTLS', [220], 'STARTTLS')
                || !stream_socket_enable_crypto($socket, true, STREAM_CRYPTO_METHOD_TLS_CLIENT)) {
                error_log('BHMSS SMTP TLS negotiation failed.');
                return false;
            }
            if (!bhmssSmtpCommand($socket, 'EHLO ' . $hostname, [250], 'EHLO after TLS')) {
                return false;
            }
        }
        if (!bhmssSmtpCommand($socket, 'AUTH LOGIN', [334], 'SMTP authentication')
            || !bhmssSmtpCommand($socket, base64_encode($username), [334], 'SMTP username')
            || !bhmssSmtpCommand($socket, base64_encode($password), [235], 'SMTP password')
            || !bhmssSmtpCommand($socket, 'MAIL FROM:<' . $from . '>', [250], 'sender')
            || !bhmssSmtpCommand($socket, 'RCPT TO:<' . $to . '>', [250, 251], 'recipient')
            || !bhmssSmtpCommand($socket, 'DATA', [354], 'message data')) {
            return false;
        }

        $headers = [
            'Date: ' . date(DATE_RFC2822),
            'From: ' . mb_encode_mimeheader($fromName, 'UTF-8') . ' <' . $from . '>',
            'To: ' . $to,
            'Subject: ' . mb_encode_mimeheader($subject, 'UTF-8'),
            'MIME-Version: 1.0',
            'Content-Type: text/plain; charset=UTF-8',
            'Content-Transfer-Encoding: 8bit'
        ];
        $messageBody = str_replace(["\r\n", "\r"], "\n", (string)$body);
        $messageBody = str_replace("\n", "\r\n", $messageBody);
        $messageBody = preg_replace('/^\./m', '..', $messageBody);
        $message = implode("\r\n", $headers) . "\r\n\r\n" . $messageBody . "\r\n.\r\n";
        if (!bhmssSmtpWrite($socket, $message)) {
            error_log('BHMSS SMTP delivery failed while sending message data.');
            return false;
        }
        $deliveryResponse = bhmssSmtpReadResponse($socket);
        if ($deliveryResponse === false || $deliveryResponse['code'] !== 250) {
            $code = $deliveryResponse === false ? 'no response' : (string)$deliveryResponse['code'];
            error_log('BHMSS SMTP server rejected message delivery (response ' . $code . ').');
            return false;
        }
        bhmssSmtpCommand($socket, 'QUIT', [221], 'connection close');
        return true;
    } finally {
        fclose($socket);
    }
}

function storePrivatePaymentDocument($file) {
    if (!is_array($file) || ($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK
        || !is_uploaded_file($file['tmp_name'] ?? '') || (int)($file['size'] ?? 0) < 1
        || (int)$file['size'] > UPLOAD_MAX_SIZE) {
        return ['error' => 'Choose a valid document no larger than 5 MB.'];
    }
    $mime = (new finfo(FILEINFO_MIME_TYPE))->file($file['tmp_name']);
    $extensions = ['application/pdf' => 'pdf', 'image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];
    if (!isset($extensions[$mime])) {
        return ['error' => 'Documents must be PDF, JPEG, PNG, or WebP files.'];
    }
    if (!is_dir(PAYMENT_DOCUMENTS_PATH) && !mkdir(PAYMENT_DOCUMENTS_PATH, 0700, true) && !is_dir(PAYMENT_DOCUMENTS_PATH)) {
        error_log('BHMSS private payment-document storage could not be created.');
        return ['error' => 'Private document storage is unavailable.'];
    }
    $name = bin2hex(random_bytes(16)) . '.' . $extensions[$mime];
    $path = PAYMENT_DOCUMENTS_PATH . $name;
    if (!move_uploaded_file($file['tmp_name'], $path)) {
        error_log('BHMSS private payment document could not be moved into storage.');
        return ['error' => 'The document could not be saved.'];
    }
    return ['name' => $name, 'path' => $path];
}

function storePrivateBusinessPermitImage($file) {
    if (!is_array($file) || ($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK
        || !is_uploaded_file($file['tmp_name'] ?? '') || (int)($file['size'] ?? 0) < 1
        || (int)$file['size'] > UPLOAD_MAX_SIZE) {
        return ['error' => 'Choose a business-permit image no larger than 5 MB.'];
    }

    $mime = (new finfo(FILEINFO_MIME_TYPE))->file($file['tmp_name']);
    $extensions = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/gif' => 'gif', 'image/webp' => 'webp'];
    if (!isset($extensions[$mime]) || !in_array($mime, ALLOWED_IMAGE_TYPES, true)
        || @getimagesize($file['tmp_name']) === false) {
        return ['error' => 'The business permit must be a valid JPEG, PNG, GIF, or WebP image.'];
    }

    if (!is_dir(BUSINESS_PERMITS_PATH) && !mkdir(BUSINESS_PERMITS_PATH, 0700, true) && !is_dir(BUSINESS_PERMITS_PATH)) {
        error_log('BHMSS private business-permit storage could not be created.');
        return ['error' => 'Private document storage is unavailable.'];
    }

    $name = bin2hex(random_bytes(16)) . '.' . $extensions[$mime];
    if (!move_uploaded_file($file['tmp_name'], BUSINESS_PERMITS_PATH . $name)) {
        error_log('BHMSS business-permit image could not be moved into private storage.');
        return ['error' => 'The business permit could not be saved.'];
    }
    return ['name' => $name];
}

function resolvePrivateBusinessPermitPath($name) {
    if (!is_string($name) || preg_match('/\A[a-f0-9]{32}\.(?:jpg|png|gif|webp)\z/', $name) !== 1) {
        return null;
    }

    $storageRoot = realpath(BUSINESS_PERMITS_PATH);
    $permitPath = realpath(BUSINESS_PERMITS_PATH . $name);
    if ($storageRoot === false || $permitPath === false) {
        return null;
    }

    $storagePrefix = rtrim($storageRoot, "\\/") . DIRECTORY_SEPARATOR;
    if (strncmp($permitPath, $storagePrefix, strlen($storagePrefix)) !== 0 || !is_file($permitPath)) {
        return null;
    }
    return $permitPath;
}

function deletePrivateBusinessPermitImage($name) {
    $permitPath = resolvePrivateBusinessPermitPath($name);
    if ($permitPath !== null && !unlink($permitPath)) {
        error_log('BHMSS private business-permit cleanup failed.');
    }
}

function isStoredImageReference($relativePath) {
    if (!is_string($relativePath)) {
        return false;
    }

    return preg_match(
        '#\A(?:Images/(?:General|Students/[1-9][0-9]*/profile_images)|Owners_PayMethod/[1-9][0-9]*/(?:property_images|profile_images|qr_codes|room_images))/[a-f0-9]{32}\.(?:jpg|png|gif|webp)\z|\A(?:Admin_PayMethod/(?:BT1|QR1)\.JPG|Owners_PayMethod/owner[1-9][0-9]*/(?:BT1|QR1)\.JPG)\z#D',
        $relativePath
    ) === 1;
}

function resolveStoredImagePath($relativePath) {
    if (!isStoredImageReference($relativePath)) {
        return null;
    }

    $storageRoot = realpath(STORAGE_PATH);
    $imagePath = realpath(STORAGE_PATH . str_replace('/', DIRECTORY_SEPARATOR, $relativePath));
    if ($storageRoot === false || $imagePath === false) {
        return null;
    }

    $storagePrefix = rtrim($storageRoot, "\\/") . DIRECTORY_SEPARATOR;
    if (strncmp($imagePath, $storagePrefix, strlen($storagePrefix)) !== 0 || !is_file($imagePath)) {
        return null;
    }

    return $imagePath;
}

function imageStorageUrl($relativePath) {
    if (!is_string($relativePath) || trim($relativePath) === '') {
        return '';
    }

    if (isStoredImageReference($relativePath)) {
        return BASE_URL . '/index.php?page=storage-image&path=' . rawurlencode($relativePath);
    }

    return UPLOADS_URL . '/images/' . rawurlencode(basename(str_replace('\\', '/', $relativePath)));
}

function getLegacyOwnerPaymentQrImages($ownerId) {
    $ownerId = (int)$ownerId;
    if ($ownerId < 1) {
        return [];
    }

    $directory = 'Owners_PayMethod/owner' . $ownerId . '/';
    $images = [];
    foreach (['gcash_qr_image' => 'QR1.JPG', 'bank_qr_image' => 'BT1.JPG'] as $field => $filename) {
        $relativePath = $directory . $filename;
        if (resolveStoredImagePath($relativePath) !== null) {
            $images[$field] = $relativePath;
        }
    }

    return $images;
}

function isOwnerPaymentQrImage($ownerId, $relativePath) {
    $ownerId = (int)$ownerId;
    if ($ownerId < 1 || !is_string($relativePath)) {
        return false;
    }

    if (preg_match(
        '#\AOwners_PayMethod/' . $ownerId . '/qr_codes/[a-f0-9]{32}\.(?:jpg|png|gif|webp)\z#D',
        $relativePath
    ) === 1) {
        return true;
    }

    return in_array($relativePath, [
        'Owners_PayMethod/owner' . $ownerId . '/QR1.JPG',
        'Owners_PayMethod/owner' . $ownerId . '/BT1.JPG'
    ], true);
}

function deleteStoredImageUpload($relativePath) {
    $imagePath = resolveStoredImagePath($relativePath);
    if ($imagePath !== null && !unlink($imagePath)) {
        error_log('BHMSS stored image cleanup failed.');
    }
}

function storePublicImageUpload($file, $relativeDirectory = 'Images/General') {
    if (!is_array($file) || ($file['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
        return null;
    }
    if (($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK
        || !is_uploaded_file($file['tmp_name'] ?? '') || (int)($file['size'] ?? 0) < 1
        || (int)$file['size'] > UPLOAD_MAX_SIZE) {
        return ['error' => 'Choose an image no larger than 5 MB.'];
    }
    $mime = (new finfo(FILEINFO_MIME_TYPE))->file($file['tmp_name']);
    $extensions = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/gif' => 'gif', 'image/webp' => 'webp'];
    if (!isset($extensions[$mime]) || !in_array($mime, ALLOWED_IMAGE_TYPES, true)
        || @getimagesize($file['tmp_name']) === false) {
        return ['error' => 'Only valid JPEG, PNG, GIF, or WebP images are allowed.'];
    }

    if (!is_string($relativeDirectory)
        || !preg_match('#\A(?:Images/(?:General|Students/[1-9][0-9]*/profile_images)|Owners_PayMethod/[1-9][0-9]*/(?:property_images|profile_images|qr_codes|room_images))\z#D', $relativeDirectory)) {
        error_log('BHMSS image upload received an invalid storage directory.');
        return ['error' => 'Image storage location is invalid.'];
    }

    $directory = STORAGE_PATH . str_replace('/', DIRECTORY_SEPARATOR, $relativeDirectory) . DIRECTORY_SEPARATOR;
    if (!is_dir($directory) && !mkdir($directory, 0755, true) && !is_dir($directory)) {
        error_log('BHMSS image storage could not be created.');
        return ['error' => 'Image storage is unavailable.'];
    }
    $name = bin2hex(random_bytes(16)) . '.' . $extensions[$mime];
    if (!move_uploaded_file($file['tmp_name'], $directory . $name)) {
        error_log('BHMSS image file could not be moved into storage.');
        return ['error' => 'The image could not be saved.'];
    }
    return ['name' => $relativeDirectory . '/' . $name];
}

function storePublicImageUploads($files, $maximum = 10, $relativeDirectory = 'Images/General') {
    if (!is_array($files) || !isset($files['name']) || !is_array($files['name'])) {
        return [];
    }
    if (count($files['name']) > $maximum) {
        return ['error' => 'You can upload at most ' . $maximum . ' images at a time.'];
    }
    $stored = [];
    foreach ($files['name'] as $index => $originalName) {
        if (($files['error'][$index] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
            continue;
        }
        $result = storePublicImageUpload([
            'name' => $originalName,
            'type' => $files['type'][$index] ?? '',
            'tmp_name' => $files['tmp_name'][$index] ?? '',
            'error' => $files['error'][$index] ?? UPLOAD_ERR_NO_FILE,
            'size' => $files['size'][$index] ?? 0
        ], $relativeDirectory);
        if (isset($result['error'])) {
            foreach ($stored as $image) {
                deleteStoredImageUpload($image);
            }
            return $result;
        }
        $stored[] = $result['name'];
    }
    return $stored;
}

function buildPaymentReceiptPdf($payment) {
    $method = (string)($payment['payment_method'] ?? 'Not recorded');
    if ($method === 'Other' && !empty($payment['payment_method_other'])) {
        $method .= ': ' . $payment['payment_method_other'];
    }
    $lines = [
        'BOARDING HOUSE MANAGEMENT SYSTEM - PAYMENT RECEIPT',
        'Receipt number: BHMSS-' . date('Y') . '-' . str_pad((string)$payment['id'], 7, '0', STR_PAD_LEFT),
        'Payment ID: ' . (int)$payment['id'],
        'Payer: ' . ($payment['student_name'] ?? 'Student'),
        'Email: ' . ($payment['student_email'] ?? ''),
        'Boarding house: ' . ($payment['boarding_house_name'] ?? ''),
        'Address: ' . ($payment['boarding_house_address'] ?? ''),
        'Payment type: ' . ucfirst((string)($payment['payment_type'] ?? 'monthly')),
        'Month covered: ' . (!empty($payment['month_covered']) ? date('F Y', strtotime($payment['month_covered'])) : 'N/A'),
        'Amount paid: PHP ' . number_format((float)($payment['amount_paid'] ?? 0), 2),
        'Payment method: ' . $method,
        'Reference number: ' . ($payment['reference_number'] ?? 'N/A'),
        'Paid date: ' . (!empty($payment['paid_date']) ? date('F j, Y', strtotime($payment['paid_date'])) : 'N/A'),
        'Generated: ' . date('F j, Y g:i A')
    ];
    $printLines = [];
    foreach ($lines as $line) {
        $ascii = iconv('UTF-8', 'ASCII//TRANSLIT//IGNORE', (string)$line);
        $text = $ascii === false ? preg_replace('/[^\x20-\x7E]/', '', (string)$line) : $ascii;
        foreach (explode("\n", wordwrap($text, 80, "\n", true)) as $wrappedLine) {
            $printLines[] = str_replace(['\\', '(', ')'], ['\\\\', '\\(', '\\)'], $wrappedLine);
        }
    }

    $commands = "BT\n/F1 11 Tf\n50 760 Td\n";
    foreach ($printLines as $index => $line) {
        if ($index > 0) {
            $commands .= "0 -32 Td\n";
        }
        $commands .= '(' . $line . ") Tj\n";
    }
    $commands .= "ET\n";
    $objects = [
        '<< /Type /Catalog /Pages 2 0 R >>',
        '<< /Type /Pages /Kids [3 0 R] /Count 1 >>',
        '<< /Type /Page /Parent 2 0 R /MediaBox [0 0 612 792] /Resources << /Font << /F1 4 0 R >> >> /Contents 5 0 R >>',
        '<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica >>',
        '<< /Length ' . strlen($commands) . " >>\nstream\n" . $commands . "endstream"
    ];
    $pdf = "%PDF-1.4\n";
    $offsets = [0];
    foreach ($objects as $index => $object) {
        $offsets[] = strlen($pdf);
        $pdf .= ($index + 1) . " 0 obj\n" . $object . "\nendobj\n";
    }
    $xrefOffset = strlen($pdf);
    $pdf .= "xref\n0 " . (count($objects) + 1) . "\n0000000000 65535 f \n";
    for ($index = 1; $index <= count($objects); $index++) {
        $pdf .= sprintf("%010d 00000 n \n", $offsets[$index]);
    }
    $pdf .= "trailer\n<< /Size " . (count($objects) + 1) . " /Root 1 0 R >>\nstartxref\n" . $xrefOffset . "\n%%EOF";
    return $pdf;
}

/**
 * Validate phone number (Philippines format)
 */
function validatePhone($phone) {
    if (!is_scalar($phone)) {
        return false;
    }
    $phone = (string)$phone;
    // Remove spaces, dashes, and parentheses
    $phone = preg_replace('/[\s\-\(\)]/', '', $phone);
    
    // Check if it starts with 09 and has 11 digits
    if (preg_match('/^09[0-9]{9}$/', $phone)) {
        return true;
    }
    
    // Or check for landline format
    if (preg_match('/^0[0-9]{9,10}$/', $phone)) {
        return true;
    }
    
    return false;
}

/**
 * Validate date format
 */
function validateDate($date, $format = 'Y-m-d') {
    if (!is_string($date)) {
        return false;
    }
    $d = DateTime::createFromFormat($format, $date);
    return $d && $d->format($format) === $date;
}

/**
 * Validate student ID format
 */
function validateStudentId($studentId) {
    return is_string($studentId) && preg_match('/\A[A-Za-z0-9]{8,9}\z/', $studentId) === 1;
}

/**
 * Validate numeric value
 */
function validateNumeric($value) {
    return is_numeric($value);
}

/**
 * Validate integer
 */
function validateInteger($value) {
    return filter_var($value, FILTER_VALIDATE_INT) !== false;
}

/**
 * Validate float
 */
function validateFloat($value) {
    return filter_var($value, FILTER_VALIDATE_FLOAT) !== false;
}

/**
 * Validate URL
 */
function validateUrl($url) {
    return filter_var($url, FILTER_VALIDATE_URL) !== false;
}

/**
 * Validate array
 */
function validateArray($value) {
    return is_array($value);
}

/**
 * Validate select dropdown (allowed values)
 */
function validateInArray($value, $allowedValues) {
    return in_array($value, $allowedValues);
}

/**
 * Rate Limiting Functions
 */

/**
 * Check if IP is rate limited
 */
function isRateLimited($key, $maxAttempts = null, $duration = null) {
    $db = getDB();
    $maxAttempts = $maxAttempts ?? (int)getSystemSetting('max_login_attempts', MAX_LOGIN_ATTEMPTS);
    $duration = $duration ?? (int)getSystemSetting('lockout_duration', LOCKOUT_DURATION);
    
    // Clean old entries - use named parameter
    $db->run("DELETE FROM rate_limits WHERE created_at < DATE_SUB(NOW(), INTERVAL :duration SECOND)", ['duration' => $duration]);
    
    // Check attempts
    $result = $db->select('rate_limits', ['ip_address' => getClientIP(), 'action' => $key]);
    
    if (!empty($result)) {
        $record = $result[0];
        if ($record['attempts'] >= $maxAttempts) {
            return [
                'limited' => true,
                'remaining_time' => $duration - (time() - strtotime($record['created_at']))
            ];
        }
    }
    
    return ['limited' => false];
}

/**
 * Record failed attempt
 */
function recordFailedAttempt($key) {
    $db = getDB();
    $ip = getClientIP();
    
    // Check if record exists
    $existing = $db->select('rate_limits', ['ip_address' => $ip, 'action' => $key]);
    
    if (!empty($existing)) {
        $db->run("UPDATE rate_limits SET attempts = attempts + 1, created_at = NOW() 
                  WHERE ip_address = :ip AND action = :action", ['ip' => $ip, 'action' => $key]);
    } else {
        $db->insert('rate_limits', [
            'ip_address' => $ip,
            'action' => $key,
            'attempts' => 1
        ]);
    }
}

/**
 * Clear rate limit
 */
function clearRateLimit($key) {
    $db = getDB();
    $db->delete('rate_limits', ['ip_address' => getClientIP(), 'action' => $key]);
}

/**
 * Get client IP address
 */
function getClientIP() {
    // Forwarding headers are client-controlled unless a trusted proxy is configured.
    $ip = $_SERVER['REMOTE_ADDR'] ?? '';
    return filter_var($ip, FILTER_VALIDATE_IP) ? $ip : 'unknown';
}

/**
 * Security Headers
 */
function setSecurityHeaders() {
    header('X-Content-Type-Options: nosniff');
    header('X-Frame-Options: SAMEORIGIN');
    header('X-XSS-Protection: 1; mode=block');
    header('Referrer-Policy: strict-origin-when-cross-origin');
    header('Content-Security-Policy: default-src \'self\'; style-src \'self\' \'unsafe-inline\' https://cdn.jsdelivr.net; script-src \'self\' \'unsafe-inline\' https://cdn.jsdelivr.net https://code.jquery.com; img-src \'self\' data: https:; font-src \'self\' https://fonts.gstatic.com;');
    
    // HSTS (only enable if HTTPS)
    if (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on') {
        header('Strict-Transport-Security: max-age=31536000; includeSubDomains');
    }
}

/**
 * Escape HTML to prevent XSS
 */
function escape($string) {
    return htmlspecialchars($string ?? '', ENT_QUOTES, 'UTF-8');
}

/**
 * Generate random string
 */
function generateRandomString($length = 32) {
    return bin2hex(random_bytes($length / 2));
}

/**
 * Hash password with bcrypt
 */
function hashPassword($password) {
    return password_hash($password, PASSWORD_BCRYPT);
}

/**
 * Verify password
 */
function verifyPassword($password, $hash) {
    return password_verify($password, $hash);
}

/**
 * Check if password needs rehashing
 */
function passwordNeedsRehash($hash) {
    return password_needs_rehash($hash, PASSWORD_BCRYPT);
}

/**
 * Get user profile based on role
 */
function getUserProfile() {
    if (!isLoggedIn()) {
        return null;
    }
    
    $role = $_SESSION['user_role'];
    $userId = $_SESSION['user_id'];
    
    switch ($role) {
        case 'student':
            $model = new Student();
            return $model->getByUserId($userId);
        case 'owner':
            $model = new Owner();
            return $model->getByUserId($userId);
        case 'admin':
            $user = (new User())->getById($userId);
            return $user ? ['first_name' => 'Administrator', 'last_name' => '', 'email' => $user['email'] ?? ''] : null;
        default:
            return null;
    }
}

/**
 * Get unread notification count
 */
function getUnreadNotificationsCount() {
    if (!isLoggedIn()) {
        return 0;
    }
    
    $db = getDB();
    $result = $db->select('notifications', [
        'user_id' => $_SESSION['user_id'],
        'is_read' => 0
    ]);
    return count($result);
}

/**
 * Get notifications for current user
 */
function getNotifications($limit = 5) {
    if (!isLoggedIn()) {
        return [];
    }
    
    $db = getDB();
    $sql = "SELECT * FROM notifications WHERE user_id = :user_id ORDER BY created_at DESC LIMIT :limit";
    $db->query($sql);
    $db->bind('user_id', $_SESSION['user_id']);
    $db->bind('limit', $limit, PDO::PARAM_INT);
    return $db->resultSet();
}

/**
 * Create notification
 */
function createNotification($userId, $title, $message, $type = 'info', $link = '') {
    $db = getDB();
    return $db->insert('notifications', [
        'user_id' => $userId,
        'title' => $title,
        'message' => $message,
        'type' => $type,
        'link' => $link
    ]);
}

/**
 * Mark notification as read
 */
function markNotificationRead($id) {
    $db = getDB();
    return $db->update('notifications', ['is_read' => 1], ['id' => $id]);
}

/**
 * Get user role display name
 */
function getRoleDisplayName($role) {
    $roles = [
        'admin' => 'Administrator',
        'owner' => 'Boarding House Owner',
        'student' => 'Student'
    ];
    return $roles[$role] ?? ucfirst($role);
}

/**
 * Check if user has permission
 */
function hasPermission($permission) {
    $role = $_SESSION['user_role'] ?? '';
    
    $permissions = [
        'admin' => ['manage_users', 'manage_boarding_houses', 'manage_reservations', 'manage_payments', 'manage_feedback', 'view_reports', 'send_emergency'],
        'owner' => ['manage_boarding_house', 'manage_rooms', 'manage_reservations', 'view_payments', 'view_feedback'],
        'student' => ['search_boarding_houses', 'make_reservation', 'view_own_reservations', 'view_own_payments', 'give_feedback']
    ];
    
    return in_array($permission, $permissions[$role] ?? []);
}

/**
 * Require login - redirect to login if not authenticated
 */
function requireLogin() {
    if (!isLoggedIn()) {
        showMessage('Please login to continue', 'warning');
        redirect(BASE_URL . '/index.php?page=auth/login');
    }
}

/**
 * Require role - redirect if user doesn't have required role
 */
function requireRole($role) {
    requireLogin();
    if ($_SESSION['user_role'] !== $role) {
        showMessage('You do not have permission to access this page', 'danger');
        redirect(BASE_URL . '/index.php?page=home');
    }
}

/**
 * Require admin role - redirect if user is not admin
 */
function requireAdmin() {
    requireLogin();
    if ($_SESSION['user_role'] !== 'admin') {
        showMessage('You do not have permission to access this page', 'danger');
        redirect(BASE_URL . '/index.php?page=home');
    }
}

/**
 * Require owner role - redirect if user is not owner
 */
function requireOwner() {
    requireLogin();
    if ($_SESSION['user_role'] !== 'owner') {
        showMessage('You do not have permission to access this page', 'danger');
        redirect(BASE_URL . '/index.php?page=home');
    }
}

/**
 * Get current page URL
 */
function currentUrl() {
    $host = $_SERVER['HTTP_HOST'] ?? 'localhost';
    return (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? 'https' : 'http') . '://' . $host . ($_SERVER['REQUEST_URI'] ?? '/');
}

/**
 * Read a setting once per request, falling back to the configured default.
 */
function getSystemSetting($key, $default = null) {
    $settings = &$GLOBALS['bhmss_settings_cache'];
    if (!is_array($settings ?? null)) {
        $settings = [];
    }
    if (array_key_exists($key, $settings)) {
        return $settings[$key];
    }

    $db = getDB();
    $row = $db->select('settings', ['setting_key' => $key]);
    $settings[$key] = !empty($row) && $row[0]['setting_value'] !== null ? $row[0]['setting_value'] : $default;
    return $settings[$key];
}

/**
 * Persist a setting with a prepared upsert.
 */
function updateSetting($key, $value, $type = 'string') {
    $db = getDB();
    $db->query("INSERT INTO settings (setting_key, setting_value, setting_type)
                VALUES (:setting_key, :value_insert, :setting_type)
                ON DUPLICATE KEY UPDATE setting_value = :value_update, setting_type = :type_update");
    $db->bind('setting_key', $key);
    $db->bind('value_insert', (string)$value);
    $db->bind('setting_type', $type);
    $db->bind('value_update', (string)$value);
    $db->bind('type_update', $type);
    $saved = $db->execute();
    if ($saved) {
        $settings = &$GLOBALS['bhmss_settings_cache'];
        if (!is_array($settings ?? null)) {
            $settings = [];
        }
        $settings[$key] = (string)$value;
    }
    return $saved;
}

/**
 * Generate slug from string
 */
function generateSlug($string) {
    $string = strtolower($string);
    $string = preg_replace('/[^a-z0-9\s-]/', '', $string);
    $string = preg_replace('/[\s-]+/', '-', $string);
    return trim($string, '-');
}

/**
 * Truncate text
 */
function truncateText($text, $length = 100, $suffix = '...') {
    if (strlen($text) <= $length) {
        return $text;
    }
    return substr($text, 0, $length) . $suffix;
}

/**
 * Get file extension
 */
function getFileExtension($filename) {
    return strtolower(pathinfo($filename, PATHINFO_EXTENSION));
}

/**
 * Validate file type
 */
function validateFileType($filename, $allowedTypes = []) {
    $ext = getFileExtension($filename);
    return in_array($ext, $allowedTypes);
}

/**
 * Generate unique filename
 */
function generateUniqueFilename($filename) {
    $ext = getFileExtension($filename);
    $name = pathinfo($filename, PATHINFO_FILENAME);
    return $name . '_' . time() . '.' . $ext;
}
