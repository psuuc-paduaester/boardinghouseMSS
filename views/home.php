<?php $campusLabel = trim((string)getSystemSetting('campus_name', CAMPUS_NAME), " ."); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Boarding House Management System - BHMSS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>/assets/css/forms.css">
    <style>
        :root {
            --primary: #003366;
            --primary-dark: #002244;
            --secondary: #FDB913;
            --accent: #FFD700;
            --accent-light: #FFE680;
        }
        
        html {
            scroll-behavior: smooth;
        }
        
        body {
            font-family: 'Inter', sans-serif;
            background: #f8f9fa;
            overflow-x: hidden;
        }
        
        h1, h2, h3, h4, h5, h6 { font-family: 'Poppins', sans-serif; }
        
        /* Navbar Styles */
        .navbar {
            background: white;
            box-shadow: 0 2px 15px rgba(0,0,0,0.08);
            transition: all 0.3s ease;
        }
        
        .navbar.scrolled {
            box-shadow: 0 4px 20px rgba(0,0,0,0.1);
        }
        
        .navbar-brand {
            font-family: 'Poppins', sans-serif;
            font-weight: 700;
            color: var(--primary) !important;
            font-size: 1.5rem;
        }
        
        .navbar-brand i {
            color: var(--primary);
        }
        
        .nav-link {
            font-weight: 500;
            color: #555 !important;
            transition: color 0.3s ease;
            position: relative;
        }
        
        .nav-link:hover {
            color: var(--primary) !important;
        }
        
        .nav-link::after {
            content: '';
            position: absolute;
            width: 0;
            height: 2px;
            bottom: 0;
            left: 50%;
            background: var(--primary);
            transition: all 0.3s ease;
            transform: translateX(-50%);
        }
        
        .nav-link:hover::after {
            width: 80%;
        }
        
        /* Button Styles */
        .btn-primary {
            background-color: var(--primary);
            border-color: var(--primary);
            padding: 10px 25px;
            font-weight: 500;
            border-radius: 8px;
            transition: all 0.3s ease;
        }
        
        .btn-primary:hover {
            background-color: var(--primary-dark);
            border-color: var(--primary-dark);
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0, 51, 102, 0.3);
        }
        
        .btn-outline-primary {
            color: var(--primary);
            border-color: var(--primary);
            padding: 10px 25px;
            font-weight: 500;
            border-radius: 8px;
            transition: all 0.3s ease;
        }
        
        .btn-outline-primary:hover {
            background-color: var(--primary);
            border-color: var(--primary);
            transform: translateY(-2px);
        }
        
        .btn-light {
            color: var(--primary);
            font-weight: 500;
            border-radius: 8px;
            padding: 12px 30px;
            transition: all 0.3s ease;
        }
        
        .btn-light:hover {
            background-color: var(--accent);
            border-color: var(--accent);
            transform: translateY(-2px);
            box-shadow: 0 5px 20px rgba(253, 185, 19, 0.4);
        }
        
        .btn-outline-light {
            border-radius: 8px;
            padding: 12px 30px;
            font-weight: 500;
            transition: all 0.3s ease;
        }
        
        .btn-outline-light:hover {
            background: rgba(255,255,255,0.2);
            transform: translateY(-2px);
        }
        
        /* Hero Section */
        .hero {
            background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%);
            padding: 100px 0;
            color: white;
            position: relative;
            overflow: hidden;
        }
        
        .hero::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -20%;
            width: 600px;
            height: 600px;
            background: rgba(255,255,255,0.05);
            border-radius: 50%;
            animation: float 6s ease-in-out infinite;
        }
        
        .hero::after {
            content: '';
            position: absolute;
            bottom: -30%;
            left: -10%;
            width: 400px;
            height: 400px;
            background: rgba(255,255,255,0.03);
            border-radius: 50%;
            animation: float 8s ease-in-out infinite reverse;
        }
        
        @keyframes float {
            0%, 100% { transform: translateY(0) rotate(0deg); }
            50% { transform: translateY(-30px) rotate(5deg); }
        }
        
        .hero h1 {
            animation: fadeInUp 0.8s ease-out;
        }
        
        .hero p {
            animation: fadeInUp 0.8s ease-out 0.2s both;
        }
        
        .hero .btn-group {
            animation: fadeInUp 0.8s ease-out 0.4s both;
        }
        
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        .hero-icon {
            animation: fadeInUp 0.8s ease-out 0.3s both;
            text-shadow: 0 10px 30px rgba(0,0,0,0.2);
        }
        
        /* Feature Cards */
        .feature-card {
            background: white;
            border-radius: 16px;
            padding: 35px 30px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.05);
            transition: all 0.4s ease;
            height: 100%;
            border: 1px solid rgba(0,0,0,0.05);
        }
        
        .feature-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 40px rgba(0,0,0,0.1);
        }
        
        .feature-icon {
            width: 70px;
            height: 70px;
            border-radius: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.75rem;
            margin-bottom: 25px;
            transition: all 0.3s ease;
        }
        
        .feature-card:hover .feature-icon {
            transform: scale(1.1) rotate(5deg);
        }
        
        .feature-card h5 {
            font-weight: 600;
            margin-bottom: 15px;
            color: #333;
        }
        
        .feature-card p {
            color: #666;
            line-height: 1.7;
        }
        
        /* About Section */
        .about-section {
            padding: 80px 0;
            background: white;
        }
        
        .about-section h2 {
            font-size: 2.5rem;
            font-weight: 700;
            color: var(--primary);
            margin-bottom: 20px;
        }
        
        .about-section p {
            color: #666;
            line-height: 1.8;
            font-size: 1.05rem;
        }
        
        .about-list li {
            color: #555;
            margin-bottom: 12px;
            font-size: 1.05rem;
        }
        
        .about-list i {
            color: var(--primary);
        }
        
        .highlight-card {
            border: none;
            border-radius: 20px;
            box-shadow: 0 10px 40px rgba(0, 51, 102, 0.15) !important;
            overflow: hidden;
        }
        
        .highlight-card .card-body {
            padding: 35px;
        }
        
        .highlight-card h5 {
            color: var(--primary);
            font-weight: 600;
            margin-bottom: 25px;
        }
        
        .highlight-card h3 {
            font-size: 2.5rem;
            font-weight: 700;
            color: var(--primary);
            transition: all 0.3s ease;
        }
        
        .highlight-card:hover h3 {
            transform: scale(1.1);
        }
        
        /* Stats Section */
        .stats-section {
            background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%);
            padding: 80px 0;
            color: white;
            position: relative;
        }
        
        .stats-section::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg fill='%23ffffff' fill-opacity='0.05'%3E%3Cpath d='M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E");
        }
        
        .stats-section .stat-item {
            transition: all 0.3s ease;
        }
        
        .stats-section .stat-item:hover {
            transform: translateY(-5px);
        }
        
        .stats-section i {
            opacity: 0.9;
            margin-bottom: 15px;
        }
        
        .stats-section h3 {
            font-size: 2.5rem;
            font-weight: 700;
            margin-bottom: 5px;
        }
        
        .stats-section p {
            opacity: 0.9;
            font-size: 1.1rem;
        }
        
        /* Footer */
        .footer {
            background: #1a1a1a;
            color: white;
            padding: 60px 0 30px;
        }
        
        .footer h5 {
            font-weight: 600;
            margin-bottom: 20px;
            color: var(--accent);
        }
        
        .footer a {
            color: rgba(255,255,255,0.6);
            text-decoration: none;
            transition: all 0.3s ease;
            display: inline-block;
            margin-bottom: 8px;
        }
        
        .footer a:hover {
            color: var(--accent);
            transform: translateX(5px);
        }
        
        .footer .social-links a {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 40px;
            height: 40px;
            background: rgba(255,255,255,0.1);
            border-radius: 50%;
            margin-right: 10px;
            transition: all 0.3s ease;
        }
        
        .footer .social-links a:hover {
            background: var(--primary);
            transform: translateY(-3px);
        }
        
        .footer-bottom {
            border-top: 1px solid rgba(255,255,255,0.1);
            padding-top: 25px;
            margin-top: 40px;
        }
        
        /* Responsive */
        @media (max-width: 768px) {
            .hero {
                padding: 60px 0;
                text-align: center;
            }
            
            .hero h1 {
                font-size: 2rem;
            }
            
            .about-section h2 {
                font-size: 2rem;
            }
            
            .stats-section h3 {
                font-size: 2rem;
            }
        }
    </style>
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-light bg-white sticky-top">
        <div class="container">
            <a class="navbar-brand" href="<?php echo BASE_URL; ?>">
                <i class="bi bi-house-heart me-2"></i>BHMSS
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link" href="#features">Features</a></li>
                    <li class="nav-item"><a class="nav-link" href="#about">About</a></li>
                    <li class="nav-item"><a class="nav-link" href="#contact">Contact</a></li>
                </ul>
                <div class="ms-lg-3">
                    <a href="<?php echo BASE_URL; ?>/index.php?page=auth/login" class="btn btn-outline-primary me-2">Login</a>
                    <div class="btn-group">
                        <button class="btn btn-primary dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">Register</button>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li><a class="dropdown-item" href="<?php echo BASE_URL; ?>/index.php?page=auth/register"><i class="bi bi-mortarboard me-2"></i>Student</a></li>
                            <li><a class="dropdown-item" href="<?php echo BASE_URL; ?>/index.php?page=auth/register-owner"><i class="bi bi-house me-2"></i>Boarding-house owner</a></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6">
                    <h1 class="display-4 fw-bold mb-4">Boarding House Management System</h1>
                    <p class="lead mb-4">A centralized platform connecting students, school administration, and accredited boarding house owners near <?php echo escape($campusLabel); ?>.</p>
                    <div class="d-flex flex-wrap gap-3">
                        <a href="<?php echo BASE_URL; ?>/index.php?page=auth/register" class="btn btn-light btn-lg"><i class="bi bi-mortarboard me-2"></i>Register as Student</a>
                        <a href="<?php echo BASE_URL; ?>/index.php?page=auth/register-owner" class="btn btn-outline-light btn-lg"><i class="bi bi-house me-2"></i>Register as Owner</a>
                        <a href="#features" class="btn btn-outline-light btn-lg">Learn More</a>
                    </div>
                </div>
                <div class="col-lg-6 text-center mt-4 mt-lg-0">
                    <i class="bi bi-house-heart display-1 opacity-75"></i>
                </div>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section id="features" class="py-5">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="fw-bold">System Features</h2>
                <p class="text-muted">Comprehensive management for everyone</p>
            </div>
            
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="feature-card">
                        <div class="feature-icon bg-primary bg-opacity-10 text-primary">
                            <i class="bi bi-people"></i>
                        </div>
                        <h5>For Students</h5>
                        <p class="text-muted">Search and filter accredited boarding houses, submit reservations, track payments, and receive updates.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="feature-card">
                        <div class="feature-icon bg-secondary bg-opacity-10 text-secondary">
                            <i class="bi bi-house"></i>
                        </div>
                        <h5>For Owners</h5>
                        <p class="text-muted">Manage your boarding house, update availability, accept reservations, and track payments all in one place.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="feature-card">
                        <div class="feature-icon bg-info bg-opacity-10 text-info">
                            <i class="bi bi-shield-check"></i>
                        </div>
                        <h5>For Administrators</h5>
                        <p class="text-muted">Verify accreditation, manage users, generate reports, and send emergency broadcasts to all stakeholders.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- About Section -->
    <section id="about" class="about-section">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6">
                    <h2 class="fw-bold mb-4">About BHMSS</h2>
                    <p>The Boarding House Management System is designed to streamline the process of finding and managing boarding houses for students of <?php echo escape($campusLabel); ?>.</p>
                    <p>Our system ensures that all boarding houses are verified and accredited, providing a safe and secure environment for students.</p>
                    <ul class="list-unstyled">
                        <li class="mb-2"><i class="bi bi-check-circle text-primary me-2"></i>Verified Boarding Houses</li>
                        <li class="mb-2"><i class="bi bi-check-circle text-primary me-2"></i>Interactive Map View</li>
                        <li class="mb-2"><i class="bi bi-check-circle text-primary me-2"></i>Real-time Payment Tracking</li>
                        <li class="mb-2"><i class="bi bi-check-circle text-primary me-2"></i>UniFAST Scholar Support</li>
                    </ul>
                </div>
                <div class="col-lg-6 text-center mt-4 mt-lg-0">
                    <div class="card border-0 shadow-lg">
                        <div class="card-body p-4">
                            <h5 class="card-title mb-3">Key Highlights</h5>
                            <div class="row text-center">
                                <div class="col-6 mb-3">
                                    <h3 class="text-primary fw-bold"><?php echo escape($homeStats['radius']); ?>km</h3>
                                    <small class="text-muted">Radius from Campus</small>
                                </div>
                                <div class="col-6 mb-3">
                                    <h3 class="text-primary fw-bold"><?php echo (int)$homeStats['houses']; ?></h3>
                                    <small class="text-muted">Accredited Houses</small>
                                </div>
                                <div class="col-6">
                                    <h3 class="text-primary fw-bold"><?php echo (int)$homeStats['students']; ?></h3>
                                    <small class="text-muted">Active Students</small>
                                </div>
                                <div class="col-6">
                                    <h3 class="text-primary fw-bold"><?php echo (int)$homeStats['rooms']; ?></h3>
                                    <small class="text-muted">Available Rooms</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Stats Section -->
    <section class="stats-section">
        <div class="container">
            <div class="row text-center">
                <div class="col-md-3 mb-3">
                    <i class="bi bi-building display-4 mb-2"></i>
                    <h3><?php echo (int)$homeStats['houses']; ?></h3>
                    <p>Accredited Houses</p>
                </div>
                <div class="col-md-3 mb-3">
                    <i class="bi bi-people display-4 mb-2"></i>
                    <h3><?php echo (int)$homeStats['students']; ?></h3>
                    <p>Active Students</p>
                </div>
                <div class="col-md-3 mb-3">
                    <i class="bi bi-geo-alt display-4 mb-2"></i>
                    <h3><?php echo (int)$homeStats['rooms']; ?></h3>
                    <p>Available Rooms</p>
                </div>
                <div class="col-md-3 mb-3">
                    <i class="bi bi-shield-check display-4 mb-2"></i>
                    <h3><?php echo escape($homeStats['radius']); ?>km</h3>
                    <p>Radius Coverage</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer" id="contact">
        <div class="container">
            <div class="row">
                <div class="col-lg-4 mb-4">
                    <h5>BHMSS</h5>
                    <p>Boarding House Management System for <?php echo escape($campusLabel); ?>.</p>
                </div>
                <div class="col-lg-4 mb-4">
                    <h5>Quick Links</h5>
                    <ul class="list-unstyled">
                        <li><a href="#about">About Us</a></li>
                        <li><a href="#contact">Contact</a></li>
                        <li><a href="<?php echo BASE_URL; ?>/index.php?page=auth/register">Register</a></li>
                        <li><a href="<?php echo BASE_URL; ?>/index.php?page=auth/login">Login</a></li>
                    </ul>
                </div>
                <div class="col-lg-4 mb-4">
                    <h5>Contact Us</h5>
                    <p><i class="bi bi-geo-alt me-2"></i><?php echo escape($campusLabel); ?></p>
                    <p><i class="bi bi-phone me-2"></i><a href="tel:<?php echo rawurlencode((string)getSystemSetting('emergency_contact', '')); ?>"><?php echo escape(getSystemSetting('emergency_contact', '')); ?></a></p>
                </div>
            </div>
            <hr class="bg-secondary">
            <div class="text-center">
                <p class="mb-0">&copy; <?php echo date('Y'); ?> BHMSS. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
