<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $title ?? 'Boarding House Management System'; ?> - BHMSS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #003366;
            --primary-dark: #002244;
            --secondary: #FDB913;
            --accent: #FFD700;
            --bg-light: #F8F9FA;
            --text-primary: #212529;
            --text-secondary: #6C757D;
        }
        
        body {
            font-family: 'Inter', sans-serif;
            background-color: var(--bg-light);
        }

        .page-content > * { animation: pageEnter .28s ease-out both; }
        @keyframes pageEnter { from { opacity: 0; transform: translateY(8px); } to { opacity: 1; transform: translateY(0); } }
        :focus-visible { outline: 3px solid rgba(253, 185, 19, .75); outline-offset: 2px; }
        .modal .modal-content { max-height: calc(100vh - 2rem); }
        .modal .modal-body { overflow-y: auto; overscroll-behavior: contain; }
        .app-flash-toast {
            box-shadow: 0 12px 32px rgba(15, 23, 42, .2);
            border: 0;
            border-left: 4px solid currentColor;
            border-radius: 12px;
            animation: flashEnter .24s ease-out both;
        }
        .app-flash-message { overflow-wrap: anywhere; }
        @keyframes flashEnter { from { opacity: 0; transform: translate3d(0, -10px, 0); } to { opacity: 1; transform: translate3d(0, 0, 0); } }
        .live-clock { font-variant-numeric: tabular-nums; white-space: nowrap; }
        .site-topbar {
            background: linear-gradient(110deg, #00264d 0%, #003366 58%, #064477 100%);
            color: #fff;
            min-height: 76px;
            gap: 1rem;
        }
        .site-brand-lockup { min-width: 0; line-height: 1.25; }
        .site-brand-title { color: #ffd54a; font-size: clamp(.88rem, 1.4vw, 1.12rem); font-weight: 700; letter-spacing: .01em; }
        .site-campus-name { color: rgba(255,255,255,.78); font-size: .75rem; }
        .site-page-context { border-left: 1px solid rgba(255,255,255,.25); padding-left: 1rem; margin-left: .25rem; }
        .site-page-title { color: #fff; font-size: .88rem; font-weight: 600; }
        .site-topbar .live-clock { color: rgba(255,255,255,.72) !important; font-size: .72rem; }
        .site-topbar .text-dark { color: #fff !important; }
        .site-topbar .user-name { color: #fff; }
        .site-topbar .sidebar-toggle { color: #fff; border-color: rgba(255,255,255,.45); }
        .site-topbar .sidebar-toggle:hover { color: #003366; background: #fff; }
        .live-update-banner {
            position: fixed;
            z-index: 2050;
            left: 50%;
            bottom: 1rem;
            transform: translateX(-50%);
            width: min(560px, calc(100vw - 2rem));
            box-shadow: 0 12px 32px rgba(15, 23, 42, .2);
            animation: flashEnter .2s ease-out both;
        }
        @media (max-width: 575.98px) {
            .app-flash-toast { top: .5rem !important; right: .5rem !important; width: calc(100vw - 1rem) !important; }
            .site-topbar { padding-left: .75rem !important; padding-right: .75rem !important; }
            .site-page-context { display: none; }
            .site-campus-name { font-size: .68rem; }
        }
        
        h1, h2, h3, h4, h5, h6, .font-heading {
            font-family: 'Poppins', sans-serif;
        }
        
        .sidebar {
            height: 100vh;
            min-height: 100vh;
            position: sticky;
            top: 0;
            overflow-y: auto;
            overscroll-behavior: contain;
            background: linear-gradient(180deg, var(--primary) 0%, var(--primary-dark) 100%);
            box-shadow: 2px 0 10px rgba(0,0,0,0.1);
        }
        .page-content { min-height: calc(100vh - 150px); }
        
        .sidebar .nav-link {
            color: rgba(255,255,255,0.8);
            padding: 12px 20px;
            border-radius: 8px;
            margin: 4px 0;
            transition: all 0.3s;
        }
        
        .sidebar .nav-link:hover, .sidebar .nav-link.active {
            background: rgba(255,255,255,0.15);
            color: #fff;
            border-left: 3px solid var(--secondary);
        }
        
        .sidebar .nav-link i {
            margin-right: 10px;
        }
        
        .card {
            border: none;
            border-radius: 12px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
            transition: all 0.3s;
        }
        
        .card:hover {
            box-shadow: 0 8px 15px rgba(0,0,0,0.15);
            transform: translateY(-2px);
        }
        
        .btn-primary {
            background-color: var(--primary);
            border-color: var(--primary);
        }
        
        .btn-primary:hover {
            background-color: var(--primary-dark);
            border-color: var(--primary-dark);
        }
        
        .stat-card {
            background: linear-gradient(135deg, #fff 0%, #f8f9fa 100%);
            border-left: 4px solid var(--primary);
        }
        
        .stat-card .stat-icon {
            width: 50px;
            height: 50px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
        }
        
        .table-card {
            border-radius: 12px;
            overflow: hidden;
        }
        
        .table thead th {
            background-color: var(--primary);
            color: white;
            border: none;
            font-weight: 600;
        }
        
        .dropdown-menu {
            border: none;
            box-shadow: 0 4px 12px rgba(0,0,0,0.15);
            border-radius: 8px;
        }
        
        .notification-badge {
            position: absolute;
            top: -5px;
            right: -5px;
            background: #dc3545;
            color: white;
            border-radius: 50%;
            width: 18px;
            height: 18px;
            font-size: 0.7rem;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        .page-header {
            background: white;
            padding: 20px 0;
            border-bottom: 1px solid #eee;
            margin-bottom: 20px;
        }
        
        .user-avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: var(--primary);
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 600;
        }

        .sidebar-toggle { display: none; }
        @media (max-width: 991.98px) {
            .sidebar-toggle { display: inline-flex; }
            .sidebar { display: none !important; }
            .sidebar.mobile-open {
                display: block !important;
                position: fixed;
                z-index: 1060;
                inset: 0 auto 0 0;
                width: min(84vw, 320px);
                min-height: 100vh;
                overflow-y: auto;
            }
            .col-md-9.col-lg-10.ms-auto { width: 100%; }
            .page-content { padding: 1rem !important; }
            .table-responsive > .table { min-width: 720px; }
        }
        @media (prefers-reduced-motion: reduce) {
            *, *::before, *::after { scroll-behavior: auto !important; animation-duration: .01ms !important; animation-iteration-count: 1 !important; transition-duration: .01ms !important; }
        }
    </style>
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>/assets/css/forms.css">
</head>
<body>
    <div class="container-fluid">
        <div class="row">
            <?php 
            $userRole = $_SESSION['user_role'] ?? '';
            $userProfile = getUserProfile();
            $currentRoute = trim((string)($_GET['page'] ?? ''), '/');
            $liveChangeVersion = (string)($pageRenderVersion ?? '0');
            $liveServerTimeMs = (int)round(microtime(true) * 1000);
            ?>
            <!-- Sidebar -->
            <div class="col-md-3 col-lg-2 sidebar p-3" id="appSidebar">
                <div class="text-center mb-4">
                    <h5 class="text-white font-heading">BHMSS</h5>
                    <small class="text-white-50">Boarding House Management</small>
                </div>
                
                <ul class="nav flex-column">
                    <?php if ($userRole === 'admin'): ?>
                    <li class="nav-item">
                        <a class="nav-link" href="<?php echo BASE_URL; ?>/admin/dashboard">
                            <i class="bi bi-speedometer2"></i> Dashboard
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="<?php echo BASE_URL; ?>/admin/students">
                            <i class="bi bi-people"></i> Students
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="<?php echo BASE_URL; ?>/admin/boarding-houses">
                            <i class="bi bi-house"></i> Boarding Houses
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="<?php echo BASE_URL; ?>/admin/reservations">
                            <i class="bi bi-calendar-check"></i> Reservations
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="<?php echo BASE_URL; ?>/admin/payments">
                            <i class="bi bi-currency-dollar"></i> Payments
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="<?php echo BASE_URL; ?>/admin/feedback">
                            <i class="bi bi-chat-dots"></i> Feedback
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="<?php echo BASE_URL; ?>/admin/emergency">
                            <i class="bi bi-exclamation-triangle"></i> Emergency
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="<?php echo BASE_URL; ?>/admin/reports">
                            <i class="bi bi-file-earmark-bar-graph"></i> Reports
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="<?php echo BASE_URL; ?>/admin/users">
                            <i class="bi bi-person-badge"></i> Users
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="<?php echo BASE_URL; ?>/admin/logs">
                            <i class="bi bi-journal-text"></i> Logs
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="<?php echo BASE_URL; ?>/admin/settings">
                            <i class="bi bi-gear"></i> Settings
                        </a>
                    </li>
                    
                    <?php elseif ($userRole === 'owner'): ?>
                    <li class="nav-item">
                        <a class="nav-link" href="<?php echo BASE_URL; ?>/owner/dashboard">
                            <i class="bi bi-speedometer2"></i> Dashboard
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="<?php echo BASE_URL; ?>/owner/boarding-house">
                            <i class="bi bi-house"></i> My Boarding House
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="<?php echo BASE_URL; ?>/owner/rooms">
                            <i class="bi bi-door-open"></i> Rooms
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="<?php echo BASE_URL; ?>/owner/reservations">
                            <i class="bi bi-calendar-check"></i> Reservations
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="<?php echo BASE_URL; ?>/owner/payments">
                            <i class="bi bi-currency-dollar"></i> Payments
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="<?php echo BASE_URL; ?>/owner/reports">
                            <i class="bi bi-bar-chart"></i> Reports
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="<?php echo BASE_URL; ?>/owner/feedback">
                            <i class="bi bi-chat-dots"></i> Feedback
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="<?php echo BASE_URL; ?>/owner/profile">
                            <i class="bi bi-person"></i> Profile
                        </a>
                    </li>
                    
                    <?php elseif ($userRole === 'student'): ?>
                    <li class="nav-item">
                        <a class="nav-link" href="<?php echo BASE_URL; ?>/student/dashboard">
                            <i class="bi bi-speedometer2"></i> Dashboard
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="<?php echo BASE_URL; ?>/student/search">
                            <i class="bi bi-search"></i> Search Houses
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="<?php echo BASE_URL; ?>/student/reservations">
                            <i class="bi bi-calendar-check"></i> My Reservations
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="<?php echo BASE_URL; ?>/student/payments">
                            <i class="bi bi-currency-dollar"></i> My Payments
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="<?php echo BASE_URL; ?>/student/feedback">
                            <i class="bi bi-chat-dots"></i> Feedback
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="<?php echo BASE_URL; ?>/student/profile">
                            <i class="bi bi-person"></i> Profile
                        </a>
                    </li>
                    <?php endif; ?>
                    
                    <li class="nav-item mt-3">
                        <form method="POST" action="<?php echo BASE_URL; ?>/index.php?page=logout" class="d-inline">
                            <input type="hidden" name="csrf_token" value="<?php echo generateCSRFToken(); ?>">
                            <button type="submit" class="nav-link text-warning btn-link" style="border: none; background: none; cursor: pointer; width: 100%; text-align: left;">
                                <i class="bi bi-box-arrow-right"></i> Logout
                            </button>
                        </form>
                    </li>
                </ul>
            </div>
            
            <!-- Main Content -->
            <div class="col-md-9 col-lg-10 ms-auto">
                <!-- Top Header -->
                <div class="site-topbar py-3 px-4 d-flex justify-content-between align-items-center shadow-sm">
                    <div class="d-flex align-items-center gap-2">
                        <button class="btn btn-outline-primary btn-sm sidebar-toggle" type="button" id="sidebarToggle" aria-controls="appSidebar" aria-expanded="false" aria-label="Open navigation menu">
                            <i class="bi bi-list fs-5"></i>
                        </button>
                        <div class="site-brand-lockup">
                            <div class="site-brand-title">Boarding House Management and Security System</div>
                            <div class="site-campus-name">Pangasinan State University Asingan Campus</div>
                        </div>
                        <div class="site-page-context">
                            <div class="site-page-title"><?php echo escape($title ?? 'Dashboard'); ?></div>
                            <time id="liveClock" class="live-clock small d-block" datetime="<?php echo escape(date(DATETIME_FORMAT)); ?>" aria-label="Current time in Manila">
                                <?php echo escape(date('D, M j · g:i:s A')); ?>
                            </time>
                        </div>
                    </div>
                    <div class="d-flex align-items-center gap-3">
                        <!-- Notifications -->
                        <div class="dropdown" id="notificationCenter">
                            <button class="btn btn-link position-relative text-dark p-1" type="button" data-bs-toggle="dropdown" aria-expanded="false" aria-label="Open notifications">
                                <i class="bi bi-bell fs-5"></i>
                                <?php $notifCount = getUnreadNotificationsCount(); ?>
                                <span class="notification-badge" <?php echo $notifCount > 0 ? '' : 'style="display:none"'; ?>><?php echo $notifCount > 9 ? '9+' : $notifCount; ?></span>
                            </button>
                            <?php $notifications = getNotifications(10); ?>
                            <div class="dropdown-menu dropdown-menu-end p-0" style="width: min(360px, calc(100vw - 2rem)); max-height: min(70vh, 560px); overflow-y: auto;">
                                <div class="p-3 border-bottom d-flex justify-content-between align-items-center gap-2">
                                    <strong>Notifications</strong>
                                    <?php if ($notifCount > 0): ?>
                                    <form method="POST" action="<?php echo BASE_URL; ?>/index.php?page=<?php echo urlencode($currentRoute); ?>" class="m-0">
                                        <input type="hidden" name="form_action" value="mark_all_notifications_read">
                                        <input type="hidden" name="csrf_token" value="<?php echo generateCSRFToken(); ?>">
                                        <button type="submit" class="btn btn-sm btn-link p-0">Mark all read</button>
                                    </form>
                                    <?php endif; ?>
                                </div>
                                <?php if (empty($notifications)): ?>
                                <div class="p-4 text-center text-muted"><i class="bi bi-bell-slash fs-3 d-block mb-2"></i>No notifications yet</div>
                                <?php else: ?>
                                <div class="list-group list-group-flush">
                                    <?php foreach ($notifications as $notif): ?>
                                    <button type="button" class="list-group-item list-group-item-action text-start px-3 py-3" data-bs-toggle="modal" data-bs-target="#notificationDetail<?php echo intval($notif['id']); ?>">
                                        <div class="d-flex justify-content-between align-items-start gap-2">
                                            <span class="fw-semibold text-break"><?php echo escape($notif['title']); ?></span>
                                            <?php if (empty($notif['is_read'])): ?><span class="badge bg-primary flex-shrink-0">New</span><?php endif; ?>
                                        </div>
                                        <small class="text-muted d-block mt-1"><?php echo escape(timeAgo($notif['created_at'])); ?></small>
                                        <span class="small text-muted d-block text-break"><?php echo escape(mb_substr((string)$notif['message'], 0, 85)); ?><?php echo mb_strlen((string)$notif['message']) > 85 ? '…' : ''; ?></span>
                                    </button>
                                    <?php endforeach; ?>
                                </div>
                                <?php endif; ?>
                            </div>
                            <?php foreach ($notifications as $notif): ?>
                            <?php
                            $notificationLink = trim((string)($notif['link'] ?? ''));
                            $notificationLinkIsInternal = $notificationLink !== '' && !preg_match('/^(?:[a-z][a-z0-9+.-]*:|\/\/)/i', $notificationLink);
                            ?>
                            <div class="modal fade" id="notificationDetail<?php echo intval($notif['id']); ?>" tabindex="-1" aria-hidden="true">
                                <div class="modal-dialog modal-dialog-centered">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title"><?php echo escape($notif['title']); ?></h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                        </div>
                                        <div class="modal-body">
                                            <div class="small text-muted mb-3"><i class="bi bi-clock me-1"></i><?php echo escape(date('M j, Y g:i A', strtotime($notif['created_at']))); ?> · <?php echo empty($notif['is_read']) ? 'Unread' : 'Read'; ?></div>
                                            <div class="text-break"><?php echo nl2br(escape($notif['message'])); ?></div>
                                            <?php if ($notificationLinkIsInternal): ?>
                                            <a class="btn btn-primary mt-3" href="<?php echo escape($notificationLink); ?>">Open related page</a>
                                            <?php endif; ?>
                                        </div>
                                        <div class="modal-footer justify-content-between">
                                            <?php if (empty($notif['is_read'])): ?>
                                            <form method="POST" action="<?php echo BASE_URL; ?>/index.php?page=<?php echo urlencode($currentRoute); ?>" class="m-0">
                                                <input type="hidden" name="form_action" value="mark_notification_read">
                                                <input type="hidden" name="notification_id" value="<?php echo intval($notif['id']); ?>">
                                                <input type="hidden" name="csrf_token" value="<?php echo generateCSRFToken(); ?>">
                                                <button type="submit" class="btn btn-outline-primary">Mark as read</button>
                                            </form>
                                            <?php else: ?><span></span><?php endif; ?>
                                            <form method="POST" action="<?php echo BASE_URL; ?>/index.php?page=<?php echo urlencode($currentRoute); ?>" class="m-0" onsubmit="return confirmDelete('Remove this notification?')">
                                                <input type="hidden" name="form_action" value="delete_notification">
                                                <input type="hidden" name="notification_id" value="<?php echo intval($notif['id']); ?>">
                                                <input type="hidden" name="csrf_token" value="<?php echo generateCSRFToken(); ?>">
                                                <button type="submit" class="btn btn-outline-danger">Delete</button>
                                            </form>
                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        </div>
                        
                        <!-- User Menu -->
                        <div class="dropdown">
                            <a class="d-flex align-items-center gap-2 text-decoration-none" href="#" role="button" data-bs-toggle="dropdown">
                                <div class="user-avatar">
                                    <?php 
                                    $initial = 'U';
                                    if ($userProfile) {
                                        $initial = strtoupper(substr($userProfile['first_name'] ?? 'U', 0, 1));
                                    }
                                    echo $initial;
                                    ?>
                                </div>
                                <span class="user-name d-none d-md-inline">
                                    <?php 
                                    if ($userProfile) {
                                        echo escape($userProfile['first_name'] ?? 'User');
                                    } else {
                                        echo 'User';
                                    }
                                    ?>
                                </span>
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end">
                                <li><a class="dropdown-item" href="<?php echo BASE_URL; ?>/<?php echo $userRole; ?>/profile">
                                    <i class="bi bi-person me-2"></i>Profile
                                </a></li>
                                <li><hr class="dropdown-divider"></li>
                                <li>
                                    <form method="POST" action="<?php echo BASE_URL; ?>/index.php?page=logout" class="d-inline">
                                        <input type="hidden" name="csrf_token" value="<?php echo generateCSRFToken(); ?>">
                                        <button type="submit" class="dropdown-item text-danger" style="border: none; background: none; cursor: pointer; width: 100%; text-align: left;">
                                            <i class="bi bi-box-arrow-right me-2"></i>Logout
                                        </button>
                                    </form>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
                
                <!-- Page Content -->
                <div class="p-4 page-content" data-change-version="<?php echo escape($liveChangeVersion); ?>">
                
<!-- Real-time Auto-Refresh JavaScript -->
<script>
const REFRESH_INTERVAL = 30000; // 30 seconds
const CHANGE_POLL_INTERVAL = 5000;

function updateLiveClock() {
    const clock = document.getElementById('liveClock');
    if (!clock) return;
    const serverOffset = Number(clock.dataset.serverOffset || 0);
    const now = new Date(Date.now() + serverOffset);
    clock.dateTime = now.toISOString();
    clock.textContent = new Intl.DateTimeFormat('en-PH', {
        timeZone: 'Asia/Manila', weekday: 'short', month: 'short', day: 'numeric',
        hour: 'numeric', minute: '2-digit', second: '2-digit', hour12: true
    }).format(now);
}

let lastObservedChangeVersion = <?php echo json_encode($liveChangeVersion); ?>;
let hasPendingPageRefresh = false;
let liveRefreshBanner = null;
let isRefreshingPageData = false;
window.bhmssLoadedScriptUrls = window.bhmssLoadedScriptUrls || new Set(Array.from(document.scripts).map((script) => script.src).filter(Boolean));

function pageHasUnsavedChanges() {
    return !!document.querySelector('form[data-live-dirty="true"]')
        || !!document.querySelector('.modal.show')
        || !!document.querySelector('[contenteditable="true"][data-live-dirty="true"]');
}

function showLiveRefreshBanner(message, allowManualRefresh) {
    if (!liveRefreshBanner) {
        liveRefreshBanner = document.createElement('div');
        liveRefreshBanner.className = 'alert alert-info live-update-banner d-flex align-items-center justify-content-between gap-3 mb-0';
        liveRefreshBanner.setAttribute('role', 'status');
        liveRefreshBanner.setAttribute('aria-live', 'polite');
        const text = document.createElement('span');
        text.className = 'live-update-text';
        liveRefreshBanner.appendChild(text);
        const refreshButton = document.createElement('button');
        refreshButton.type = 'button';
        refreshButton.className = 'btn btn-sm btn-primary flex-shrink-0';
        refreshButton.textContent = 'Update data now';
        refreshButton.addEventListener('click', refreshPageData);
        liveRefreshBanner.appendChild(refreshButton);
        document.body.appendChild(liveRefreshBanner);
    }
    liveRefreshBanner.querySelector('.live-update-text').textContent = message;
    liveRefreshBanner.querySelector('button').hidden = !allowManualRefresh;
}

function refreshPageWhenSafe() {
    if (!hasPendingPageRefresh) return;
    if (pageHasUnsavedChanges()) {
        showLiveRefreshBanner('Updates are available. Finish or reset your current form to update safely.', true);
        return;
    }
    showLiveRefreshBanner('Updates detected. Updating this page’s data…', false);
    window.setTimeout(refreshPageData, 350);
}

async function executeRefreshedPageScripts(scripts) {
    for (const original of scripts) {
        if (original.textContent.includes('const REFRESH_INTERVAL')) continue;
        if (original.src) {
            const source = original.src;
            if (window.bhmssLoadedScriptUrls.has(source) || (window.L && /leaflet\.js(?:$|\?)/.test(source))) continue;
            await new Promise((resolve) => {
                const script = document.createElement('script');
                Array.from(original.attributes).forEach((attribute) => script.setAttribute(attribute.name, attribute.value));
                script.onload = resolve;
                script.onerror = resolve;
                document.body.appendChild(script);
                window.bhmssLoadedScriptUrls.add(source);
            });
            continue;
        }

        const script = document.createElement('script');
        Array.from(original.attributes).forEach((attribute) => script.setAttribute(attribute.name, attribute.value));
        script.textContent = original.textContent;
        document.body.appendChild(script);
        script.remove();
    }
}

async function refreshPageData() {
    if (!hasPendingPageRefresh || isRefreshingPageData) return;
    if (pageHasUnsavedChanges()) {
        showLiveRefreshBanner('Updates are available. Finish or reset your current form to update safely.', true);
        return;
    }

    isRefreshingPageData = true;
    showLiveRefreshBanner('Loading the latest data…', false);
    try {
        const response = await fetch(window.location.href, {
            cache: 'no-store',
            credentials: 'same-origin',
            headers: { 'Accept': 'text/html', 'X-Requested-With': 'XMLHttpRequest' }
        });
        if (!response.ok) throw new Error('Page data request failed');

        const parsedPage = new DOMParser().parseFromString(await response.text(), 'text/html');
        const currentContent = document.querySelector('.page-content');
        const incomingContent = parsedPage.querySelector('.page-content');
        const currentNotificationCenter = document.getElementById('notificationCenter');
        const incomingNotificationCenter = parsedPage.getElementById('notificationCenter');
        if (!currentContent || !incomingContent || !currentNotificationCenter || !incomingNotificationCenter) {
            window.location.assign(window.location.href);
            return;
        }
        if (pageHasUnsavedChanges()) {
            refreshPageWhenSafe();
            return;
        }

        const pageScripts = Array.from(incomingContent.querySelectorAll('script'));
        pageScripts.forEach((script) => script.remove());

        document.querySelectorAll('.modal[data-live-page-modal="true"]').forEach((modal) => modal.remove());
        document.querySelectorAll('.modal[id^="notificationDetail"]').forEach((modal) => modal.remove());

        currentContent.replaceChildren(...Array.from(incomingContent.childNodes));
        currentContent.dataset.changeVersion = incomingContent.dataset.changeVersion || lastObservedChangeVersion;
        currentNotificationCenter.replaceWith(incomingNotificationCenter);
        window.attachBhmssModals(currentContent);
        window.attachBhmssModals(incomingNotificationCenter);
        await executeRefreshedPageScripts(pageScripts);

        document.querySelectorAll('[data-bs-toggle="tooltip"]').forEach((element) => {
            bootstrap.Tooltip.getOrCreateInstance(element);
        });

        lastObservedChangeVersion = String(currentContent.dataset.changeVersion || lastObservedChangeVersion);
        hasPendingPageRefresh = false;
        if (liveRefreshBanner) liveRefreshBanner.remove();
        liveRefreshBanner = null;
        refreshDashboardStats();
        refreshNotifications();
    } catch (error) {
        showLiveRefreshBanner('Could not update this data right now. We’ll retry automatically.', true);
    } finally {
        isRefreshingPageData = false;
    }
}

async function checkForLiveChanges() {
    if (document.visibilityState !== 'visible' || !navigator.onLine) return;
    try {
        const response = await fetch('<?php echo BASE_URL; ?>/index.php?page=api/change-version', {
            cache: 'no-store',
            credentials: 'same-origin',
            headers: { 'Accept': 'application/json' }
        });
        if (!response.ok) return;
        const data = await response.json();
        if (data.version !== undefined && String(data.version) !== String(lastObservedChangeVersion)) {
            lastObservedChangeVersion = String(data.version);
            hasPendingPageRefresh = true;
            refreshPageWhenSafe();
        }
    } catch (error) {
        // Keep the current page usable when the network or live-update endpoint is unavailable.
    }
}

function refreshDashboardStats() {
    const userRole = '<?php echo $userRole; ?>';
    let apiUrl = '';
    
    if (userRole === 'admin') {
        apiUrl = '<?php echo BASE_URL; ?>/index.php?page=api/admin-stats';
    } else if (userRole === 'owner') {
        apiUrl = '<?php echo BASE_URL; ?>/index.php?page=api/owner-stats';
    } else if (userRole === 'student') {
        apiUrl = '<?php echo BASE_URL; ?>/index.php?page=api/student-stats';
    }
    
    if (apiUrl) {
        fetch(apiUrl)
            .then(response => response.json())
            .then(data => {
                if (data && !data.error) {
                    updateDashboardUI(data, userRole);
                }
            })
            .catch(() => {});
    }
}

function updateDashboardUI(data, userRole) {
    document.querySelectorAll('[data-stat-key]').forEach(function(element) {
        const key = element.dataset.statKey;
        if (Object.prototype.hasOwnProperty.call(data, key)) {
            const value = Number(data[key]);
            element.textContent = element.dataset.statFormat === 'currency'
                ? new Intl.NumberFormat('en-PH', { style: 'currency', currency: 'PHP', maximumFractionDigits: 2 }).format(Number.isFinite(value) ? value : 0)
                : data[key];
        }
    });
}

function refreshNotifications() {
    fetch('<?php echo BASE_URL; ?>/index.php?page=api/notifications')
        .then(response => response.json())
        .then(data => {
            if (data && !data.error) {
                const badge = document.querySelector('.notification-badge');
                if (badge) {
                    if (data.count > 0) {
                        badge.textContent = data.count > 9 ? '9+' : data.count;
                        badge.style.display = 'flex';
                    } else {
                        badge.style.display = 'none';
                    }
                }
            }
        })
        .catch(() => {});
}

document.addEventListener('DOMContentLoaded', function() {
    const liveClock = document.getElementById('liveClock');
    if (liveClock) {
        liveClock.dataset.serverOffset = String(<?php echo $liveServerTimeMs; ?> - Date.now());
        updateLiveClock();
        window.setInterval(updateLiveClock, 1000);
    }

    document.addEventListener('input', function(event) {
        const form = event.target.closest('form');
        if (form) form.dataset.liveDirty = 'true';
    }, true);
    document.addEventListener('change', function(event) {
        const form = event.target.closest('form');
        if (form) form.dataset.liveDirty = 'true';
    }, true);
    document.addEventListener('reset', function(event) {
        const form = event.target;
        window.setTimeout(function() {
            delete form.dataset.liveDirty;
            refreshPageWhenSafe();
        }, 0);
    }, true);
    document.addEventListener('hidden.bs.modal', refreshPageWhenSafe);

    const currentRoute = <?php echo json_encode($currentRoute); ?>;
    document.querySelectorAll('#appSidebar .nav-link[href]').forEach(function(link) {
        try {
            const linkPath = new URL(link.href, window.location.href).pathname.replace(/\/$/, '');
            if (currentRoute && linkPath.endsWith('/' + currentRoute)) {
                link.classList.add('active');
                link.setAttribute('aria-current', 'page');
            }
        } catch (error) {}
    });

    const sidebar = document.getElementById('appSidebar');
    const sidebarToggle = document.getElementById('sidebarToggle');
    if (sidebar && sidebarToggle) {
        sidebarToggle.addEventListener('click', function() {
            const isOpen = sidebar.classList.toggle('mobile-open');
            sidebarToggle.setAttribute('aria-expanded', String(isOpen));
            sidebarToggle.setAttribute('aria-label', isOpen ? 'Close navigation menu' : 'Open navigation menu');
        });
        sidebar.querySelectorAll('a.nav-link').forEach(function(link) {
            link.addEventListener('click', function() {
                sidebar.classList.remove('mobile-open');
                sidebarToggle.setAttribute('aria-expanded', 'false');
            });
        });
    }
    refreshDashboardStats();
    refreshNotifications();
    checkForLiveChanges();
    setInterval(refreshDashboardStats, REFRESH_INTERVAL);
    setInterval(refreshNotifications, REFRESH_INTERVAL);
    setInterval(checkForLiveChanges, CHANGE_POLL_INTERVAL);
});
</script>
