<?php echo displayMessage(); ?>

<div class="row mb-4">
    <div class="col-12">
        <h4 class="font-heading">Reports</h4>
        <p class="text-muted">Generate and view system reports</p>
    </div>
</div>

<div class="row">
    <div class="col-md-6 col-lg-4 mb-4">
        <div class="card h-100">
            <div class="card-body text-center">
                <div class="stat-icon bg-primary bg-opacity-10 text-primary mx-auto mb-3" style="width: 60px; height: 60px; border-radius: 12px; display: flex; align-items: center; justify-content: center;">
                    <i class="bi bi-people fs-3"></i>
                </div>
                <h5>Student Report</h5>
                <p class="text-muted small">View all registered students and their details</p>
                <a href="<?php echo BASE_URL; ?>/index.php?page=admin/report&amp;type=students" class="btn btn-outline-primary btn-sm">
                    <i class="bi bi-download me-1"></i>Generate
                </a>
            </div>
        </div>
    </div>
    
    <div class="col-md-6 col-lg-4 mb-4">
        <div class="card h-100">
            <div class="card-body text-center">
                <div class="stat-icon bg-success bg-opacity-10 text-success mx-auto mb-3" style="width: 60px; height: 60px; border-radius: 12px; display: flex; align-items: center; justify-content: center;">
                    <i class="bi bi-house fs-3"></i>
                </div>
                <h5>Boarding House Report</h5>
                <p class="text-muted small">View all boarding houses and their status</p>
                <a href="<?php echo BASE_URL; ?>/index.php?page=admin/report&amp;type=boarding_houses" class="btn btn-outline-success btn-sm">
                    <i class="bi bi-download me-1"></i>Generate
                </a>
            </div>
        </div>
    </div>
    
    <div class="col-md-6 col-lg-4 mb-4">
        <div class="card h-100">
            <div class="card-body text-center">
                <div class="stat-icon bg-warning bg-opacity-10 text-warning mx-auto mb-3" style="width: 60px; height: 60px; border-radius: 12px; display: flex; align-items: center; justify-content: center;">
                    <i class="bi bi-calendar-check fs-3"></i>
                </div>
                <h5>Reservation Report</h5>
                <p class="text-muted small">View all reservations and their status</p>
                <a href="<?php echo BASE_URL; ?>/index.php?page=admin/report&amp;type=reservations" class="btn btn-outline-warning btn-sm">
                    <i class="bi bi-download me-1"></i>Generate
                </a>
            </div>
        </div>
    </div>
    
    <div class="col-md-6 col-lg-4 mb-4">
        <div class="card h-100">
            <div class="card-body text-center">
                <div class="stat-icon bg-info bg-opacity-10 text-info mx-auto mb-3" style="width: 60px; height: 60px; border-radius: 12px; display: flex; align-items: center; justify-content: center;">
                    <i class="bi bi-currency-dollar fs-3"></i>
                </div>
                <h5>Payment Report</h5>
                <p class="text-muted small">View all payments and financial summary</p>
                <a href="<?php echo BASE_URL; ?>/index.php?page=admin/report&amp;type=payments" class="btn btn-outline-info btn-sm">
                    <i class="bi bi-download me-1"></i>Generate
                </a>
            </div>
        </div>
    </div>
    
    <div class="col-md-6 col-lg-4 mb-4">
        <div class="card h-100">
            <div class="card-body text-center">
                <div class="stat-icon bg-secondary bg-opacity-10 text-secondary mx-auto mb-3" style="width: 60px; height: 60px; border-radius: 12px; display: flex; align-items: center; justify-content: center;">
                    <i class="bi bi-bar-chart fs-3"></i>
                </div>
                <h5>Occupancy Report</h5>
                <p class="text-muted small">View boarding house occupancy rates</p>
                <a href="<?php echo BASE_URL; ?>/index.php?page=admin/report&amp;type=occupancy" class="btn btn-outline-secondary btn-sm">
                    <i class="bi bi-download me-1"></i>Generate
                </a>
            </div>
        </div>
    </div>
    
    <div class="col-md-6 col-lg-4 mb-4">
        <div class="card h-100">
            <div class="card-body text-center">
                <div class="stat-icon bg-danger bg-opacity-10 text-danger mx-auto mb-3" style="width: 60px; height: 60px; border-radius: 12px; display: flex; align-items: center; justify-content: center;">
                    <i class="bi bi-journal-text fs-3"></i>
                </div>
                <h5>Activity Logs</h5>
                <p class="text-muted small">View system activity and audit logs</p>
                <a href="<?php echo BASE_URL; ?>/admin/logs" class="btn btn-outline-danger btn-sm">
                    <i class="bi bi-eye me-1"></i>View
                </a>
            </div>
        </div>
    </div>
</div>
