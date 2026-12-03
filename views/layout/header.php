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
        
        h1, h2, h3, h4, h5, h6, .font-heading {
            font-family: 'Poppins', sans-serif;
        }
        
        .sidebar {
            min-height: 100vh;
            background: linear-gradient(180deg, var(--primary) 0%, var(--primary-dark) 100%);
            box-shadow: 2px 0 10px rgba(0,0,0,0.1);
        }
        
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
    </style>
</head>
<body>
    <div class="container-fluid">
        <div class="row">
            <?php 
            $userRole = $_SESSION['user_role'] ?? '';
            $userProfile = getUserProfile();
            ?>
            <!-- Sidebar -->
            <div class="col-md-3 col-lg-2 sidebar p-3">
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
                <div class="bg-white py-3 px-4 d-flex justify-content-between align-items-center shadow-sm">
                    <h5 class="mb-0 font-heading"><?php echo $title ?? 'Dashboard'; ?></h5>
                    
                    <div class="d-flex align-items-center gap-3">
                        <!-- Notifications -->
                        <div class="dropdown">
                            <a class="position-relative text-dark" href="#" role="button" data-bs-toggle="dropdown">
                                <i class="bi bi-bell fs-5"></i>
                                <?php $notifCount = getUnreadNotificationsCount(); ?>
                                <?php if ($notifCount > 0): ?>
                                <span class="notification-badge"><?php echo $notifCount; ?></span>
                                <?php endif; ?>
                            </a>
                            <div class="dropdown-menu dropdown-menu-end" style="width: 300px;">
                                <div class="p-2 border-bottom">
                                    <strong>Notifications</strong>
                                </div>
                                <div style="max-height: 300px; overflow-y: auto;">
                                    <?php $notifications = getNotifications(5); ?>
                                    <?php if (empty($notifications)): ?>
                                    <div class="p-3 text-center text-muted">No notifications</div>
                                    <?php else: ?>
                                    <?php foreach ($notifications as $notif): ?>
                                    <div class="dropdown-item text-wrap">
                                        <small class="text-muted"><?php echo timeAgo($notif['created_at']); ?></small>
                                        <div><?php echo escape($notif['title']); ?></div>
                                        <small class="text-muted"><?php echo escape(mb_substr((string)$notif['message'], 0, 50)); ?><?php echo mb_strlen((string)$notif['message']) > 50 ? '…' : ''; ?></small>
                                    </div>
                                    <?php endforeach; ?>
                                    <?php endif; ?>
                                </div>
                            </div>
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
                                <span class="d-none d-md-inline">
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
                <div class="p-4">
                
<!-- Real-time Auto-Refresh JavaScript -->
<script>
const REFRESH_INTERVAL = 30000; // 30 seconds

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
    const mappings = {
        'admin': {
            'total_students': '.stat-card:has(h6:contains("Total Students")) h3',
            'total_boarding_houses': '.stat-card:has(h6:contains("Accredited")) h3',
            'pending_accreditations': '.stat-card:has(h6:contains("Pending")) h3',
            'active_reservations': '.stat-card:has(h6:contains("Active Tenants")) h3',
            'total_reservations': '.stat-card:has(h6:contains("Total Reservations")) h3',
            'pending_reservations': '.stat-card:has(h6:contains("Pending Reservations")) h3',
            'total_payments': '.stat-card:has(h6:contains("Total Payments")) h3',
            'overdue_payments': '.stat-card:has(h6:contains("Overdue")) h3'
        }
    };
    
    if (mappings[userRole]) {
        // Update stats using the h3 elements directly
        const statCards = document.querySelectorAll('.stat-card h3');
        if (userRole === 'admin' && statCards.length >= 8) {
            if (data.total_students !== undefined) statCards[0].textContent = data.total_students;
            if (data.total_boarding_houses !== undefined) statCards[1].textContent = data.total_boarding_houses;
            if (data.pending_accreditations !== undefined) statCards[2].textContent = data.pending_accreditations;
            if (data.active_reservations !== undefined) statCards[3].textContent = data.active_reservations;
            if (data.total_reservations !== undefined) statCards[4].textContent = data.total_reservations;
            if (data.pending_reservations !== undefined) statCards[5].textContent = data.pending_reservations;
            if (data.total_payments !== undefined) statCards[6].textContent = data.total_payments;
            if (data.overdue_payments !== undefined) statCards[7].textContent = data.overdue_payments;
        }
    }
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
    refreshDashboardStats();
    refreshNotifications();
    setInterval(refreshDashboardStats, REFRESH_INTERVAL);
    setInterval(refreshNotifications, REFRESH_INTERVAL);
});
</script>
