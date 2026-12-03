<?php echo displayMessage(); ?>

<div class="row mb-4">
    <div class="col-12">
        <h4 class="font-heading">Dashboard Overview</h4>
        <p class="text-muted">Welcome back, Administrator!</p>
    </div>
</div>

<!-- Stats Cards -->
<div class="row mb-4">
    <div class="col-md-6 col-lg-3 mb-3">
        <div class="card stat-card h-100">
            <div class="card-body d-flex align-items-center">
                <div class="stat-icon bg-primary bg-opacity-10 text-primary me-3">
                    <i class="bi bi-people"></i>
                </div>
                <div>
                    <h6 class="text-muted mb-1">Total Students</h6>
                    <h3 class="mb-0" data-stat-key="total_students"><?php echo $stats['total_students']; ?></h3>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-6 col-lg-3 mb-3">
        <div class="card stat-card h-100">
            <div class="card-body d-flex align-items-center">
                <div class="stat-icon bg-success bg-opacity-10 text-success me-3">
                    <i class="bi bi-house-check"></i>
                </div>
                <div>
                    <h6 class="text-muted mb-1">Accredited Houses</h6>
                    <h3 class="mb-0" data-stat-key="total_boarding_houses"><?php echo $stats['total_boarding_houses']; ?></h3>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-6 col-lg-3 mb-3">
        <div class="card stat-card h-100">
            <div class="card-body d-flex align-items-center">
                <div class="stat-icon bg-warning bg-opacity-10 text-warning me-3">
                    <i class="bi bi-hourglass-split"></i>
                </div>
                <div>
                    <h6 class="text-muted mb-1">Pending Approvals</h6>
                    <h3 class="mb-0" data-stat-key="pending_accreditations"><?php echo $stats['pending_accreditations']; ?></h3>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-6 col-lg-3 mb-3">
        <div class="card stat-card h-100">
            <div class="card-body d-flex align-items-center">
                <div class="stat-icon bg-info bg-opacity-10 text-info me-3">
                    <i class="bi bi-person-check"></i>
                </div>
                <div>
                    <h6 class="text-muted mb-1">Active Tenants</h6>
                    <h3 class="mb-0" data-stat-key="active_reservations"><?php echo $stats['active_reservations']; ?></h3>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Second Row -->
<div class="row mb-4">
    <div class="col-md-6 col-lg-3 mb-3">
        <div class="card stat-card h-100">
            <div class="card-body d-flex align-items-center">
                <div class="stat-icon bg-secondary bg-opacity-10 text-secondary me-3">
                    <i class="bi bi-calendar-check"></i>
                </div>
                <div>
                    <h6 class="text-muted mb-1">Total Reservations</h6>
                    <h3 class="mb-0" data-stat-key="total_reservations"><?php echo $stats['total_reservations']; ?></h3>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-6 col-lg-3 mb-3">
        <div class="card stat-card h-100">
            <div class="card-body d-flex align-items-center">
                <div class="stat-icon bg-primary bg-opacity-10 text-primary me-3">
                    <i class="bi bi-clock-history"></i>
                </div>
                <div>
                    <h6 class="text-muted mb-1">Pending Reservations</h6>
                    <h3 class="mb-0" data-stat-key="pending_reservations"><?php echo $stats['pending_reservations']; ?></h3>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-6 col-lg-3 mb-3">
        <div class="card stat-card h-100">
            <div class="card-body d-flex align-items-center">
                <div class="stat-icon bg-success bg-opacity-10 text-success me-3">
                    <i class="bi bi-cash-stack"></i>
                </div>
                <div>
                    <h6 class="text-muted mb-1">Total Payments</h6>
                    <h3 class="mb-0" data-stat-key="total_payments"><?php echo $stats['total_payments']; ?></h3>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-6 col-lg-3 mb-3">
        <div class="card stat-card h-100">
            <div class="card-body d-flex align-items-center">
                <div class="stat-icon bg-danger bg-opacity-10 text-danger me-3">
                    <i class="bi bi-exclamation-triangle"></i>
                </div>
                <div>
                    <h6 class="text-muted mb-1">Overdue Payments</h6>
                    <h3 class="mb-0" data-stat-key="overdue_payments"><?php echo $stats['overdue_payments']; ?></h3>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Recent Activities -->
<div class="row">
    <div class="col-lg-8 mb-4">
        <div class="card">
            <div class="card-header bg-white py-3">
                <h5 class="mb-0 font-heading"><i class="bi bi-clock-history me-2"></i>Recent Activities</h5>
            </div>
            <div class="card-body">
                <?php if (empty($recent_activities)): ?>
                <p class="text-muted text-center py-4">No recent activities</p>
                <?php else: ?>
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead>
                            <tr>
                                <th>User</th>
                                <th>Action</th>
                                <th>Description</th>
                                <th>Time</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($recent_activities as $activity): ?>
                            <tr>
                                <td><?php echo $activity['user_email'] ?? 'System'; ?></td>
                                <td><?php echo ucfirst($activity['action'] ?? ''); ?></td>
                                <td><?php echo $activity['description'] ?? '-'; ?></td>
                                <td><small class="text-muted"><?php echo timeAgo($activity['created_at']); ?></small></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
    
    <div class="col-lg-4 mb-4">
        <div class="card">
            <div class="card-header bg-white py-3">
                <h5 class="mb-0 font-heading"><i class="bi bi-pie-chart me-2"></i>Quick Actions</h5>
            </div>
            <div class="card-body">
                <div class="d-grid gap-2">
                    <a href="<?php echo BASE_URL; ?>/admin/boarding-houses" class="btn btn-outline-primary">
                        <i class="bi bi-house me-2"></i>Manage Boarding Houses
                    </a>
                    <a href="<?php echo BASE_URL; ?>/admin/students" class="btn btn-outline-success">
                        <i class="bi bi-people me-2"></i>Manage Students
                    </a>
                    <a href="<?php echo BASE_URL; ?>/admin/emergency" class="btn btn-outline-danger">
                        <i class="bi bi-broadcast me-2"></i>Send Emergency Alert
                    </a>
                    <a href="<?php echo BASE_URL; ?>/admin/reports" class="btn btn-outline-info">
                        <i class="bi bi-file-earmark-bar-graph me-2"></i>Generate Reports
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
