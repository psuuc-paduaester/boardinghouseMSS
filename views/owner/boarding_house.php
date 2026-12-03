<?php echo displayMessage(); ?>

<div class="row mb-4">
    <div class="col-12 d-flex justify-content-between align-items-center">
        <h4 class="font-heading mb-0">My Boarding House</h4>
        <?php if ($boarding_house): ?>
        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#editBhModal">
            <i class="bi bi-pencil me-2"></i>Edit Details
        </button>
        <?php endif; ?>
    </div>
</div>

<?php if (!$boarding_house): ?>
<div class="card">
    <div class="card-body text-center py-5">
        <i class="bi bi-house display-1 text-muted"></i>
        <h5 class="mt-3">No Boarding House Registered</h5>
        <p class="text-muted">Register your boarding house to start receiving tenants.</p>
        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#registerBhModal">
            <i class="bi bi-plus me-2"></i>Register Boarding House
        </button>
    </div>
</div>
<?php else: ?>

<div class="card mb-4">
    <div class="card-header bg-white d-flex justify-content-between align-items-center">
        <h5 class="mb-0"><?php echo htmlspecialchars($boarding_house['name']); ?></h5>
        <?php echo getStatusBadge($boarding_house['accreditation_status']); ?>
    </div>
    <div class="card-body">
        <div class="row">
            <div class="col-md-6">
                <p><strong>Address:</strong> <?php echo htmlspecialchars($boarding_house['address'] ?? 'Not specified'); ?></p>
                <p><strong>Barangay:</strong> <?php echo htmlspecialchars($boarding_house['barangay'] ?? 'Not specified'); ?></p>
                <p><strong>Description:</strong> <?php echo htmlspecialchars($boarding_house['description'] ?? 'No description'); ?></p>
                <?php if (!empty($boarding_house['distance_from_campus'])): ?>
                <p><strong>Distance from Campus:</strong> <?php echo number_format($boarding_house['distance_from_campus'], 1); ?> km</p>
                <?php endif; ?>
            </div>
            <div class="col-md-6">
                <p><strong>Single Room:</strong> <?php echo formatCurrency($boarding_house['rental_single'] ?? 0); ?></p>
                <p><strong>Double Room:</strong> <?php echo formatCurrency($boarding_house['rental_double'] ?? 0); ?></p>
                <p><strong>Triple Room:</strong> <?php echo formatCurrency($boarding_house['rental_triple'] ?? 0); ?></p>
                <p><strong>Contact Person:</strong> <?php echo htmlspecialchars($boarding_house['contact_person'] ?? 'Not specified'); ?></p>
                <p><strong>Contact Phone:</strong> <?php echo htmlspecialchars($boarding_house['contact_phone'] ?? 'Not specified'); ?></p>
            </div>
        </div>
    </div>
</div>

<!-- Boarding House Stats -->
<div class="row">
    <div class="col-md-4 mb-3">
        <div class="card h-100">
            <div class="card-body text-center">
                <i class="bi bi-door-open display-4 text-primary"></i>
                <h5 class="mt-2">Total Rooms</h5>
                <h3><?php echo isset($room_count) ? intval($room_count) : 0; ?></h3>
            </div>
        </div>
    </div>
    <div class="col-md-4 mb-3">
        <div class="card h-100">
            <div class="card-body text-center">
                <i class="bi bi-people display-4 text-success"></i>
                <h5 class="mt-2">Current Tenants</h5>
                <h3><?php echo isset($tenant_count) ? intval($tenant_count) : 0; ?></h3>
            </div>
        </div>
    </div>
    <div class="col-md-4 mb-3">
        <div class="card h-100">
            <div class="card-body text-center">
                <i class="bi bi-cash-stack display-4 text-warning"></i>
                <h5 class="mt-2">Pending Payments</h5>
                <h3><?php echo isset($pending_payments) ? intval($pending_payments) : 0; ?></h3>
            </div>
        </div>
    </div>
</div>

<?php endif; ?>

