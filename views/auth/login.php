<?php
$loginIdentifierValue = is_string($_SESSION['login_identifier'] ?? null)
    ? $_SESSION['login_identifier']
    : '';
unset($_SESSION['login_identifier']);
?>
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
        .toggle-password { border-radius: 0 10px 10px 0; }
        .login-security summary { color: var(--primary); cursor: pointer; font-size: .9rem; font-weight: 600; }
        @media (prefers-reduced-motion: reduce) {
            *, *::before, *::after { animation-duration: .01ms !important; animation-iteration-count: 1 !important; scroll-behavior: auto !important; transition-duration: .01ms !important; }
        }
        @media (max-width: 576px) { .auth-body { padding: 25px; } .auth-header { padding: 30px 25px; } }
    </style>
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>/assets/css/forms.css">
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
                                    <label class="form-label" for="loginIdentifier">Email Address or Account ID</label>
                                    <div class="input-group">
                                        <span class="input-group-text"><i class="bi bi-envelope"></i></span>
                                        <input type="text" class="form-control" id="loginIdentifier" name="email" value="<?php echo escape($loginIdentifierValue); ?>" required maxlength="100" autocomplete="username" autocapitalize="none" spellcheck="false" placeholder="Email or account ID">
                                    </div>
                                </div>
                                
                                <div class="mb-3">
                                    <label class="form-label" for="loginPassword">Password</label>
                                    <div class="input-group">
                                        <span class="input-group-text"><i class="bi bi-lock"></i></span>
                                        <input type="password" class="form-control" id="loginPassword" name="password" required maxlength="4096" autocomplete="current-password" placeholder="Enter your password">
                                        <button class="btn btn-outline-secondary toggle-password" type="button" data-target="loginPassword" aria-controls="loginPassword" aria-label="Show password" aria-pressed="false"><i class="bi bi-eye" aria-hidden="true"></i></button>
                                    </div>
                                </div>

                                <details class="login-security mb-3">
                                    <summary>Sign-in attempt limits</summary>
                                    <p class="form-text mb-0 mt-2">Each group of 3 failed attempts triggers a lockout: 10 seconds, increasing by 10 seconds up to 50 seconds. A successful login resets the sequence.</p>
                                </details>

                                <div class="text-end mb-3">
                                    <a href="<?php echo BASE_URL; ?>/index.php?page=auth/forgot-password">Forgot password?</a>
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
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
    document.querySelectorAll('.toggle-password').forEach(function(button) {
        button.addEventListener('click', function() {
            var input = document.getElementById(button.dataset.target);
            var visible = input.type === 'password';
            input.type = visible ? 'text' : 'password';
            button.setAttribute('aria-label', visible ? 'Hide password' : 'Show password');
            button.setAttribute('aria-pressed', String(visible));
            button.querySelector('i').classList.toggle('bi-eye', !visible);
            button.querySelector('i').classList.toggle('bi-eye-slash', visible);
        });
    });
    </script>
</body>
</html>
