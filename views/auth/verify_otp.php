<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Email Verification - BHMSS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>/assets/css/forms.css">
</head>
<body class="bg-light">
    <main class="container min-vh-100 d-flex align-items-center justify-content-center py-4">
        <section class="card shadow-sm w-100" style="max-width: 460px">
            <div class="card-body p-4 p-md-5">
                <?php echo displayMessage(); ?>
                <div class="text-center mb-4">
                    <i class="bi bi-envelope-check display-5 text-primary"></i>
                    <h1 class="h4 mt-3">Verify your email</h1>
                    <p class="text-muted">Enter the 6-digit code sent to your Gmail address. The code expires in 10 minutes.</p>
                </div>
                <form method="POST" action="<?php echo BASE_URL; ?>/index.php?page=auth/verify-otp">
                    <input type="hidden" name="csrf_token" value="<?php echo generateCSRFToken(); ?>">
                    <label class="form-label" for="otp">Verification code</label>
                    <input class="form-control form-control-lg text-center mb-3" id="otp" name="otp" inputmode="numeric" pattern="[0-9]{6}" minlength="6" maxlength="6" autocomplete="one-time-code" required>
                    <button class="btn btn-primary w-100" type="submit">Verify and submit registration</button>
                </form>
                <div class="text-center mt-3"><a href="<?php echo BASE_URL; ?>/index.php?page=auth/login"><i class="bi bi-arrow-left"></i> Back to login</a></div>
            </div>
        </section>
    </main>
</body>
</html>
