<?php echo displayMessage(); ?>

<div class="row mb-4">
    <div class="col-12">
        <h4 class="font-heading">My Profile</h4>
        <p class="text-muted">Manage your owner profile</p>
    </div>
</div>

<div class="row">
    <div class="col-lg-4 mb-4">
        <div class="card">
            <div class="card-body text-center">
                <?php 
                $ownerModel = new Owner();
                $profileOwner = $ownerModel->getByUserId($_SESSION['user_id']);
                $initial = $profileOwner ? strtoupper(substr($profileOwner['first_name'] ?? 'O', 0, 1)) : 'O';
                $profileUser = (new User())->getById((int)$_SESSION['user_id']);
                ?>
                <?php if (!empty($profileOwner['photo'])): ?>
                <img class="rounded-circle mx-auto mb-3" src="<?php echo escape(imageStorageUrl((string)$profileOwner['photo'])); ?>" alt="Owner profile photo" style="width:100px;height:100px;object-fit:cover">
                <?php else: ?><div class="user-avatar mx-auto mb-3" style="width: 100px; height: 100px; font-size: 2.5rem;">
                    <?php echo $initial; ?>
                </div><?php endif; ?>
                <h5><?php echo escape(trim(($profileOwner['first_name'] ?? '') . ' ' . ($profileOwner['last_name'] ?? ''))); ?></h5>
                <p class="text-muted"><?php echo escape($_SESSION['user_email'] ?? ''); ?></p>
                <p class="small text-muted">Account ID: <?php echo escape($profileUser['account_code'] ?? ''); ?></p>
                <span class="badge bg-warning">Owner</span>
            </div>
        </div>
    </div>
    
    <div class="col-lg-8 mb-4">
        <div class="card">
            <div class="card-header bg-white py-3">
                <h5 class="mb-0 font-heading">Edit Profile</h5>
            </div>
            <div class="card-body">
                <form method="POST" enctype="multipart/form-data" action="<?php echo BASE_URL; ?>/index.php?page=owner/profile">
                    <input type="hidden" name="form_action" value="update_owner_profile">
                    <input type="hidden" name="csrf_token" value="<?php echo generateCSRFToken(); ?>">
                    <h6 class="text-uppercase text-muted small fw-semibold mb-3">Personal information</h6>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label" for="ownerFirstName">First name</label>
                            <input type="text" id="ownerFirstName" name="first_name" class="form-control" value="<?php echo escape($profileOwner['first_name'] ?? ''); ?>" maxlength="50" autocomplete="given-name" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label" for="ownerLastName">Last name</label>
                            <input type="text" id="ownerLastName" name="last_name" class="form-control" value="<?php echo escape($profileOwner['last_name'] ?? ''); ?>" maxlength="50" autocomplete="family-name" required>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label" for="ownerMiddleName">Middle name</label>
                            <input type="text" id="ownerMiddleName" name="middle_name" class="form-control" value="<?php echo escape($profileOwner['middle_name'] ?? ''); ?>" maxlength="50" autocomplete="additional-name">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label" for="ownerPhone">Phone</label>
                            <input type="tel" id="ownerPhone" name="phone" class="form-control" value="<?php echo escape($profileOwner['phone'] ?? ''); ?>" maxlength="20" autocomplete="tel" required>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label" for="ownerAddress">Address</label>
                        <textarea id="ownerAddress" name="address" class="form-control" rows="2" maxlength="2000" autocomplete="street-address" required><?php echo escape($profileOwner['address'] ?? ''); ?></textarea>
                    </div>
                    
                    <div class="mb-3">
                        <?php if (!empty($profileOwner['photo'])): ?>
                        <img src="<?php echo escape(imageStorageUrl((string)$profileOwner['photo'])); ?>" alt="Current profile photo" class="rounded-circle mb-2" style="width:72px;height:72px;object-fit:cover">
                        <?php endif; ?>
                        <label class="form-label d-block" for="ownerProfilePhoto">Profile photo</label>
                        <input type="file" id="ownerProfilePhoto" name="profile_photo" class="form-control" accept="image/jpeg,image/png,image/gif,image/webp">
                        <div class="form-text">Optional. JPEG, PNG, GIF, or WebP; maximum 5 MB.</div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label" for="ownerGender">Gender</label>
                        <select id="ownerGender" name="gender" class="form-select" required>
                            <option value="male" <?php echo ($profileOwner['gender'] ?? '') === 'male' ? 'selected' : ''; ?>>Male</option>
                            <option value="female" <?php echo ($profileOwner['gender'] ?? '') === 'female' ? 'selected' : ''; ?>>Female</option>
                            <option value="other" <?php echo ($profileOwner['gender'] ?? 'other') === 'other' ? 'selected' : ''; ?>>Other</option>
                        </select>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label" for="ownerEmail">Email (cannot be changed)</label>
                        <input type="email" id="ownerEmail" class="form-control" value="<?php echo escape($_SESSION['user_email'] ?? ''); ?>" readonly>
                    </div>
                    
                    <h6 class="text-uppercase text-muted small fw-semibold mb-3 mt-4">Change password (optional)</h6>
                    <div class="mb-3">
                        <label class="form-label" for="ownerNewPassword">New password</label>
                        <div class="input-group">
                            <input type="password" id="ownerNewPassword" name="new_password" class="form-control" minlength="<?php echo (int)getSystemSetting('password_min_length', PASSWORD_MIN_LENGTH); ?>" maxlength="72" autocomplete="new-password">
                            <button type="button" class="btn btn-outline-secondary toggle-password" data-target="ownerNewPassword" aria-label="Show new password" aria-pressed="false"><i class="bi bi-eye" aria-hidden="true"></i></button>
                        </div>
                        <div class="form-text">Leave both password fields blank to keep your current password. If changing it, include uppercase and lowercase letters, a number, and a special character.</div>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label" for="ownerConfirmPassword">Confirm new password</label>
                        <input type="password" id="ownerConfirmPassword" name="confirm_password" class="form-control" maxlength="72" autocomplete="new-password">
                    </div>
                    
                    <div class="d-flex flex-wrap gap-2">
                        <button type="submit" class="btn btn-primary"><i class="bi bi-save me-2"></i>Save profile</button>
                        <a href="<?php echo BASE_URL; ?>/index.php?page=owner/dashboard" class="btn btn-outline-secondary">Cancel</a>
                    </div>
                </form>
            </div>
            <script>
            document.querySelectorAll('.toggle-password').forEach(function(button) {
                button.addEventListener('click', function() {
                    var input = document.getElementById(button.dataset.target);
                    var visible = input.type === 'password';
                    input.type = visible ? 'text' : 'password';
                    button.setAttribute('aria-label', visible ? 'Hide new password' : 'Show new password');
                    button.setAttribute('aria-pressed', String(visible));
                });
            });
            </script>
        </div>
    </div>
</div>
