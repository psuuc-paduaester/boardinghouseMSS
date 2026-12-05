<?php echo displayMessage(); ?>

<div class="row mb-4">
    <div class="col-12">
        <h4 class="font-heading">My Profile</h4>
        <p class="text-muted">Manage your student profile</p>
    </div>
</div>

<div class="row">
    <div class="col-lg-4 mb-4">
        <div class="card">
            <div class="card-body text-center">
                <?php 
                $studentModel = new Student();
                $student = $studentModel->getByUserId($_SESSION['user_id']);
                $initial = $student ? strtoupper(substr($student['first_name'] ?? 'S', 0, 1)) : 'S';
                $profileUser = (new User())->getById((int)$_SESSION['user_id']);
                ?>
                <?php if (!empty($student['photo'])): ?>
                <img class="rounded-circle mx-auto mb-3" src="<?php echo escape(imageStorageUrl((string)$student['photo'])); ?>" alt="Student profile photo" style="width:100px;height:100px;object-fit:cover">
                <?php else: ?><div class="user-avatar mx-auto mb-3" style="width: 100px; height: 100px; font-size: 2.5rem;">
                    <?php echo $initial; ?>
                </div><?php endif; ?>
                <h5><?php echo escape(trim(($student['first_name'] ?? '') . ' ' . ($student['last_name'] ?? ''))); ?></h5>
                <p class="text-muted"><?php echo escape($_SESSION['user_email'] ?? ''); ?></p>
                <p class="small text-muted">Account ID: <?php echo escape($profileUser['account_code'] ?? ''); ?></p>
                <span class="badge bg-info">Student</span>
            </div>
        </div>
    </div>
    
    <div class="col-lg-8 mb-4">
        <div class="card">
            <div class="card-header bg-white py-3">
                <h5 class="mb-0 font-heading">Edit Profile</h5>
            </div>
            <div class="card-body">
                <form method="POST" enctype="multipart/form-data" action="<?php echo BASE_URL; ?>/index.php?page=student/profile">
                    <input type="hidden" name="form_action" value="update_profile">
                    <input type="hidden" name="csrf_token" value="<?php echo generateCSRFToken(); ?>">
                    <h6 class="text-uppercase text-muted small fw-semibold mb-3">Personal information</h6>
                    <div class="row">
                        <div class="col-md-3 mb-3">
                            <label class="form-label">Student ID (fixed after registration)</label>
                            <input type="text" class="form-control" value="<?php echo escape($student['student_id'] ?? ''); ?>" readonly aria-describedby="student_id_help">
                            <small id="student_id_help" class="form-text text-muted">Contact an administrator if this ID needs correction.</small>
                        </div>
                        <div class="col-md-3 mb-3">
                            <label class="form-label" for="studentFirstName">First name</label>
                            <input type="text" id="studentFirstName" name="first_name" class="form-control" value="<?php echo escape($student['first_name'] ?? ''); ?>" maxlength="50" autocomplete="given-name" required>
                        </div>
                        <div class="col-md-3 mb-3">
                            <label class="form-label" for="studentMiddleName">Middle name</label>
                            <input type="text" id="studentMiddleName" name="middle_name" class="form-control" value="<?php echo escape($student['middle_name'] ?? ''); ?>" maxlength="50" autocomplete="additional-name">
                        </div>
                        <div class="col-md-3 mb-3">
                            <label class="form-label" for="studentLastName">Last name</label>
                            <input type="text" id="studentLastName" name="last_name" class="form-control" value="<?php echo escape($student['last_name'] ?? ''); ?>" maxlength="50" autocomplete="family-name" required>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label" for="studentPhone">Phone</label>
                            <input type="tel" id="studentPhone" name="phone" class="form-control" value="<?php echo escape($student['phone'] ?? ''); ?>" maxlength="20" autocomplete="tel">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label" for="studentCourse">Course</label>
                            <input type="text" id="studentCourse" name="course" class="form-control" value="<?php echo escape($student['course'] ?? ''); ?>" maxlength="100">
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label" for="studentYearLevel">Year level</label>
                            <select id="studentYearLevel" name="year_level" class="form-select" required>
                                <?php for ($i = 1; $i <= 4; $i++): ?>
                                <option value="<?php echo $i; ?>" <?php echo (string)($student['year_level'] ?? 1) === (string)$i ? 'selected' : ''; ?>>Year <?php echo $i; ?></option>
                                <?php endfor; ?>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label" for="studentGender">Gender</label>
                            <select id="studentGender" name="gender" class="form-select" required>
                                <option value="male" <?php echo ($student['gender'] ?? '') === 'male' ? 'selected' : ''; ?>>Male</option>
                                <option value="female" <?php echo ($student['gender'] ?? '') === 'female' ? 'selected' : ''; ?>>Female</option>
                                <option value="other" <?php echo ($student['gender'] ?? 'other') === 'other' ? 'selected' : ''; ?>>Other</option>
                            </select>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label" for="studentAddress">Address</label>
                        <textarea id="studentAddress" name="address" class="form-control" rows="2" maxlength="2000"><?php echo escape($student['address'] ?? ''); ?></textarea>
                    </div>

                    <h6 class="text-uppercase text-muted small fw-semibold mb-3 mt-4">Emergency contact</h6>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label" for="emergencyContactName">Contact name</label>
                            <input type="text" id="emergencyContactName" name="emergency_contact_name" class="form-control" value="<?php echo escape($student['emergency_contact_name'] ?? ''); ?>" maxlength="100">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label" for="emergencyContactPhone">Contact phone</label>
                            <input type="tel" id="emergencyContactPhone" name="emergency_contact_phone" class="form-control" value="<?php echo escape($student['emergency_contact_phone'] ?? ''); ?>" maxlength="20">
                        </div>
                    </div>

                    <h6 class="text-uppercase text-muted small fw-semibold mb-3 mt-4">Account settings</h6>
                    <div class="mb-3">
                        <?php if (!empty($student['photo'])): ?>
                        <img src="<?php echo escape(imageStorageUrl((string)$student['photo'])); ?>" alt="Current profile photo" class="rounded-circle mb-2" style="width:72px;height:72px;object-fit:cover">
                        <?php endif; ?>
                        <label class="form-label d-block" for="studentProfilePhoto">Profile photo</label>
                        <input type="file" id="studentProfilePhoto" name="profile_photo" class="form-control" accept="image/jpeg,image/png,image/gif,image/webp">
                        <div class="form-text">Optional. JPEG, PNG, GIF, or WebP; maximum 5 MB.</div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label" for="studentEmail">Email</label>
                        <input type="email" id="studentEmail" name="email" class="form-control" value="<?php echo escape($_SESSION['user_email'] ?? ''); ?>" maxlength="100" autocomplete="email" required>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label" for="studentNewPassword">New password (optional)</label>
                        <div class="input-group">
                            <input type="password" id="studentNewPassword" name="new_password" class="form-control" minlength="<?php echo (int)getSystemSetting('password_min_length', PASSWORD_MIN_LENGTH); ?>" maxlength="72" autocomplete="new-password">
                            <button type="button" class="btn btn-outline-secondary toggle-password" data-target="studentNewPassword" aria-label="Show new password" aria-pressed="false"><i class="bi bi-eye" aria-hidden="true"></i></button>
                        </div>
                        <div class="form-text">Leave both password fields blank to keep your current password. If changing it, include uppercase and lowercase letters, a number, and a special character.</div>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label" for="studentConfirmPassword">Confirm new password</label>
                        <input type="password" id="studentConfirmPassword" name="confirm_password" class="form-control" maxlength="72" autocomplete="new-password">
                    </div>
                    
                    <div class="d-flex flex-wrap gap-2">
                        <button type="submit" class="btn btn-primary"><i class="bi bi-save me-2"></i>Save profile</button>
                        <a href="<?php echo BASE_URL; ?>/index.php?page=student/dashboard" class="btn btn-outline-secondary">Cancel</a>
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
