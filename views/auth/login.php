<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - BHMSS</title>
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
        .auth-card { background: white; border-radius: 20px; box-shadow: 0 20px 60px rgba(0,0,0,0.3); max-width: 450px; width: 100%; margin: 0 auto; animation: slideUp 0.6s ease-out; }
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
        .input-group-text { background-color: var(--primary); color: white; border: none; border-radius: 10px 0 0 10px; }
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
                            <i class="bi bi-house-heart display-4 mb-3"></i>
                            <h3>Welcome Back</h3>
                            <p class="mb-0">Login to your account</p>
                        </div>
                        <div class="auth-body">
                            <?php echo displayMessage(); ?>
                            
                            <form method="POST" action="<?php echo BASE_URL; ?>/index.php?page=login">
                                <input type="hidden" name="csrf_token" value="<?php echo generateCSRFToken(); ?>">
                                
                                <div class="mb-3">
                                    <label class="form-label">Email Address or Account ID</label>
                                    <div class="input-group">
                                        <span class="input-group-text"><i class="bi bi-envelope"></i></span>
                                        <input type="text" class="form-control" name="email" required placeholder="Email or account ID">
                                    </div>
                                </div>
                                
                                <div class="mb-3">
                                    <label class="form-label">Password</label>
                                    <div class="input-group">
                                        <span class="input-group-text"><i class="bi bi-lock"></i></span>
                                        <input type="password" class="form-control" id="loginPassword" name="password" required placeholder="Enter your password">
                                        <button class="btn btn-outline-secondary toggle-password" type="button" data-target="loginPassword" aria-label="Show password"><i class="bi bi-eye"></i></button>
                                    </div>
                                </div>

                                <div class="text-end mb-3">
                                    <a href="<?php echo BASE_URL; ?>/index.php?page=auth/forgot-password">Forgot password?</a>
                                </div>
                                
                                <div class="mb-3 form-check">
                                    <input type="checkbox" class="form-check-input" id="remember">
                                    <label class="form-check-label" for="remember">Remember me</label>
                                </div>
                                
                                <button type="submit" class="btn btn-primary w-100">Login</button>
                            </form>
                            
                            <div class="text-center mt-3">
                                <p class="mb-0">Don't have an account? <a href="<?php echo BASE_URL; ?>/index.php?page=auth/register">Register as Student</a></p>
                                <p class="mb-0 mt-2">Are you a boarding house owner? <a href="<?php echo BASE_URL; ?>/index.php?page=auth/register-owner">Register Here</a></p>
                                <p class="mb-0 mt-3"><a href="<?php echo BASE_URL; ?>/index.php?page=home"><i class="bi bi-arrow-left"></i> Back to home</a></p>
                            </div>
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
        $('.toggle-password').on('click', function() {
            var input = document.getElementById($(this).data('target'));
            var visible = input.type === 'password';
            input.type = visible ? 'text' : 'password';
            $(this).attr('aria-label', visible ? 'Hide password' : 'Show password').find('i')
                .toggleClass('bi-eye', !visible).toggleClass('bi-eye-slash', visible);
        });
    });
    </script>
    <?php if (!empty($_SESSION['show_password_reset_prompt'])): unset($_SESSION['show_password_reset_prompt']); ?>
    <div class="modal fade" id="passwordResetPrompt" tabindex="-1" aria-labelledby="passwordResetPromptTitle" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered"><div class="modal-content">
            <div class="modal-header"><h5 class="modal-title" id="passwordResetPromptTitle">Reset your password?</h5><button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button></div>
            <div class="modal-body">There have been three failed sign-in attempts for this active account. Reset your password using your verified email address.</div>
            <div class="modal-footer"><a class="btn btn-primary" href="<?php echo BASE_URL; ?>/index.php?page=auth/forgot-password">Reset password</a><button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Not now</button></div>
        </div></div>
    </div>
    <script>new bootstrap.Modal(document.getElementById('passwordResetPrompt')).show();</script>
    <?php endif; ?>
</body>
</html>
