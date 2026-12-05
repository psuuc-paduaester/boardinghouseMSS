<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $title ?? 'Login'; ?> - BHMSS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #003366;
            --primary-dark: #002244;
            --secondary: #FDB913;
            --accent: #FFD700;
            --bg-light: #F8F9FA;
            --text-primary: #212529;
            --text-secondary: #6C757D;
        }
        
        body {
            font-family: 'Inter', sans-serif;
            background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%);
            min-height: 100vh;
            display: flex;
            align-items: safe center;
            justify-content: center;
            overflow-y: auto;
        }
        
        h1, h2, h3, h4, h5, h6, .font-heading {
            font-family: 'Poppins', sans-serif;
        }
        
        .auth-card {
            background: white;
            border-radius: 16px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.2);
            overflow: hidden;
            max-width: 450px;
            width: 100%;
        }
        
        .auth-header {
            background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%);
            padding: 30px;
            text-align: center;
            color: white;
        }
        
        .auth-header h3 {
            margin-bottom: 5px;
        }
        
        .auth-body {
            padding: 40px;
        }
        
        .form-control {
            border-radius: 8px;
            padding: 12px 15px;
            border: 1px solid #ddd;
        }
        
        .form-control:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(0, 51, 102, 0.1);
        }
        
        .btn-primary {
            background-color: var(--primary);
            border-color: var(--primary);
            padding: 12px;
            border-radius: 8px;
            font-weight: 500;
        }
        
        .btn-primary:hover {
            background-color: var(--primary-dark);
            border-color: var(--primary-dark);
        }
        
        .auth-footer {
            text-align: center;
            padding: 20px;
            background: #f8f9fa;
            border-top: 1px solid #eee;
        }
        
        .auth-footer a {
            color: var(--primary);
            text-decoration: none;
            font-weight: 500;
        }
        
        .auth-footer a:hover {
            text-decoration: underline;
        }
        
        .brand-icon {
            width: 70px;
            height: 70px;
            background: rgba(255,255,255,0.2);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 15px;
            font-size: 2rem;
        }

        .app-flash-toast {
            box-shadow: 0 12px 32px rgba(15, 23, 42, .2);
            border: 0;
            border-left: 4px solid currentColor;
            border-radius: 12px;
            animation: flashEnter .24s ease-out both;
        }
        .app-flash-message { overflow-wrap: anywhere; }
        @keyframes flashEnter { from { opacity: 0; transform: translate3d(0, -10px, 0); } to { opacity: 1; transform: translate3d(0, 0, 0); } }
        @media (max-width: 575.98px) {
            .app-flash-toast { top: .5rem !important; right: .5rem !important; width: calc(100vw - 1rem) !important; }
            .auth-body { padding: 1.5rem; }
        }
        @media (prefers-reduced-motion: reduce) {
            .app-flash-toast { animation: none; transition: none; }
        }
    </style>
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>/assets/css/forms.css">
</head>
<body>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-6 col-lg-5">
                <div class="auth-card">
                    <div class="auth-header">
                        <div class="brand-icon">
                            <i class="bi bi-house-heart"></i>
                        </div>
                        <h3>BHMSS</h3>
                        <p class="mb-0">Boarding House Management System</p>
                        <small><?php echo escape(getSystemSetting('campus_name', CAMPUS_NAME)); ?></small>
                    </div>
                    
                    <div class="auth-body">
                        <?php echo displayMessage(); ?>
                        
                        <?php 
                        $viewFile = VIEW_PATH . $page . '/' . basename($_SERVER['REQUEST_URI'] ?? 'login') . '.php';
                        if (isset($data['content_file']) && file_exists(VIEW_PATH . $data['content_file'])) {
                            include VIEW_PATH . $data['content_file'];
                        }
                        ?>
                        
                        <!-- Default content for login -->
                        <?php if ($title === 'Login'): ?>
                        <form method="POST" action="<?php echo BASE_URL; ?>/login">
                            <input type="hidden" name="csrf_token" value="<?php echo generateCSRFToken(); ?>">
                            
                            <div class="mb-3">
                                <label class="form-label">Email Address</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="bi bi-envelope"></i></span>
                                    <input type="email" class="form-control" name="email" required>
                                </div>
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label">Password</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="bi bi-lock"></i></span>
                                    <input type="password" class="form-control" name="password" required>
                                </div>
                            </div>
                            
                            <div class="mb-3 form-check">
                                <input type="checkbox" class="form-check-input" id="remember">
                                <label class="form-check-label" for="remember">Remember me</label>
                            </div>
                            
                            <button type="submit" class="btn btn-primary w-100">Login</button>
                        </form>
                        <?php endif; ?>
                    </div>
                    
                    <div class="auth-footer">
                        <p class="mb-2">
                            <a href="<?php echo BASE_URL; ?>/register">Register as Student</a>
                        </p>
                        <p class="mb-0">
                            <a href="<?php echo BASE_URL; ?>/register-owner">Register as Boarding House Owner</a>
                        </p>
                    </div>
                </div>
                
                <div class="text-center mt-3 text-white">
                    <small>&copy; <?php echo date('Y'); ?> BHMSS. All rights reserved.</small>
                </div>
            </div>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.querySelectorAll('.app-flash-toast').forEach(function(message) {
            document.body.appendChild(message);
            var dismissTimer;
            var dismiss = function() {
                dismissTimer = window.setTimeout(function() {
                    bootstrap.Alert.getOrCreateInstance(message).close();
                }, 6500);
            };
            var pause = function() { window.clearTimeout(dismissTimer); };
            message.addEventListener('mouseenter', pause);
            message.addEventListener('focusin', pause);
            message.addEventListener('mouseleave', dismiss);
            message.addEventListener('focusout', dismiss);
            dismiss();
        });
    </script>
</body>
</html>
