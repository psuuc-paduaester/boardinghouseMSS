<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register as Owner - BHMSS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #003366;
            --primary-dark: #002244;
            --secondary: #FDB913;
            --accent: #FFD700;
        }
        body {
            font-family: 'Inter', sans-serif;
            background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%);
            min-height: 100vh;
            padding: 40px 0;
        }
        h1, h2, h3 { font-family: 'Poppins', sans-serif; }
        .auth-card {
            background: white;
            border-radius: 16px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.2);
            max-width: 700px;
            width: 100%;
            margin: 0 auto;
        }
        .auth-header {
            background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%);
            padding: 30px;
            text-align: center;
            color: white;
            border-radius: 16px 16px 0 0;
        }
        .auth-body { padding: 40px; }
        .form-control, .form-select {
            border-radius: 8px;
            padding: 12px 15px;
            border: 1px solid #ddd;
        }
        .form-control:focus, .form-select:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(0, 51, 102, 0.1);
        }
        .btn-owner {
            background-color: var(--primary);
            border-color: var(--primary);
            padding: 12px;
            border-radius: 8px;
            font-weight: 500;
            color: white;
        }
        .btn-owner:hover {
            background-color: var(--primary-dark);
            border-color: var(--primary-dark);
            color: white;
        }
    </style>
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>/assets/css/forms.css">
</head>
<body>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-10">
                <div class="auth-card">
                    <div class="auth-header">
                        <i class="bi bi-house display-4 mb-3"></i>
                        <h3>Boarding House Owner Registration</h3>
                        <p class="mb-0">Register your boarding house</p>
                        <small>Note: Your account requires admin approval</small>
                    </div>
                    <div class="auth-body">
                        <?php echo displayMessage(); ?>
                        <ul class="nav nav-tabs mb-4" aria-label="Account type">
                            <li class="nav-item"><a class="nav-link" href="<?php echo BASE_URL; ?>/index.php?page=auth/register">Student</a></li>
                            <li class="nav-item"><a class="nav-link active" aria-current="page" href="<?php echo BASE_URL; ?>/index.php?page=auth/register-owner">Owner</a></li>
                        </ul>
                        <form method="POST" enctype="multipart/form-data" action="<?php echo BASE_URL; ?>/index.php?page=register-owner">
                            <input type="hidden" name="csrf_token" value="<?php echo generateCSRFToken(); ?>">
                            
                            <h6 class="text-muted mb-3">Owner Information</h6>
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">First Name *</label>
                                    <input type="text" class="form-control" name="first_name" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Last Name *</label>
                                    <input type="text" class="form-control" name="last_name" required>
                                </div>
                            </div>
                            
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Email Address *</label>
                                    <input type="email" class="form-control" name="email" required pattern="^[^@\s]+@gmail\.com$" title="Use a valid Gmail address">
                                    <small class="text-muted">Use a valid Gmail address to receive your verification code and account updates.</small>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Phone Number *</label>
                                    <input type="text" class="form-control" name="phone" required>
                                </div>
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label">Address *</label>
                                <textarea class="form-control" name="address" rows="2" required></textarea>
                            </div>

                            <div class="mb-3">
                                <label class="form-label" for="businessPermit">Business Permit Image *</label>
                                <input class="form-control" type="file" id="businessPermit" name="business_permit" accept="image/jpeg,image/png,image/gif,image/webp" required>
                                <small class="form-text text-muted">Upload a clear JPEG, PNG, GIF, or WebP image (maximum 5 MB). Only administrators can view it.</small>
                            </div>
                            
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Password *</label>
                                    <div class="input-group">
                                        <input type="password" class="form-control" id="ownerPassword" name="password" required minlength="<?php echo (int)getSystemSetting('password_min_length', PASSWORD_MIN_LENGTH); ?>" maxlength="72">
                                        <button class="btn btn-outline-secondary toggle-password" type="button" data-target="ownerPassword" aria-label="Show password"><i class="bi bi-eye"></i></button>
                                    </div>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Confirm Password *</label>
                                    <div class="input-group">
                                        <input type="password" class="form-control" id="ownerConfirmPassword" name="confirm_password" required maxlength="72">
                                        <button class="btn btn-outline-secondary toggle-password" type="button" data-target="ownerConfirmPassword" aria-label="Show password"><i class="bi bi-eye"></i></button>
                                    </div>
                                </div>
                            </div>
                            <ul class="small text-muted mb-3" id="passwordRules">
                                <li data-rule="length">At least <?php echo (int)getSystemSetting('password_min_length', PASSWORD_MIN_LENGTH); ?> characters</li>
                                <li data-rule="lower">A lowercase letter</li>
                                <li data-rule="upper">An uppercase letter</li>
                                <li data-rule="number">A number</li>
                                <li data-rule="special">A special character</li>
                            </ul>
                            
                            <hr class="my-4">
                            
                            <h6 class="text-muted mb-3">Boarding House Information</h6>
                            <div class="mb-3">
                                <label class="form-label">Boarding House Name *</label>
                                <input type="text" class="form-control" name="boarding_house_name" required placeholder="e.g., Santos Boarding House">
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label">Address *</label>
                                <textarea class="form-control" name="boarding_house_address" rows="2" required></textarea>
                            </div>
                            
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Single Room Price (PHP)</label>
                                    <input type="number" class="form-control" name="rental_single" min="0.01" step="0.01" value="<?php echo escape(getSystemSetting('default_rental_single', DEFAULT_RENTAL_SINGLE)); ?>">
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Double Room Price (PHP)</label>
                                    <input type="number" class="form-control" name="rental_double" min="0.01" step="0.01" value="<?php echo escape(getSystemSetting('default_rental_double', DEFAULT_RENTAL_DOUBLE)); ?>">
                                </div>
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label">Triple Room Price (PHP)</label>
                                <input type="number" class="form-control" name="rental_triple" min="0.01" step="0.01" value="<?php echo escape(getSystemSetting('default_rental_triple', DEFAULT_RENTAL_TRIPLE)); ?>">
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label">Description</label>
                                <textarea class="form-control" name="description" rows="3" placeholder="Describe your boarding house..."></textarea>
                            </div>
                            
                            <button type="submit" class="btn btn-owner w-100">Register</button>
                        </form>
                        
                        <div class="text-center mt-3">
                            <p class="mb-0">Already have an account? <a href="<?php echo BASE_URL; ?>/index.php?page=auth/login">Login here</a></p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
    $(document).ready(function() {
        setTimeout(function() { 
            $('.alert').fadeOut('slow'); 
        }, 5000);
        
        // Client-side validation
        $('form').on('submit', function(e) {
            var password = $('input[name="password"]').val();
            var confirmPassword = $('input[name="confirm_password"]').val();
            
            if (password !== confirmPassword) {
                alert('Passwords do not match!');
                e.preventDefault();
                return false;
            }
            if (password.length < <?php echo (int)getSystemSetting('password_min_length', PASSWORD_MIN_LENGTH); ?> || password.length > 72
                || !/[a-z]/.test(password) || !/[A-Z]/.test(password) || !/[0-9]/.test(password) || !/[^a-zA-Z0-9]/.test(password)) {
                alert('Password must meet all the displayed strength requirements.');
                e.preventDefault();
                return false;
            }
            
            return true;
        });
        
        // Phone number format validation
        $('input[name="phone"]').on('blur', function() {
            var phone = $(this).val();
            // Philippine phone format: 09xxxxxxxxx
            var pattern = /^09[0-9]{9}$/;
            if (phone && !pattern.test(phone)) {
                alert('Please enter a valid Philippine phone number (e.g., 09123456789)');
            }
        });
        $('.toggle-password').on('click', function() {
            var input = document.getElementById($(this).data('target'));
            var visible = input.type === 'password';
            input.type = visible ? 'text' : 'password';
            $(this).attr('aria-label', visible ? 'Hide password' : 'Show password').find('i')
                .toggleClass('bi-eye', !visible).toggleClass('bi-eye-slash', visible);
        });
        $('input[name="password"]').on('input', function() {
            var value = $(this).val();
            var checks = {
                length: value.length >= <?php echo (int)getSystemSetting('password_min_length', PASSWORD_MIN_LENGTH); ?> && value.length <= 72,
                lower: /[a-z]/.test(value), upper: /[A-Z]/.test(value), number: /[0-9]/.test(value), special: /[^a-zA-Z0-9]/.test(value)
            };
            Object.keys(checks).forEach(function(rule) {
                $('#passwordRules [data-rule="' + rule + '"]').toggleClass('text-success', checks[rule]).toggleClass('text-danger', value.length > 0 && !checks[rule]);
            });
        });
    });
    </script>
</body>
</html>
