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
                <h5><?php echo ($student['first_name'] ?? '') . ' ' . ($student['last_name'] ?? ''); ?></h5>
                <p class="text-muted"><?php echo $_SESSION['user_email'] ?? ''; ?></p>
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
                    
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Student ID (fixed after registration)</label>
                            <input type="text" class="form-control" value="<?php echo escape($student['student_id'] ?? ''); ?>" readonly aria-describedby="student_id_help">
                            <small id="student_id_help" class="form-text text-muted">Contact an administrator if this ID needs correction.</small>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">First Name</label>
                            <input type="text" name="first_name" class="form-control" value="<?php echo escape($student['first_name'] ?? ''); ?>" required>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Last Name</label>
                            <input type="text" name="last_name" class="form-control" value="<?php echo escape($student['last_name'] ?? ''); ?>" required>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Phone</label>
                            <input type="text" name="phone" class="form-control" value="<?php echo escape($student['phone'] ?? ''); ?>">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Course</label>
                            <input type="text" name="course" class="form-control" value="<?php echo escape($student['course'] ?? ''); ?>">
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Year Level</label>
                            <select name="year_level" class="form-select">
                                <?php for ($i = 1; $i <= 4; $i++): ?>
                                <option value="<?php echo $i; ?>" <?php echo (string)($student['year_level'] ?? 1) === (string)$i ? 'selected' : ''; ?>>Year <?php echo $i; ?></option>
                                <?php endfor; ?>
                                <option value="Irregular" <?php echo ($student['year_level'] ?? '') === 'Irregular' ? 'selected' : ''; ?>>Irregular</option>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Gender</label>
                            <select name="gender" class="form-select">
                                <option value="male" <?php echo ($student['gender'] ?? '') == 'male' ? 'selected' : ''; ?>>Male</option>
                                <option value="female" <?php echo ($student['gender'] ?? '') == 'female' ? 'selected' : ''; ?>>Female</option>
                                <option value="other" <?php echo ($student['gender'] ?? '') == 'other' ? 'selected' : ''; ?>>Other</option>
                            </select>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Address</label>
                        <textarea name="address" class="form-control" rows="2"><?php echo escape($student['address'] ?? ''); ?></textarea>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Profile photo</label>
                        <input type="file" name="profile_photo" class="form-control" accept="image/jpeg,image/png,image/gif,image/webp">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" name="email" class="form-control" value="<?php echo escape($_SESSION['user_email'] ?? ''); ?>" required>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">New Password (leave blank to keep current)</label>
                        <div class="input-group">
                            <input type="password" id="studentNewPassword" name="new_password" class="form-control" minlength="8" maxlength="72" autocomplete="new-password">
                            <button type="button" class="btn btn-outline-secondary toggle-password" data-target="studentNewPassword"><i class="bi bi-eye"></i></button>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Confirm New Password</label>
                        <input type="password" name="confirm_password" class="form-control" minlength="8" maxlength="72" autocomplete="new-password">
                    </div>
                    
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-save me-2"></i>Update Profile
                    </button>
                </form>
            </div>
            <script>
            document.querySelectorAll('.toggle-password').forEach(function(button) {
                button.addEventListener('click', function() {
                    var input = document.getElementById(button.dataset.target);
                    input.type = input.type === 'password' ? 'text' : 'password';
                });
            });
            </script>
        </div>
    </div>
</div>
