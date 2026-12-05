<?php
$pendingPasswordReset = $_SESSION['pending_password_reset'] ?? null;
$pendingResetEmail = is_array($pendingPasswordReset) ? (string)($pendingPasswordReset['email'] ?? '') : '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Password Recovery - BHMSS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>/assets/css/forms.css">
</head>
<body class="bg-light">
    <main class="container min-vh-100 d-flex align-items-center justify-content-center py-4">
        <section class="card shadow-sm w-100" style="max-width: 520px">
            <div class="card-body p-4 p-md-5">
                <?php echo displayMessage(); ?>
                <div class="text-center mb-4">
                    <i class="bi bi-key display-5 text-primary"></i>
                    <h1 class="h4 mt-3"><?php echo !empty($_GET['change']) ? 'Set a new password' : 'Forgot password'; ?></h1>
                    <p class="text-muted">We will send a one-time code to the email address on your active account. The code expires after 10 minutes.</p>
                </div>
                <form method="POST" action="<?php echo BASE_URL; ?>/index.php?page=auth/forgot-password<?php echo !empty($_GET['change']) ? '&amp;change=1' : ''; ?>" class="mb-4">
                    <input type="hidden" name="form_action" value="send_reset_code">
                    <input type="hidden" name="csrf_token" value="<?php echo generateCSRFToken(); ?>">
                    <?php if (!empty($_GET['change']) && !empty($_SESSION['user_email'])): ?>
                    <input type="hidden" name="email" value="<?php echo escape($_SESSION['user_email']); ?>">
                    <p class="mb-2"><strong>Account:</strong> <?php echo escape($_SESSION['user_email']); ?></p>
                    <?php else: ?>
                    <label class="form-label" for="resetEmail">Email address</label>
                    <input class="form-control mb-3" type="email" id="resetEmail" name="email" autocomplete="email" value="<?php echo escape($pendingResetEmail); ?>" required>
                    <?php endif; ?>
                    <button class="btn btn-outline-primary w-100" type="submit">Send verification code</button>
                </form>
                <?php if (!empty($pendingPasswordReset)): ?>
                <?php if ($pendingResetEmail !== ''): ?><p class="small text-muted">Enter the code sent to <?php echo escape($pendingResetEmail); ?>.</p><?php endif; ?>
                <hr>
                <form method="POST" action="<?php echo BASE_URL; ?>/index.php?page=auth/forgot-password<?php echo !empty($_GET['change']) ? '&amp;change=1' : ''; ?>">
                    <input type="hidden" name="form_action" value="reset_password">
                    <input type="hidden" name="csrf_token" value="<?php echo generateCSRFToken(); ?>">
                    <label class="form-label" for="resetOtp">Email verification code</label>
                    <input class="form-control mb-3" type="text" id="resetOtp" name="otp" inputmode="numeric" pattern="[0-9]{6}" minlength="6" maxlength="6" autocomplete="one-time-code" required>
                    <label class="form-label" for="newPassword">New password</label>
                    <div class="input-group mb-2">
                        <input class="form-control" type="password" id="newPassword" name="password" minlength="<?php echo (int)getSystemSetting('password_min_length', PASSWORD_MIN_LENGTH); ?>" maxlength="72" required>
                        <button class="btn btn-outline-secondary toggle-password" type="button" aria-label="Show password"><i class="bi bi-eye"></i></button>
                    </div>
                    <small class="form-text text-muted d-block mb-3">Use at least <?php echo (int)getSystemSetting('password_min_length', PASSWORD_MIN_LENGTH); ?> characters with uppercase, lowercase, a number, and a special character.</small>
                    <label class="form-label" for="confirmNewPassword">Confirm new password</label>
                    <input class="form-control mb-3" type="password" id="confirmNewPassword" name="confirm_password" maxlength="72" required>
                    <button class="btn btn-primary w-100" type="submit">Update password</button>
                </form>
                <?php endif; ?>
                <div class="text-center mt-3"><a href="<?php echo BASE_URL; ?>/index.php?page=auth/login"><i class="bi bi-arrow-left"></i> Back to login</a></div>
            </div>
        </section>
    </main>
    <script>
        document.querySelectorAll('.toggle-password').forEach(function(button) {
            button.addEventListener('click', function() {
                var input = document.getElementById('newPassword');
                var visible = input.type === 'password';
                input.type = visible ? 'text' : 'password';
                button.setAttribute('aria-label', visible ? 'Hide password' : 'Show password');
                button.querySelector('i').className = visible ? 'bi bi-eye-slash' : 'bi bi-eye';
            });
        });
    </script>
</body>
</html>