<!-- Register Boarding House Modal -->
<div class="modal fade" id="registerBhModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <form method="POST" action="<?php echo BASE_URL; ?>/index.php?page=owner/boarding-house">
                <input type="hidden" name="form_action" value="save_boarding_house">
                <input type="hidden" name="csrf_token" value="<?php echo generateCSRFToken(); ?>">
                <div class="modal-header">
                    <h5 class="modal-title">Register Boarding House</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Boarding House Name</label>
                            <input type="text" class="form-control" name="name" required placeholder="e.g., Santos Boarding House">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Barangay</label>
                            <input type="text" class="form-control" name="barangay" required placeholder="e.g., San Juan">
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Full Address</label>
                        <textarea class="form-control" name="address" rows="2" required placeholder="Complete address"></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Description</label>
                        <textarea class="form-control" name="description" rows="3" placeholder="Describe your boarding house"></textarea>
                    </div>
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Single Room Price (PHP)</label>
                            <input type="number" class="form-control" name="rental_single" min="0.01" step="0.01" value="<?php echo escape(getSystemSetting('default_rental_single', DEFAULT_RENTAL_SINGLE)); ?>" required>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Double Room Price (PHP)</label>
                            <input type="number" class="form-control" name="rental_double" min="0.01" step="0.01" value="<?php echo escape(getSystemSetting('default_rental_double', DEFAULT_RENTAL_DOUBLE)); ?>" required>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Triple Room Price (PHP)</label>
                            <input type="number" class="form-control" name="rental_triple" min="0.01" step="0.01" value="<?php echo escape(getSystemSetting('default_rental_triple', DEFAULT_RENTAL_TRIPLE)); ?>" required>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Contact Person</label>
                            <input type="text" class="form-control" name="contact_person" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Contact Phone</label>
                            <input type="text" class="form-control" name="contact_phone" required placeholder="e.g., 09123456789">
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Submit for Accreditation</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Edit Boarding House Modal -->
<?php if ($boarding_house): ?>
<div class="modal fade" id="editBhModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <form method="POST" action="<?php echo BASE_URL; ?>/index.php?page=owner/boarding-house">
                <input type="hidden" name="form_action" value="save_boarding_house">
                <input type="hidden" name="csrf_token" value="<?php echo generateCSRFToken(); ?>">
                <div class="modal-header">
                    <h5 class="modal-title">Edit Boarding House</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Boarding House Name</label>
                            <input type="text" class="form-control" name="name" value="<?php echo htmlspecialchars($boarding_house['name'] ?? ''); ?>" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Barangay</label>
                            <input type="text" class="form-control" name="barangay" value="<?php echo htmlspecialchars($boarding_house['barangay'] ?? ''); ?>" required>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Full Address</label>
                        <textarea class="form-control" name="address" rows="2" required><?php echo htmlspecialchars($boarding_house['address'] ?? ''); ?></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Description</label>
                        <textarea class="form-control" name="description" rows="3"><?php echo htmlspecialchars($boarding_house['description'] ?? ''); ?></textarea>
                    </div>
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Single Room Price (PHP)</label>
                            <input type="number" class="form-control" name="rental_single" value="<?php echo floatval($boarding_house['rental_single'] ?? 1500); ?>" required>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Double Room Price (PHP)</label>
                            <input type="number" class="form-control" name="rental_double" value="<?php echo floatval($boarding_house['rental_double'] ?? 2500); ?>" required>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Triple Room Price (PHP)</label>
                            <input type="number" class="form-control" name="rental_triple" value="<?php echo floatval($boarding_house['rental_triple'] ?? 3500); ?>" required>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Contact Person</label>
                            <input type="text" class="form-control" name="contact_person" value="<?php echo htmlspecialchars($boarding_house['contact_person'] ?? ''); ?>" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Contact Phone</label>
                            <input type="text" class="form-control" name="contact_phone" value="<?php echo htmlspecialchars($boarding_house['contact_phone'] ?? ''); ?>" required>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Save Changes</button>
                </div>
            </form>
        </div>
    </div>
</div>
<?php endif; ?>
