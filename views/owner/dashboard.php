<?php echo displayMessage(); ?>

<div class="row mb-4">
    <div class="col-12">
        <h4 class="font-heading">Owner Dashboard</h4>
        <p class="text-muted">Welcome, <?php echo $owner['first_name']; ?>!</p>
    </div>
</div>

<?php if (!$boarding_house): ?>
<div class="row mb-4">
    <div class="col-12">
        <div class="alert alert-warning">
            <h5><i class="bi bi-exclamation-triangle me-2"></i>Setup Required</h5>
            <p>You need to register your boarding house to start receiving tenants.</p>
            <a href="<?php echo BASE_URL; ?>/owner/boarding-house" class="btn btn-primary">Register Boarding House</a>
        </div>
    </div>
</div>
<?php else: ?>

<!-- Stats Cards -->
<div class="row mb-4">
    <div class="col-md-6 col-lg-3 mb-3">
        <div class="card stat-card h-100">
            <div class="card-body d-flex align-items-center">
                <div class="stat-icon bg-warning bg-opacity-10 text-warning me-3">
                    <i class="bi bi-hourglass-split"></i>
                </div>
                <div>
                    <h6 class="text-muted mb-1">Pending Requests</h6>
                    <h3 class="mb-0" data-stat-key="pending_reservations"><?php echo $stats['pending_reservations']; ?></h3>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-6 col-lg-3 mb-3">
        <div class="card stat-card h-100">
            <div class="card-body d-flex align-items-center">
                <div class="stat-icon bg-success bg-opacity-10 text-success me-3">
                    <i class="bi bi-people"></i>
                </div>
                <div>
                    <h6 class="text-muted mb-1">Room Occupancy</h6>
                    <h3 class="mb-0">
                        <span data-stat-key="active_tenants"><?php echo $stats['active_tenants']; ?></span> /
                        <span data-stat-key="total_capacity"><?php echo $stats['total_capacity']; ?></span>
                    </h3>
                    <small class="text-muted"><span data-stat-key="occupancy_rate"><?php echo $stats['occupancy_rate']; ?></span>% of capacity</small>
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
                    <h6 class="text-muted mb-1">Monthly Revenue</h6>
                    <h3 class="mb-0" data-stat-key="monthly_revenue" data-stat-format="currency"><?php echo formatCurrency($stats['monthly_revenue']); ?></h3>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-6 col-lg-3 mb-3">
        <div class="card stat-card h-100">
            <div class="card-body d-flex align-items-center">
                <div class="stat-icon bg-primary bg-opacity-10 text-primary me-3">
                    <i class="bi bi-house"></i>
                </div>
                <div>
                    <h6 class="text-muted mb-1">Status</h6>
                    <h3 class="mb-0"><?php echo getStatusBadge($boarding_house['accreditation_status']); ?></h3>
                </div>
            </div>
        </div>
    </div>
</div>

<?php endif; ?>

<!-- Quick Actions -->
<div class="row">
    <div class="col-lg-4 mb-4">
        <div class="card h-100">
            <div class="card-header bg-white py-3">
                <h5 class="mb-0 font-heading"><i class="bi bi-lightning me-2"></i>Quick Actions</h5>
            </div>
            <div class="card-body">
                <div class="d-grid gap-2">
                    <a href="<?php echo BASE_URL; ?>/owner/boarding-house" class="btn btn-outline-primary">
                        <i class="bi bi-house me-2"></i>Manage Boarding House
                    </a>
                    <a href="<?php echo BASE_URL; ?>/owner/rooms" class="btn btn-outline-success">
                        <i class="bi bi-door-open me-2"></i>Manage Rooms
                    </a>
                    <a href="<?php echo BASE_URL; ?>/owner/reservations" class="btn btn-outline-warning">
                        <i class="bi bi-calendar-check me-2"></i>Reservations
                    </a>
                    <a href="<?php echo BASE_URL; ?>/owner/payments" class="btn btn-outline-info">
                        <i class="bi bi-currency-dollar me-2"></i>Payments
                    </a>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-lg-8 mb-4">
        <div class="card h-100">
            <div class="card-header bg-white py-3">
                <h5 class="mb-0 font-heading"><i class="bi bi-info-circle me-2"></i>Boarding House Info</h5>
            </div>
            <div class="card-body">
                <?php if (!$boarding_house): ?>
                <p class="text-muted text-center py-4">No boarding house registered yet.</p>
                <?php else: ?>
                <div class="row">
                    <div class="col-md-6">
                        <p><strong>Name:</strong> <?php echo $boarding_house['name']; ?></p>
                        <p><strong>Address:</strong> <?php echo $boarding_house['address']; ?></p>
                        <p><strong>Status:</strong> <?php echo getStatusBadge($boarding_house['accreditation_status']); ?></p>
                    </div>
                    <div class="col-md-6">
                        <p><strong>Single Room:</strong> <?php echo formatCurrency($boarding_house['rental_single']); ?></p>
                        <p><strong>Double Room:</strong> <?php echo formatCurrency($boarding_house['rental_double']); ?></p>
                        <p><strong>Triple Room:</strong> <?php echo formatCurrency($boarding_house['rental_triple']); ?></p>
                    </div>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
