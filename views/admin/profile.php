<?php echo displayMessage(); ?>

<div class="row mb-4">
    <div class="col-12">
        <h4 class="font-heading">My Profile</h4>
        <p class="text-muted">Manage your admin profile</p>
    </div>
</div>

<div class="row">
    <div class="col-lg-4 mb-4">
        <div class="card">
            <div class="card-body text-center">
                <div class="user-avatar mx-auto mb-3" style="width: 100px; height: 100px; font-size: 2.5rem;">
                    A
                </div>
                <h5>Administrator</h5>
                <p class="text-muted"><?php echo $_SESSION['user_email'] ?? ''; ?></p>
                <span class="badge bg-danger">Admin</span>
            </div>
        </div>
    </div>
    
    <div class="col-lg-8 mb-4">
        <div class="card">
            <div class="card-header bg-white py-3">
                <h5 class="mb-0 font-heading">Edit Profile</h5>
            </div>
            <div class="card-body">
                <form method="POST" action="<?php echo BASE_URL; ?>/index.php?page=admin/profile">
                    <input type="hidden" name="form_action" value="update_admin_profile">
                    <input type="hidden" name="csrf_token" value="<?php echo generateCSRFToken(); ?>">
                    
                    <h6 class="text-uppercase text-muted small fw-semibold mb-3">Account details</h6>
                    <div class="mb-3">
                        <label class="form-label" for="adminEmail">Email</label>
                        <input type="email" id="adminEmail" name="email" class="form-control" value="<?php echo escape($_SESSION['user_email'] ?? ''); ?>" maxlength="100" autocomplete="email" required>
                    </div>
                    
                    <h6 class="text-uppercase text-muted small fw-semibold mb-3 mt-4">Change password (optional)</h6>
                    <div class="mb-3">
                        <label class="form-label" for="adminNewPassword">New password</label>
                        <input type="password" id="adminNewPassword" name="new_password" class="form-control" minlength="<?php echo (int)getSystemSetting('password_min_length', PASSWORD_MIN_LENGTH); ?>" maxlength="72" autocomplete="new-password">
                        <div class="form-text">Leave both password fields blank to keep your current password. If changing it, use a lowercase and uppercase letter, a number, and a special character.</div>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label" for="adminConfirmPassword">Confirm new password</label>
                        <input type="password" id="adminConfirmPassword" name="confirm_password" class="form-control" maxlength="72" autocomplete="new-password">
                    </div>
                    
                    <div class="d-flex flex-wrap gap-2">
                        <button type="submit" class="btn btn-primary"><i class="bi bi-save me-2"></i>Save profile</button>
                        <a href="<?php echo BASE_URL; ?>/index.php?page=admin/dashboard" class="btn btn-outline-secondary">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
