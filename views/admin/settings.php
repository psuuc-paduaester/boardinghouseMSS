<?php echo displayMessage(); ?>

<div class="row mb-4">
    <div class="col-12">
        <h4 class="font-heading">Settings</h4>
        <p class="text-muted">Manage system settings and preferences</p>
    </div>
</div>

<div class="row">
    <div class="col-lg-6 mb-4">
        <div class="card">
            <div class="card-header bg-white py-3">
                <h5 class="mb-0 font-heading"><i class="bi bi-gear me-2"></i>General Settings</h5>
            </div>
            <div class="card-body">
                <form method="POST" action="">
                    <input type="hidden" name="csrf_token" value="<?php echo generateCSRFToken(); ?>">
                    <input type="hidden" name="form_action" value="save_settings">
                    <input type="hidden" name="settings_group" value="general">
                    
                    <div class="mb-3">
                        <label class="form-label">System Name</label>
                        <input type="text" name="system_name" class="form-control" maxlength="150" value="<?php echo escape(getSystemSetting('system_name', APP_NAME)); ?>" required>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Campus Location</label>
                        <input type="text" name="campus_name" class="form-control" maxlength="150" value="<?php echo escape(getSystemSetting('campus_name', CAMPUS_NAME)); ?>" required>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Campus Latitude</label>
                            <input type="number" name="campus_lat" class="form-control" min="-90" max="90" step="0.00000001" value="<?php echo escape(getSystemSetting('campus_lat', CAMPUS_LAT)); ?>" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Campus Longitude</label>
                            <input type="number" name="campus_lng" class="form-control" min="-180" max="180" step="0.00000001" value="<?php echo escape(getSystemSetting('campus_lng', CAMPUS_LNG)); ?>" required>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Search radius (km)</label>
                            <input type="number" name="radius_limit" class="form-control" min="0.1" max="100" step="0.1" value="<?php echo escape(getSystemSetting('radius_limit', RADIUS_LIMIT)); ?>" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Emergency contact</label>
                            <input type="text" name="emergency_contact" class="form-control" maxlength="20" value="<?php echo escape(getSystemSetting('emergency_contact', '')); ?>" required>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Default Rental (Single)</label>
                        <input type="number" name="rental_single" class="form-control" min="0.01" max="10000000" step="0.01" value="<?php echo escape(getSystemSetting('default_rental_single', DEFAULT_RENTAL_SINGLE)); ?>" required>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Default Rental (Double)</label>
                        <input type="number" name="rental_double" class="form-control" min="0.01" max="10000000" step="0.01" value="<?php echo escape(getSystemSetting('default_rental_double', DEFAULT_RENTAL_DOUBLE)); ?>" required>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Default Rental (Triple)</label>
                        <input type="number" name="rental_triple" class="form-control" min="0.01" max="10000000" step="0.01" value="<?php echo escape(getSystemSetting('default_rental_triple', DEFAULT_RENTAL_TRIPLE)); ?>" required>
                    </div>
                    
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-save me-2"></i>Save Settings
                    </button>
                </form>
            </div>
        </div>
    </div>
    
    <div class="col-lg-6 mb-4">
        <div class="card">
            <div class="card-header bg-white py-3">
                <h5 class="mb-0 font-heading"><i class="bi bi-shield-lock me-2"></i>Security Settings</h5>
            </div>
            <div class="card-body">
                <form method="POST" action="">
                    <input type="hidden" name="csrf_token" value="<?php echo generateCSRFToken(); ?>">
                    <input type="hidden" name="form_action" value="save_settings">
                    <input type="hidden" name="settings_group" value="security">
                    
                    <div class="mb-3">
                        <label class="form-label">Session Lifetime (seconds)</label>
                        <input type="number" name="session_lifetime" class="form-control" min="300" max="86400" value="<?php echo (int)getSystemSetting('session_lifetime', SESSION_LIFETIME); ?>" required>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Failed Login Limit</label>
                        <input type="text" class="form-control" value="3 attempts per account" readonly aria-describedby="loginAttemptHelp">
                        <div id="loginAttemptHelp" class="form-text">The limit is fixed for each account. Other users, including those sharing your network, are not affected.</div>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Lockout Schedule</label>
                        <input type="text" class="form-control" value="10, 20, 30, 40, then 50 seconds" readonly aria-describedby="lockoutScheduleHelp">
                        <div id="lockoutScheduleHelp" class="form-text">Each group of 3 failed attempts increases the lockout by 10 seconds, up to 50 seconds. A successful login resets the sequence.</div>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Minimum Password Length</label>
                        <input type="number" name="password_min_length" class="form-control" min="8" max="128" value="<?php echo (int)getSystemSetting('password_min_length', PASSWORD_MIN_LENGTH); ?>" required>
                    </div>
                    
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-save me-2"></i>Save Security Settings
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
