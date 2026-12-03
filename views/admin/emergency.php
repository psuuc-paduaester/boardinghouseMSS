<?php echo displayMessage(); ?>

<div class="row mb-4">
    <div class="col-12">
        <h4 class="font-heading">Emergency Management</h4>
        <p class="text-muted">Manage and send emergency alerts</p>
    </div>
</div>

<div class="row">
    <div class="col-lg-6 mb-4">
        <div class="card">
            <div class="card-header bg-white py-3">
                <h5 class="mb-0 font-heading"><i class="bi bi-broadcast me-2"></i>Send Emergency Alert</h5>
            </div>
            <div class="card-body">
                <form method="POST" action="">
                    <input type="hidden" name="form_action" value="send_emergency">
                    <input type="hidden" name="csrf_token" value="<?php echo generateCSRFToken(); ?>">
                    
                    <div class="mb-3">
                        <label class="form-label">Alert Type</label>
                        <select name="target_type" class="form-select" required>
                            <option value="">Select Alert Type</option>
                            <option value="all">All Users</option>
                            <option value="student">Students Only</option>
                            <option value="owner">Boarding House Owners Only</option>
                        </select>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Priority</label>
                        <select name="priority" class="form-select" required>
                            <option value="low">Low</option>
                            <option value="medium">Medium</option>
                            <option value="high">High</option>
                            <option value="critical">Critical</option>
                        </select>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Subject</label>
                        <input type="text" name="title" class="form-control" maxlength="150" required>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Message</label>
                        <textarea name="message" class="form-control" rows="5" required></textarea>
                    </div>
                    
                    <button type="submit" class="btn btn-danger">
                        <i class="bi bi-send me-2"></i>Send Alert
                    </button>
                </form>
            </div>
        </div>
    </div>
    
    <div class="col-lg-6 mb-4">
        <div class="card">
            <div class="card-header bg-white py-3">
                <h5 class="mb-0 font-heading"><i class="bi bi-exclamation-triangle me-2"></i>Emergency Contacts</h5>
            </div>
            <div class="card-body">
                <div class="list-group">
                    <div class="list-group-item">
                        <div class="d-flex w-100 justify-content-between">
                            <h6 class="mb-1">Configured Emergency Contact</h6>
                            <span class="badge bg-danger">Campus</span>
                        </div>
                        <p class="mb-1"><?php echo escape(getSystemSetting('emergency_contact', 'Not configured')); ?></p>
                    </div>
                    <div class="list-group-item">
                        <div class="d-flex w-100 justify-content-between">
                            <h6 class="mb-1">Local Police</h6>
                            <span class="badge bg-primary">Emergency</span>
                        </div>
                        <p class="mb-1">911</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
