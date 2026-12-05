# Boarding House Management System (BHMSS)

A comprehensive web-based platform for managing student boarding houses near Pangasinan State University Asingan Campus.

## Table of Contents
- [Overview](#overview)
- [Features](#features)
- [Technology Stack](#technology-stack)
- [Project Structure](#project-structure)
- [Installation](#installation)
- [Default Login Credentials](#default-login-credentials)
- [Security Features](#security-features)
- [Database Schema](#database-schema)
- [Configuration](#configuration)
- [License](#license)

---

## Overview

BHMSS (Boarding House Management System) is a multi-role web application designed to streamline the management of boarding houses for students attending Pangasinan State University Asingan Campus. The system connects three main stakeholders:

- **Students** - Search, reserve, and manage their boarding accommodations
- **Boarding House Owners** - Manage properties, rooms, reservations, and payments

---

## Features

### For Students
- Search and filter accredited boarding houses
- Interactive Leaflet map using OpenStreetMap tiles (no private API key required)
- View boarding house details, amenities, and room availability
- Submit reservation requests with move-in dates
- Track reservation status (Pending/Approved/Rejected)
- Request payment dates, submit payment proof, and download paid receipts
- Leave feedback and ratings for boarding houses
- Update profile information
- Emergency notifications
- Verify a Gmail address by email OTP and wait for assessment and admin approval

### For Boarding House Owners
- Manage boarding house profile and details
- Set rental rates for single, double, and triple occupancy
- Add and manage rooms (capacity, type, pricing)
- View and manage reservation requests
- Approve or reject reservations with notes
- Request reservation termination and track payment reviews
- View payment and reservation reports with analytics
- View feedback and ratings from students
- Update personal profile

### For Administrators (School Admin)
- Comprehensive dashboard with analytics
- Manage boarding house accreditation (Approve/Reject)
- View and manage all students
- Verify bona fide residents (UniFAST verification)
- View all reservations across properties
- Track all payments and generate reports
- Emergency broadcast system (send to all/selected students)
- Activity logging and user management
- System settings configuration
- View activity logs

---

## Technology Stack

| Component | Technology |
|-----------|------------|
| **Backend** | PHP 8+ (Object-Oriented Programming) |
| **Database** | MySQL (XAMPP) |
| **Frontend** | HTML5, CSS3, JavaScript |
| **UI Framework** | Bootstrap 5 |
| **Maps** | Leaflet + OpenStreetMap |
| **Authentication** | bcrypt password hashing, Sessions |

---

## Project Structure

```
BHMSS/
├── config/
│   ├── config.php          # Main configuration file
│   └── database.php         # Database connection class
├── controllers/
│   └── AuthController.php      # Login request handling
├── database/
│   └── schema.sql          # Complete database schema
├── includes/
│   ├── functions.php       # Helper functions
│   └── views.php           # View utilities
├── models/
│   ├── BoardingHouse.php
│   ├── Feedback.php
│   ├── Notification.php
│   ├── Owner.php
│   ├── Payment.php
│   ├── Reservation.php
│   ├── Room.php
│   ├── Student.php
│   └── User.php
├── views/
│   ├── home.php            # Public home page
│   ├── admin/              # Admin dashboard views
│   ├── auth/               # Login/Register views
│   ├── layout/             # Layout templates (header, footer)
│   ├── owner/              # Owner dashboard views
│   └── student/            # Student dashboard views
├── .htaccess               # Apache configuration
├── index.php               # Main entry point
├── README.md               # This file
├── SPEC.md                 # Detailed specification
└── BHMSS.rar               # Project backup
```

---

## Installation

### Prerequisites
- XAMPP (Apache + MySQL) installed
- PHP 8.0 or higher
- Web browser
- Internet connection (for CDN assets and OpenStreetMap map tiles)

### Steps

1. **Start XAMPP**
   - Open XAMPP Control Panel
   - Start Apache and MySQL services

2. **Import Database**
   - Open phpMyAdmin (http://localhost/phpmyadmin)
   - Create a new database named `bhmss`
   - Click on "Import" tab
   - Select the SQL file: `database/schema.sql`
   - Click "Go" to import

3. **Configure Application**
   - The default configuration in `config/config.php` works with XAMPP defaults:
     ```php
     define('DB_HOST', 'localhost');
     define('DB_NAME', 'bhmss');
     define('DB_USER', 'root');
     define('DB_PASS', '');  // Empty password for XAMPP
     ```
   - If you need to modify settings, edit `config/config.php`

4. **Access the Application**
   - Place the BHMSS folder in your web server's htdocs folder
   - Access: http://localhost/BHMSS

5. **Upgrade an Existing Database**
   - Back up the database first. Apply each pending migration once, in this order: `20261204_finalize_runtime_fields.sql`, `20261204_payment_review_and_cancellation.sql`, `20261204_payment_penalties.sql`, `20261204_admin_owner_billing.sql`, `20261204_live_change_detection.sql`, `20261205_accounts_reservations_payments.sql`, `20261205_per_user_login_lockout.sql`, `20261205_progressive_login_lockouts.sql`, then `20261205_business_permit_and_room_images.sql`.
   - Do not run the upgrade migration on a fresh install; `database/schema.sql` already contains the current schema.
   - Ensure `storage/payment_documents/`, `storage/business_permits/`, `storage/Images/`, and `storage/Owners_PayMethod/` are writable by PHP. Payment documents and business permits remain private and are served through authenticated routes. Public property and room photos and owner QR/profile images are served through the app; do not expose the `storage/` directory directly.

6. **Configure Email Delivery**
   - Registration and password recovery send email through authenticated SMTP; PHP's default `mail()` configuration does not authenticate with Gmail.
   - For Gmail SMTP, enable 2-Step Verification on the sender account and create a Google App Password. Set these Windows environment variables for the account running Apache, then fully restart the XAMPP Control Panel and Apache:
     - `BHMSS_SMTP_USERNAME` — sender Gmail address
     - `BHMSS_SMTP_PASSWORD` — 16-character Google App Password without spaces (not the Gmail sign-in password)
     - `BHMSS_MAIL_FROM` — verified sender address, usually the same Gmail address
   - The defaults are `BHMSS_SMTP_HOST=smtp.gmail.com`, `BHMSS_SMTP_PORT=587`, and `BHMSS_SMTP_ENCRYPTION=tls`. Never store the App Password in source code or commit it.
   - New accounts remain pending until assessment and admin approval. The approved account's temporary login credentials are sent to its verified email address.

---

## Default Login Credentials

The system comes with pre-configured test accounts. The password for all accounts is: **password**

### Admin Account
| Field | Value |
|-------|-------|
| Account ID | ADMIN01 |
| Email | admin@bhmss.com |
| Password | password |

### Student Account
| Field | Value |
|-------|-------|
| Account ID | SB00001 |
| Email | student@bhmss.com |
| Password | password |
| Student ID | 20240001 |

### Owner Account
| Field | Value |
|-------|-------|
| Account ID | LL00001 |
| Email | owner@bhmss.com |
| Password | password |

Sign in with either the account ID or email address. New student IDs must contain 8–9 letters and digits only; new account IDs are generated uniquely by role.

> **Note**: Sample data including a boarding house, rooms, reservations, and payments are pre-loaded in the database for testing.

---

## Security Features

The system implements multiple security measures:

- **Password Hashing** - Uses bcrypt (PHP's password_hash) for secure password storage
- **CSRF Protection** - All forms include CSRF tokens to prevent cross-site request forgery
- **SQL Injection Prevention** - Uses PDO prepared statements throughout
- **XSS Protection** - Output encoding using htmlspecialchars
- **Session Management** - Secure session configuration with HttpOnly cookies
- **Role-Based Access Control** - Strict access control based on user roles
- **Activity Logging** - All important actions are logged for audit purposes
- **Rate Limiting** - Login attempt limiting to prevent brute force attacks
- **Input Validation** - Server-side validation for all user inputs

---

## Database Schema

### Tables

| Table | Description |
|-------|-------------|
| `users` | All system users (students, owners, admins) |
| `students` | Student profile information |
| `owners` | Boarding house owner profiles |
| `boarding_houses` | Boarding house properties |
| `rooms` | Individual rooms within boarding houses |
| `reservations` | Student reservation requests |
| `payments` | Payment records |
| `feedback` | Student ratings and comments |
| `notifications` | User notifications |
| `emergency_broadcasts` | Emergency alert records |
| `inspections` | Boarding house inspection records |
| `activity_logs` | System activity logging |
| `settings` | System configuration |
| `rate_limits` | Login attempt tracking |
| `account_sequences` | Role-specific unique account ID counters |

### Views

- `v_active_reservations` - Active reservation details
- `v_payment_summary` - Monthly payment statistics
- `v_boarding_house_stats` - Boarding house performance metrics

---

## Configuration

### Key Configuration Options (config/config.php)

```php
// Database
define('DB_HOST', 'localhost');
define('DB_NAME', 'bhmss');
define('DB_USER', 'root');
define('DB_PASS', '');

// Application
define('APP_NAME', 'Boarding House Management System');
define('APP_VERSION', '1.0.0');

// Campus Location
define('CAMPUS_NAME', 'Pangasinan State University Asingan Campus');
define('CAMPUS_LAT', '15.3456');
define('CAMPUS_LNG', '120.5874');
define('RADIUS_LIMIT', 2); // kilometers

// Default Rental Prices
define('DEFAULT_RENTAL_SINGLE', 1500);
define('DEFAULT_RENTAL_DOUBLE', 2500);
define('DEFAULT_RENTAL_TRIPLE', 3500);

// Security
define('PASSWORD_MIN_LENGTH', 8);
define('MAX_LOGIN_ATTEMPTS', 3);
define('LOGIN_LOCKOUT_STEP_SECONDS', 10);
define('LOGIN_LOCKOUT_MAX_SECONDS', 50);
define('LOCKOUT_DURATION', 900); // seconds for general rate limits

// Interactive maps use Leaflet and OpenStreetMap tiles; no map API key is required.
```

---

## Workflow

### Student Reservation Flow
1. Student logs in
2. Searches for boarding houses with filters
3. Views boarding house details and room availability
4. Submits reservation request with move-in date
5. Waits for owner approval
6. Receives notification of approval/rejection
7. Makes payments and tracks status

### Owner Management Flow
1. Owner registers and waits for admin approval
2. Once approved, logs in to owner dashboard
3. Sets up boarding house details
4. Adds rooms with pricing
5. Reviews and approves/rejects reservations
6. Submits student payment requests and tracks their status

### Admin Accreditation Flow
1. Owner registers with boarding house details
2. Admin reviews the application
3. Admin approves or rejects accreditation
4. Approved houses become visible to students

---

## License

This project is for educational purposes.

---

## Author

**Developed for Pangasinan State University Asingan Campus**

For questions or support, please contact the system administrator.

---

## Version History

| Version | Date | Description |
|---------|------|-------------|
| 1.0.0 | 2026-01-15 | Initial release |
