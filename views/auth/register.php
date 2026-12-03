<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - BHMSS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
    <style>
        :root { --primary: #003366; --primary-dark: #002244; --secondary: #FDB913; --accent: #FFD700; }
        html { scroll-behavior: smooth; }
        body { font-family: 'Inter', sans-serif; background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%); min-height: 100vh; padding: 40px 0; position: relative; overflow-x: hidden; }
        body::before { content: ''; position: absolute; top: -20%; right: -10%; width: 500px; height: 500px; background: rgba(255,255,255,0.05); border-radius: 50%; animation: float 8s ease-in-out infinite; }
        body::after { content: ''; position: absolute; bottom: -15%; left: -10%; width: 400px; height: 400px; background: rgba(255,255,255,0.03); border-radius: 50%; animation: float 10s ease-in-out infinite reverse; }
        @keyframes float { 0%, 100% { transform: translateY(0) rotate(0deg); } 50% { transform: translateY(-30px) rotate(5deg); } }
        h1, h2, h3, h4, h5, h6 { font-family: 'Poppins', sans-serif; }
        .auth-wrapper { position: relative; z-index: 1; }
        .auth-card { background: white; border-radius: 20px; box-shadow: 0 20px 60px rgba(0,0,0,0.3); max-width: 650px; width: 100%; margin: 0 auto; animation: slideUp 0.6s ease-out; }
        @keyframes slideUp { from { opacity: 0; transform: translateY(30px); } to { opacity: 1; transform: translateY(0); } }
        .auth-header { background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%); padding: 40px; text-align: center; color: white; border-radius: 20px 20px 0 0; position: relative; overflow: hidden; }
        .auth-header::before { content: ''; position: absolute; top: -50%; right: -30%; width: 200px; height: 200px; background: rgba(255,255,255,0.1); border-radius: 50%; }
        .auth-header i { position: relative; animation: pulse 2s ease-in-out infinite; }
        @keyframes pulse { 0%, 100% { transform: scale(1); } 50% { transform: scale(1.1); } }
        .auth-body { padding: 40px; }
        .form-label { font-weight: 500; color: #333; margin-bottom: 8px; }
        .form-control, .form-select { border-radius: 10px; padding: 14px 16px; border: 1px solid #ddd; transition: all 0.3s ease; }
        .form-control:focus, .form-select:focus { border-color: var(--primary); box-shadow: 0 0 0 4px rgba(0, 51, 102, 0.1); }
        .form-check-input:checked { background-color: var(--primary); border-color: var(--primary); }
        .btn-primary { background-color: var(--primary); border-color: var(--primary); padding: 14px; border-radius: 10px; font-weight: 600; font-size: 1rem; transition: all 0.3s ease; }
        .btn-primary:hover { background-color: var(--primary-dark); border-color: var(--primary-dark); transform: translateY(-2px); box-shadow: 0 5px 20px rgba(0, 51, 102, 0.4); }
        .auth-footer { text-align: center; padding: 20px; background: #f8f9fa; border-top: 1px solid #eee; border-radius: 0 0 20px 20px; }
        .auth-footer a { color: var(--primary); text-decoration: none; font-weight: 600; transition: all 0.3s ease; }
        .auth-footer a:hover { color: var(--primary-dark); text-decoration: underline; }
        .alert { border-radius: 10px; border: none; padding: 15px 20px; }
        @media (max-width: 576px) { .auth-body { padding: 25px; } .auth-header { padding: 30px 25px; } }
    </style>
</head>
<body>
    <div class="container">
        <div class="auth-wrapper">
            <div class="row justify-content-center">
                <div class="col-md-12">
                <div class="auth-card">
                    <div class="auth-header">
                        <i class="bi bi-person-plus display-4 mb-3"></i>
                        <h3>Student Registration</h3>
                        <p class="mb-0">Create your account</p>
                    </div>
                    <div class="auth-body">
                        <?php echo displayMessage(); ?>
                        <form method="POST" action="<?php echo BASE_URL; ?>/index.php?page=register" id="registerForm">
                            <input type="hidden" name="csrf_token" value="<?php echo generateCSRFToken(); ?>">
                            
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
                                    <label class="form-label">Middle Name</label>
                                    <input type="text" class="form-control" name="middle_name">
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Student ID *</label>
                                    <input type="text" class="form-control" name="student_id" required placeholder="e.g., 2024-0001">
                                </div>
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label">Email Address *</label>
                                <input type="email" class="form-control" name="email" required>
                            </div>
                            
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Password *</label>
                                    <input type="password" class="form-control" name="password" required minlength="<?php echo (int)getSystemSetting('password_min_length', PASSWORD_MIN_LENGTH); ?>">
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Confirm Password *</label>
                                    <input type="password" class="form-control" name="confirm_password" required>
                                </div>
                            </div>
                            
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Phone Number</label>
                                    <input type="text" class="form-control" name="phone">
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Course</label>
                                    <select class="form-select" name="course">
                                        <option value="">Select Course</option>
                                        <option value="BSIT">BSIT</option>
                                        <option value="BSBA">BSBA</option>
                                        <option value="BSED">BSED</option>
                                        <option value="BEED">BEED</option>
                                        <option value="BSCRIM">BSCRIM</option>
                                        <option value="BSHM">BSHM</option>
                                        <option value="AB">AB</option>
                                    </select>
                                </div>
                            </div>
                            
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Year Level</label>
                                    <select class="form-select" name="year_level">
                                        <option value="1">1st Year</option>
                                        <option value="2">2nd Year</option>
                                        <option value="3">3rd Year</option>
                                        <option value="4">4th Year</option>
                                    </select>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Gender</label>
                                    <select class="form-select" name="gender">
                                        <option value="male">Male</option>
                                        <option value="female">Female</option>
                                        <option value="other">Other</option>
                                    </select>
                                </div>
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label">Address</label>
                                <textarea class="form-control" name="address" rows="2"></textarea>
                            </div>
                            
                            <div class="mb-3 form-check">
                                <input type="checkbox" class="form-check-input" name="is_unifast_scholar" id="is_unifast">
                                <label class="form-check-label" for="is_unifast">I am a UniFAST scholar</label>
                            </div>
                            
                            <button type="submit" class="btn btn-primary w-100">Register</button>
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
        $('#registerForm').on('submit', function(e) {
            var password = $('input[name="password"]').val();
            var confirmPassword = $('input[name="confirm_password"]').val();
            
            if (password.length < 8) {
                alert('Password must be at least 8 characters long');
                e.preventDefault();
                return false;
            }
            
            if (password !== confirmPassword) {
                alert('Passwords do not match!');
                e.preventDefault();
                return false;
            }
            
            return true;
        });
        
        // Student ID format validation
        $('input[name="student_id"]').on('blur', function() {
            var studentId = $(this).val();
            var pattern = /^[0-9]{4}-[0-9]{4}$/;
            if (studentId && !pattern.test(studentId)) {
                alert('Student ID should be in format: YYYY-XXXX (e.g., 2024-0001)');
                $(this).val('');
            }
        });
    });
    </script>
</body>
</html>
