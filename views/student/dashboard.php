<?php echo displayMessage(); ?>

<div class="row mb-4">
    <div class="col-12">
        <h4 class="font-heading">Student Dashboard</h4>
        <p class="text-muted">Welcome, <?php echo $student['first_name']; ?>!</p>
    </div>
</div>

<!-- Stats Cards -->
<div class="row mb-4">
    <div class="col-md-6 col-lg-3 mb-3">
        <div class="card stat-card h-100">
            <div class="card-body d-flex align-items-center">
                <div class="stat-icon bg-primary bg-opacity-10 text-primary me-3">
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
                <div class="stat-icon bg-success bg-opacity-10 text-success me-3">
                    <i class="bi bi-check-circle"></i>
                </div>
                <div>
                    <h6 class="text-muted mb-1">Active Reservations</h6>
                    <h3 class="mb-0" data-stat-key="active_reservations"><?php echo $stats['active_reservations']; ?></h3>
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
                    <h6 class="text-muted mb-1">Pending</h6>
                    <h3 class="mb-0" data-stat-key="pending_reservations"><?php echo $stats['pending_reservations']; ?></h3>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-6 col-lg-3 mb-3">
        <div class="card stat-card h-100">
            <div class="card-body d-flex align-items-center">
                <div class="stat-icon bg-info bg-opacity-10 text-info me-3">
                    <i class="bi bi-cash-stack"></i>
                </div>
                <div>
                    <h6 class="text-muted mb-1">Balance Due</h6>
                    <h3 class="mb-0" data-stat-key="balance" data-stat-format="currency"><?php echo formatCurrency($stats['balance']); ?></h3>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Quick Actions -->
<div class="row mb-4">
    <div class="col-12">
        <div class="card">
            <div class="card-header bg-white py-3">
                <h5 class="mb-0 font-heading"><i class="bi bi-lightning me-2"></i>Quick Actions</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-4 mb-2">
                        <a href="<?php echo BASE_URL; ?>/student/search" class="btn btn-primary w-100">
                            <i class="bi bi-search me-2"></i>Search Boarding Houses
                        </a>
                    </div>
                    <div class="col-md-4 mb-2">
                        <a href="<?php echo BASE_URL; ?>/student/reservations" class="btn btn-outline-primary w-100">
                            <i class="bi bi-calendar-check me-2"></i>View Reservations
                        </a>
                    </div>
                    <div class="col-md-4 mb-2">
                        <a href="<?php echo BASE_URL; ?>/student/payments" class="btn btn-outline-success w-100">
                            <i class="bi bi-currency-dollar me-2"></i>View Payments
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Recent Reservations -->
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                <h5 class="mb-0 font-heading"><i class="bi bi-clock-history me-2"></i>Recent Reservations</h5>
                <a href="<?php echo BASE_URL; ?>/student/reservations" class="btn btn-sm btn-outline-primary">View All</a>
            </div>
            <div class="card-body">
                <?php if (empty($reservations)): ?>
                <p class="text-muted text-center py-4">No reservations yet. <a href="<?php echo BASE_URL; ?>/student/search">Search for boarding houses</a></p>
                <?php else: ?>
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead>
                            <tr>
                                <th>Boarding House</th>
                                <th>Room</th>
                                <th>Move-in Date</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($reservations as $res): ?>
                            <tr>
                                <td><?php echo $res['boarding_house_name'] ?? '-'; ?></td>
                                <td><?php echo $res['room_number'] ?? '-'; ?></td>
                                <td><?php echo formatDate($res['move_in_date']); ?></td>
                                <td><?php echo getStatusBadge($res['status']); ?></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
