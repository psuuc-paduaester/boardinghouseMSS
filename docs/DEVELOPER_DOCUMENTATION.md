# BOARDING HOUSE MANAGEMENT SYSTEM (BHMSS)
## DEVELOPER DOCUMENTATION
### For Developers and Technical Administrators

---

**Document Version:** 2.0  
**Date:** January 2026  
**For Pangasinan State University Asingan Campus**

---

## DOCUMENT REVISION HISTORY

| Version | Date | Description | Author |
|---------|------|-------------|--------|
| 1.0 | January 2026 | Initial release | BHMSS Team |
| 2.0 | January 2026 | Enhanced with detailed technical explanations | BHMSS Team |

---

# TABLE OF CONTENTS

1. [System Overview](#1-system-overview)
2. [Project Structure](#2-project-structure)
3. [Technology Stack](#3-technology-stack)
4. [Database Schema](#4-database-schema)
5. [Installation Guide](#5-installation-guide)
6. [Configuration](#6-configuration)
7. [Architecture & Code Organization](#7-architecture--code-organization)
8. [API Endpoints](#8-api-endpoints)
9. [Security Features](#9-security-features)
10. [Code Reference](#10-code-reference)
11. [Testing Guide](#11-testing-guide)
12. [Deployment](#12-deployment)
13. [Maintenance & Troubleshooting](#13-maintenance--troubleshooting)
14. [Appendices](#14-appendices)

---

# 1. SYSTEM OVERVIEW

## 1.1 Project Description

The **Boarding House Management System (BHMSS)** is a multi-role web application designed to streamline the management of student boarding houses for Pangasinan State University Asingan Campus. The system provides a centralized platform connecting:

- **Students** - Searching, reserving, and managing boarding accommodations
- **Boarding House Owners** - Managing properties, rooms, reservations, and payments
- **Administrators** - Overseeing accreditation, verification, and generating reports

## 1.2 Core Features

### Authentication & Authorization
- Role-based access control (Student, Owner, Admin)
- Secure password hashing with bcrypt
- Session management with timeout
- CSRF token protection
- Rate limiting for login attempts

### Student Features
- Boarding house search with filters
- Interactive Leaflet map using OpenStreetMap tiles
- Reservation submission and tracking
- Payment history viewing
- Feedback and rating system

### Owner Features
- Boarding house profile management
- Room management (CRUD operations)
- Reservation approval/rejection
- Payment recording and tracking

### Admin Features
- Boarding house accreditation
- User management (approve, deactivate, delete)
- Emergency broadcast system
- Report generation
- Activity logging and audit trails

## 1.3 Target Users

| User Type | Description | Technical Access |
|-----------|-------------|------------------|
| Student | Pangasinan State University Asingan Campus enrolled students | Read/Search/Reserve |
| Owner | Boarding house property owners | Manage property/reservations |
| Admin | School administrators | Full system control |

---

# 2. PROJECT STRUCTURE

```
BHMSS/
├── .htaccess                    # Apache configuration
├── index.php                    # Main entry point
├── README.md                    # Project readme
├── SPEC.md                      # Project specification
├── config/
│   ├── config.php               # Main configuration
│   └── database.php             # Database connection class
├── controllers/
│   └── AuthController.php       # Login request handling
├── database/
│   └── schema.sql               # Complete database schema
├── includes/
│   ├── AutoUpdater.php          # Automatic data sync
│   ├── functions.php            # Helper functions
│   └── views.php                # View utilities
├── models/
│   ├── BoardingHouse.php        # Boarding house model
│   ├── Feedback.php             # Feedback model
│   ├── Notification.php        # Notification model
│   ├── Owner.php               # Owner model
│   ├── Payment.php             # Payment model
│   ├── Reservation.php         # Reservation model
│   ├── Room.php                # Room model
│   ├── Student.php             # Student model
│   └── User.php                # User model
├── views/
│   ├── home.php                # Public homepage
│   ├── admin/                  # Admin dashboard views
│   ├── auth/                   # Login/register views
│   ├── layout/                 # Layout templates
│   ├── owner/                  # Owner dashboard views
│   └── student/                # Student dashboard views
└── docs/
    ├── USER_MANUAL.md          # User documentation
    └── DEVELOPER_DOCUMENTATION.md  # This file
```

---

# 3. TECHNOLOGY STACK

## 3.1 Backend

| Component | Technology | Version |
|-----------|------------|---------|
| Language | PHP | 8.0+ |
| Database | MySQL | 5.7+ |
| Web Server | Apache (XAMPP) | - |

## 3.2 Frontend

| Component | Technology |
|-----------|------------|
| HTML | HTML5 |
| CSS | Bootstrap 5 |
| JavaScript | Vanilla JS + jQuery |
| Icons | Bootstrap Icons |
| Fonts | Google Fonts (Poppins, Inter) |

## 3.3 External Services

| Service | Purpose |
|---------|---------|
| OpenStreetMap tiles | Map display (requires Internet access; no private key) |

---

# 4. DATABASE SCHEMA

## 4.1 Database Information

- **Database Name:** `bhmss`
- **Character Set:** `utf8mb4`
- **Storage Engine:** `InnoDB`

## 4.2 Core Tables

### Users Table
```sql
CREATE TABLE users (
    id INT PRIMARY KEY AUTO_INCREMENT,
    role ENUM('student', 'owner', 'admin') NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    status ENUM('active', 'inactive', 'pending', 'rejected') DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);
```

### Students Table
```sql
CREATE TABLE students (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT UNIQUE NOT NULL,
    student_id VARCHAR(50) UNIQUE,
    first_name VARCHAR(50) NOT NULL,
    last_name VARCHAR(50) NOT NULL,
    middle_name VARCHAR(50),
    phone VARCHAR(20),
    address TEXT,
    photo VARCHAR(255),
    course VARCHAR(100),
    year_level INT,
    gender ENUM('male', 'female', 'other') DEFAULT 'other',
    date_of_birth DATE,
    is_unifast_scholar TINYINT(1) DEFAULT 0,
    residency_verified TINYINT(1) DEFAULT 0,
    verified_at DATE,
    emergency_contact_name VARCHAR(100),
    emergency_contact_phone VARCHAR(20),
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);
```

### Owners Table
```sql
CREATE TABLE owners (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT UNIQUE NOT NULL,
    first_name VARCHAR(50) NOT NULL,
    last_name VARCHAR(50) NOT NULL,
    middle_name VARCHAR(50),
    phone VARCHAR(20),
    address TEXT,
    photo VARCHAR(255),
    business_permit VARCHAR(255),
    gender ENUM('male', 'female', 'other') DEFAULT 'other',
    date_of_birth DATE,
    id_card_number VARCHAR(50),
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);
```

### Boarding Houses Table
```sql
CREATE TABLE boarding_houses (
    id INT PRIMARY KEY AUTO_INCREMENT,
    owner_id INT NOT NULL,
    name VARCHAR(150) NOT NULL,
    address TEXT NOT NULL,
    barangay VARCHAR(100),
    latitude DECIMAL(10, 8),
    longitude DECIMAL(11, 8),
    description TEXT,
    rules TEXT,
    amenities JSON,
    images JSON,
    rental_single DECIMAL(10,2),
    rental_double DECIMAL(10,2),
    rental_triple DECIMAL(10,2),
    accreditation_status ENUM('pending', 'approved', 'rejected') DEFAULT 'pending',
    accreditation_date DATE,
    is_active TINYINT(1) DEFAULT 1,
    is_within_radius TINYINT(1) DEFAULT 1,
    distance_from_campus DECIMAL(5,2),
    rating DECIMAL(3,2) DEFAULT 0,
    total_ratings INT DEFAULT 0,
    contact_person VARCHAR(100),
    contact_phone VARCHAR(20),
    FOREIGN KEY (owner_id) REFERENCES owners(id) ON DELETE CASCADE
);
```

### Rooms Table
```sql
CREATE TABLE rooms (
    id INT PRIMARY KEY AUTO_INCREMENT,
    boarding_house_id INT NOT NULL,
    room_number VARCHAR(20) NOT NULL,
    room_type ENUM('single', 'double', 'triple') NOT NULL,
    floor INT DEFAULT 1,
    capacity INT NOT NULL,
    current_occupancy INT DEFAULT 0,
    price DECIMAL(10,2) NOT NULL,
    is_available TINYINT(1) DEFAULT 1,
    amenities JSON,
    images JSON,
    description TEXT,
    FOREIGN KEY (boarding_house_id) REFERENCES boarding_houses(id) ON DELETE CASCADE
);
```

Room `images` stores the stored-image references for a room gallery. New rooms must have at least one validated photo. Owner business permits are stored privately and are only served to administrators for review.

### Reservations Table
```sql
CREATE TABLE reservations (
    id INT PRIMARY KEY AUTO_INCREMENT,
    student_id INT NOT NULL,
    boarding_house_id INT NOT NULL,
    room_id INT,
    status ENUM('pending', 'approved', 'rejected', 'cancelled', 'completed', 'expired') DEFAULT 'pending',
    move_in_date DATE,
    move_out_date DATE,
    duration_months INT DEFAULT 1,
    notes TEXT,
    admin_notes TEXT,
    approved_by INT,
    approved_at TIMESTAMP NULL,
    FOREIGN KEY (student_id) REFERENCES students(id) ON DELETE CASCADE,
    FOREIGN KEY (boarding_house_id) REFERENCES boarding_houses(id) ON DELETE CASCADE,
    FOREIGN KEY (room_id) REFERENCES rooms(id) ON DELETE SET NULL
);
```

### Payments Table
```sql
CREATE TABLE payments (
    id INT PRIMARY KEY AUTO_INCREMENT,
    reservation_id INT NOT NULL,
    student_id INT NOT NULL,
    boarding_house_id INT NOT NULL,
    amount DECIMAL(10,2) NOT NULL,
    payment_type ENUM('monthly', 'deposit', 'advance', 'other') DEFAULT 'monthly',
    month_covered DATE,
    due_date DATE NOT NULL,
    paid_date DATE,
    status ENUM('paid', 'partial', 'overdue', 'unpaid') DEFAULT 'unpaid',
    payment_method VARCHAR(50),
    reference_number VARCHAR(100),
    receipt_image VARCHAR(255),
    proof_amount DECIMAL(10,2),
    proof_image VARCHAR(255),
    proof_status ENUM('none', 'submitted', 'approved', 'rejected') DEFAULT 'none',
    proof_reviewed_by INT,
    proof_reviewed_at TIMESTAMP,
    proof_review_notes TEXT,
    approval_status ENUM('pending', 'approved', 'rejected') DEFAULT 'pending',
    notes TEXT,
    recorded_by INT,
    FOREIGN KEY (reservation_id) REFERENCES reservations(id) ON DELETE CASCADE
);
```

Owner-to-student payments follow a distinct review sequence: the owner submits a charge, an administrator approves or rejects the charge, the student submits private payment proof, and the owner confirms or rejects that proof. Administration-issued bills use the separate `admin_bills` table and are reviewed by administrators.

### Feedback Table
```sql
CREATE TABLE feedback (
    id INT PRIMARY KEY AUTO_INCREMENT,
    student_id INT NOT NULL,
    boarding_house_id INT NOT NULL,
    rating INT CHECK (rating BETWEEN 1 AND 5),
    comment TEXT,
    status ENUM('pending', 'approved', 'hidden') DEFAULT 'pending',
    admin_response TEXT,
    FOREIGN KEY (student_id) REFERENCES students(id) ON DELETE CASCADE,
    FOREIGN KEY (boarding_house_id) REFERENCES boarding_houses(id) ON DELETE CASCADE
);
```
Feedback records retain `student_id` for moderation and ownership checks. Owner-facing feedback queries must select only rating, comment, and submission date; the administrator-only feedback route is the only view that joins student identity.

### Notifications Table
```sql
CREATE TABLE notifications (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NOT NULL,
    title VARCHAR(150) NOT NULL,
    message TEXT NOT NULL,
    type ENUM('info', 'warning', 'success', 'danger', 'emergency') DEFAULT 'info',
    link VARCHAR(255),
    is_read TINYINT(1) DEFAULT 0,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);
```

### Activity Logs Table
```sql
CREATE TABLE activity_logs (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NOT NULL,
    action VARCHAR(100) NOT NULL,
    description TEXT,
    ip_address VARCHAR(45),
    user_agent TEXT,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);
```

## 4.3 Database Views

### Active Reservations View
```sql
CREATE VIEW v_active_reservations AS
SELECT r.*, s.first_name as student_first_name, s.last_name as student_last_name,
       bh.name as boarding_house_name, rm.room_number, rm.room_type
FROM reservations r
INNER JOIN students s ON r.student_id = s.id
INNER JOIN boarding_houses bh ON r.boarding_house_id = bh.id
LEFT JOIN rooms rm ON r.room_id = rm.id
WHERE r.status = 'approved';
```

---

# 5. INSTALLATION GUIDE

## 5.1 Prerequisites

| Requirement | Description |
|-------------|-------------|
| XAMPP | Apache + MySQL + PHP bundle |
| PHP Version | 8.0 or higher |
| MySQL Version | 5.7 or higher |
| Web Browser | Chrome, Firefox, Safari, or Edge |
| Internet | Required for CDN resources and OpenStreetMap tiles |

## 5.2 Installation Steps

### Step 1: Install XAMPP

1. Download XAMPP from https://www.apachefriends.org/
2. Install XAMPP with default settings
3. Start Apache and MySQL services

### Step 2: Setup Database

1. Open phpMyAdmin (http://localhost/phpmyadmin)
2. Create a new database named `bhmss`
3. Select the database
4. Click "Import" tab
5. Choose the file `database/schema.sql`
6. Click "Go" to import

### Step 3: Configure Application

1. Copy the BHMSS folder to `htdocs` directory
2. Open `config/config.php`
3. Verify database settings:
```php
define('DB_HOST', 'localhost');
define('DB_NAME', 'bhmss');
define('DB_USER', 'root');
define('DB_PASS', '');  // Empty for XAMPP default
```

### Step 4: Access the Application

1. Open browser
2. Navigate to http://localhost/BHMSS/
3. Default login credentials (change immediately):
   - **Admin:** admin@bhmss.com / password
   - **Student:** student@bhmss.com / password
   - **Owner:** owner@bhmss.com / password

---

# 6. CONFIGURATION

## 6.1 Main Configuration (config/config.php)

### Database Settings
```php
define('DB_HOST', 'localhost');
define('DB_NAME', 'bhmss');
define('DB_USER', 'root');
define('DB_PASS', '');
```

### Application Settings
```php
define('APP_NAME', 'Boarding House Management System');
define('APP_ACRONYM', 'BHMSS');
define('APP_VERSION', '1.0.0');
```

### Campus Location
```php
define('CAMPUS_NAME', 'Pangasinan State University Asingan Campus');
define('CAMPUS_LAT', '15.3456');
define('CAMPUS_LNG', '120.5874');
define('RADIUS_LIMIT', 2);  // kilometers
```

### Default Rental Prices
```php
define('DEFAULT_RENTAL_SINGLE', 1500);
define('DEFAULT_RENTAL_DOUBLE', 2500);
define('DEFAULT_RENTAL_TRIPLE', 3500);
```

### Security Settings
```php
define('PASSWORD_MIN_LENGTH', 8);
define('MAX_LOGIN_ATTEMPTS', 3);
define('LOGIN_LOCKOUT_STEP_SECONDS', 10);
define('LOGIN_LOCKOUT_MAX_SECONDS', 50);
define('LOCKOUT_DURATION', 900);  // seconds for general rate limits
define('SESSION_LIFETIME', 3600);  // seconds (1 hour)
```
Login lockouts are per account. Every three consecutive failed password attempts trigger a lockout that increases by 10 seconds per lockout, up to 50 seconds; successful login resets the escalation.

### File Upload Settings
```php
define('UPLOAD_MAX_SIZE', 5242880);  // 5MB
define('UPLOAD_PATH', 'uploads/');
```

### Interactive Map
The search page uses Leaflet with OpenStreetMap tiles. No API key is required. Internet access is needed for the CDN library and map tiles.

## 6.2 Database Connection (config/database.php)

The Database class provides:
- Singleton pattern for connection
- PDO with prepared statements
- CRUD operations
- Transaction support
- Query builder methods

---

# 7. ARCHITECTURE & CODE ORGANIZATION

## 7.1 MVC Pattern

BHMSS follows a simplified Model-View-Controller (MVC) pattern:

```
Request → index.php → Model → Database
                     ↓
                  View → Response
```

## 7.2 Entry Point (index.php)

The `index.php` file handles:
1. Session initialization
2. Configuration loading
3. Route handling
4. Controller dispatching
5. View rendering

### Route Structure
```
index.php?page=controller/action
```

## 7.3 Models

Located in `models/` directory:

| Model | Purpose |
|-------|---------|
| User.php | User authentication and management |
| Student.php | Student profile operations |
| Owner.php | Owner profile operations |
| BoardingHouse.php | Boarding house CRUD |
| Room.php | Room management |
| Reservation.php | Reservation handling |
| Payment.php | Payment tracking |
| Feedback.php | Feedback management |
| Notification.php | Notification system |

## 7.4 Views

Located in `views/` directory:

| Directory | Content |
|-----------|---------|
| admin/ | Admin dashboard pages |
| auth/ | Login and registration |
| layout/ | Header, footer, layouts |
| owner/ | Owner dashboard pages |
| student/ | Student dashboard pages |

## 7.5 Key Functions (includes/functions.php)

### Authentication
- `isLoggedIn()` - Check if user is logged in
- `hasRole($role)` - Check user role
- `requireLogin()` - Redirect if not logged in
- `requireAdmin()` - Redirect if not admin

### Security
- `generateCSRFToken()` - Generate CSRF token
- `validateCSRFToken($token)` - Validate CSRF token
- `sanitize($data)` - Sanitize input data
- `hashPassword($password)` - Hash password
- `verifyPassword($password, $hash)` - Verify password

### Utilities
- `redirect($url)` - Redirect to URL
- `showMessage($message, $type)` - Set flash message
- `formatDate($date)` - Format date for display
- `formatCurrency($amount)` - Format currency
- `calculateDistance($lat1, $lng1, $lat2, $lng2)` - Calculate distance
- `logActivity($userId, $action, $description)` - Log user activity

---

# 8. API ENDPOINTS

## 8.1 API Routes

All API endpoints are accessible via `index.php?page=api/[endpoint]`

### Admin Statistics
```
GET index.php?page=api/admin-stats
```
**Response:**
```json
{
  "total_students": 50,
  "total_boarding_houses": 10,
  "pending_accreditations": 2,
  "active_reservations": 45,
  "total_reservations": 100,
  "pending_reservations": 5,
  "total_payments": 500,
  "overdue_payments": 10
}
```

### Owner Statistics
```
GET index.php?page=api/owner-stats
```
**Response:**
```json
{
  "total_rooms": 20,
  "occupied_rooms": 15,
  "pending_reservations": 3,
  "recent_payments": 10,
  "total_earnings": 50000
}
```

### Student Statistics
```
GET index.php?page=api/student-stats
```
**Response:**
```json
{
  "total_reservations": 5,
  "active_reservations": 1,
  "pending_reservations": 0,
  "balance": 2500
}
```

### Notifications
```
GET index.php?page=api/notifications
```
**Response:**
```json
{
  "count": 3,
  "notifications": [...]
}
```

---

# 9. SECURITY FEATURES

## 9.1 Authentication Security

| Feature | Implementation |
|---------|----------------|
| Password Hashing | bcrypt (PHP password_hash) |
| Session Management | Secure session with timeout |
| Login Rate Limiting | 5 attempts, 15-minute lockout |
| Session Regeneration | session_regenerate_id() on login |

## 9.2 Input Validation

| Feature | Implementation |
|---------|----------------|
| CSRF Protection | Token-based form validation |
| SQL Injection | PDO prepared statements |
| XSS Protection | htmlspecialchars() output encoding |
| Input Sanitization | trim() and htmlspecialchars() |

## 9.3 Session Security

```php
ini_set('session.cookie_httponly', 1);
ini_set('session.cookie_secure', isset($_SERVER['HTTPS']));
ini_set('session.cookie_samesite', 'Lax');
ini_set('session.use_strict_mode', 1);
```

## 9.4 Security Headers

```
X-Content-Type-Options: nosniff
X-Frame-Options: SAMEORIGIN
X-XSS-Protection: 1; mode=block
Referrer-Policy: strict-origin-when-cross-origin
```

## 9.5 Activity Logging

All important actions are logged to the `activity_logs` table:
- User logins and logouts
- Record creations, updates, deletions
- Reservation status changes
- Payment recordings
- Profile updates

---

# 10. MAINTENANCE & TROUBLESHOOTING

## 10.1 Regular Maintenance Tasks

### Daily
- Check system logs for errors
- Monitor payment overdue status
- Review pending reservations

### Weekly
- Backup database
- Review activity logs
- Check user feedback

### Monthly
- Generate reports
- Review system performance
- Update user data as needed

## 10.2 Database Backup

### Using phpMyAdmin
1. Open phpMyAdmin
2. Select `bhmss` database
3. Click "Export" tab
4. Choose "Quick" method
5. Click "Go"
6. Save the .sql file

### Using Command Line
```bash
mysqldump -u root -p bhmss > backup_$(date +%Y%m%d).sql
```

## 10.3 Common Issues and Solutions

### Database Connection Error
```
Error: Database Connection Error
Solution: Check DB_HOST, DB_NAME, DB_USER, DB_PASS in config.php
```

### Session Not Working
```
Error: Cannot start session
Solution: Check session.save_path in php.ini is writable
```

### 403 Forbidden Error
```
Error: Access Forbidden
Solution: Check .htaccess file and Apache AllowOverride settings
```

### Images Not Loading
```
Error: Broken image icons
Solution: Check UPLOAD_PATH exists and has proper permissions
```

### Payment Overdue Not Updating
```
Error: Overdue status not automatic
Solution: Run AutoUpdater or manually update via admin panel
```

## 10.4 Log Files

### PHP Error Logs
- Location: `C:\xampp\apache\logs\error.log` (Windows)
- Location: `/var/log/apache2/error.log` (Linux)

### Application Logs
- Stored in: `activity_logs` table in database

## 10.5 Performance Optimization

### Database Indexes
The schema includes indexes for:
- Email lookups
- Role-based queries
- Status filtering
- Date range queries

### Pagination
- Default items per page: 12
- Admin items per page: 20

### Caching
No built-in caching - consider adding if needed:
- Redis or Memcached for session
- OPcache for PHP bytecode

---

# 10. CODE REFERENCE

## 10.1 Database Class Methods

The Database class in `config/database.php` provides the following methods:

### Connection Methods
```php
// Get singleton instance
$db = Database::getInstance();

// Get PDO connection
$pdo = $db->getConnection();

// Verify connection
$db->verifyConnection();
```

### Query Methods
```php
// Prepare and execute query
$db->query($sql);
$db->bind($param, $value, $type);
$db->execute();

// Fetch results
$results = $db->resultSet();    // All results
$result = $db->single();         // Single row
$count = $db->rowCount();       // Affected rows
$id = $db->lastInsertId();     // Last insert ID
```

### CRUD Operations
```php
// Select records
$users = $db->select('users', ['role' => 'admin']);

// Insert record
$id = $db->insert('users', $data);

// Update record
$db->update('users', $data, ['id' => 1]);

// Delete record
$db->delete('users', ['id' => 1]);

// Count records
$count = $db->count('users', ['status' => 'active']);

// Check if record exists
$exists = $db->exists('users', ['email' => 'test@test.com']);
```

### Transaction Methods
```php
$db->beginTransaction();
$db->commit();
$db->rollBack();
```

## 10.2 Model Classes

Each model class extends functionality for specific entities:

### User Model
```php
$user = new User();

// Authentication
$user->create($data);
$user->verifyPassword($email, $password);
$user->emailExists($email);

// Operations
$user->getById($id);
$user->getByEmail($email);
$user->updateStatus($id, $status);
$user->delete($id);
```

### Student Model
```php
$student = new Student();

$student->create($data);
$student->getById($id);
$student->getByUserId($userId);
$student->update($id, $data);
$student->verifyResidency($id);
$student->delete($id);
$student->studentIdExists($studentId);
$student->getAll($search);
```

### BoardingHouse Model
```php
$bh = new BoardingHouse();

$bh->create($data);
$bh->getById($id);
$bh->getByOwnerId($ownerId);
$bh->update($id, $data);
$bh->updateAccreditationStatus($id, $status);
$bh->delete($id);
$bh->search($search, $filters);
$bh->getAll($filters);
```

### Room Model
```php
$room = new Room();

$room->create($data);
$room->getById($id);
$room->getByBoardingHouseId($bhId);
$room->update($id, $data);
$room->updateOccupancy($id, $change);
$room->delete($id);
```

### Reservation Model
```php
$reservation = new Reservation();

$reservation->create($data);
$reservation->getById($id);
$reservation->getByStudentId($studentId);
$reservation->getByBoardingHouseId($bhId);
$reservation->approve($id, $approvedBy, $notes);
$reservation->reject($id, $approvedBy, $notes);
$reservation->cancel($id);
$reservation->delete($id);
```

### Payment Model
```php
$payment = new Payment();

$payment->create($data);
$payment->createOwnerSubmission($data);
$payment->getById($id);
$payment->getByStudentId($studentId);
$payment->getByBoardingHouseId($bhId);
$payment->submitStudentProof($id, $studentId, $amount, $method, $otherMethod, $reference, $proofImage);
$payment->reviewStudentProof($id, $decision, $ownerUserId, $notes);
$payment->updateOverdueStatus();
$payment->delete($id);
```

## 10.3 Helper Functions

### Authentication Functions
```php
// Check authentication
isLoggedIn();           // Returns true if logged in
hasRole('admin');       // Returns true if user has role
getCurrentUser();       // Returns user array or null

// Require authentication
requireLogin();         // Redirects if not logged in
requireAdmin();         // Redirects if not admin
requireOwner();         // Redirects if not owner
```

### Security Functions
```php
// CSRF Protection
generateCSRFToken();    // Returns CSRF token string
validateCSRFToken($token); // Returns boolean

// Password Security
hashPassword($password);       // Returns hashed password
verifyPassword($password, $hash); // Returns boolean
passwordNeedsRehash($hash);    // Returns boolean

// Input Sanitization
sanitize($data);      // Sanitizes string or array
escape($string);      // HTML escape for output
```

### Utility Functions
```php
// Redirection
redirect($url);        // Redirect to URL
redirectBack();       // Redirect to previous page

// Messages
showMessage($message, $type);  // Set flash message
displayMessage();    // Display flash message

// Formatting
formatDate($date, $format);           // Format date
formatDateTime($datetime);             // Format datetime
formatCurrency($amount);               // Format PHP currency
calculateDistance($lat1, $lng1, $lat2, $lng2); // Distance in km

// Status
getStatusBadge($status);  // Returns HTML badge

// Logging
logActivity($userId, $action, $description);

// Time
timeAgo($datetime);  // Returns "5 minutes ago" style string
```

### Validation Functions
```php
validateEmail($email);
validateRequired($value);
validateMinLength($value, $minLength);
validateMaxLength($value, $maxLength);
validatePassword($password);     // Returns true or array of errors
validatePhone($phone);          // Philippines format
validateDate($date, $format);
validateStudentId($studentId);
validateNumeric($value);
validateInteger($value);
validateFloat($value);
validateUrl($url);
validateArray($value);
validateInArray($value, $allowedValues);
```

### Notification Functions
```php
createNotification($userId, $title, $message, $type, $link);
markNotificationRead($id);
getNotifications($limit);
getUnreadNotificationsCount();
```

## 10.4 Route Definitions

### Public Routes
```
home                    -> views/home.php
auth/login              -> views/auth/login.php
auth/register           -> views/auth/register.php
auth/register-owner     -> views/auth/register_owner.php
```

### Student Routes (requires student role)
```
student/dashboard       -> views/student/dashboard.php
student/search          -> views/student/search.php
student/reservations    -> views/student/reservations.php
student/payments        -> views/student/payments.php
student/feedback        -> views/student/feedback.php
student/profile         -> views/student/profile.php
```

### Owner Routes (requires owner role)
```
owner/dashboard         -> views/owner/dashboard.php
owner/boarding-house   -> views/owner/boarding_house.php
owner/rooms            -> views/owner/rooms.php
owner/reservations     -> views/owner/reservations.php
owner/payments         -> views/owner/payments.php
owner/feedback         -> views/owner/feedback.php
owner/profile          -> views/owner/profile.php
```

### Admin Routes (requires admin role)
```
admin/dashboard         -> views/admin/dashboard.php
admin/boarding-houses  -> views/admin/boarding_houses.php
admin/students         -> views/admin/students.php
admin/reservations     -> views/admin/reservations.php
admin/payments         -> views/admin/payments.php
admin/feedback         -> views/admin/feedback.php
admin/emergency        -> views/admin/emergency.php
admin/reports          -> views/admin/reports.php
admin/users            -> views/admin/users.php
admin/logs             -> views/admin/logs.php
admin/settings         -> views/admin/settings.php
admin/profile          -> views/admin/profile.php
```

---

# 11. TESTING GUIDE

## 11.1 Testing Environment Setup

### Local Testing Requirements
- XAMPP with PHP 8.0+
- MySQL database
- Web browser for manual testing
- Code editor for debugging

### Test Accounts
Use these accounts for testing:

| Role | Email | Password | Purpose |
|------|-------|----------|---------|
| Admin | admin@bhmss.com | password | Test admin features |
| Student | student@bhmss.com | password | Test student features |
| Owner | owner@bhmss.com | password | Test owner features |

## 11.2 Test Scenarios

### Authentication Tests
1. **Login Tests**
   - Test successful login with valid credentials
   - Test login with invalid email
   - Test login with wrong password
   - Test login with inactive account
   - Test rate limiting after 5 failed attempts

2. **Registration Tests**
   - Test student registration with valid data
   - Test student registration with duplicate email
   - Test student registration with duplicate student ID
   - Test owner registration requires approval
   - Test password mismatch handling

3. **Session Tests**
   - Test session timeout after inactivity
   - Test session regeneration on login
   - Test logout destroys session

### Student Feature Tests
1. **Search Functionality**
   - Test search by boarding house name
   - Test search by address/barangay
   - Test filter by maximum price
   - Test filter by radius (2km)
   - Test pagination of results

2. **Reservation Tests**
   - Test reservation submission
   - Test reservation with selected room
   - Test reservation status tracking
   - Test cancellation of pending reservation

3. **Payment Tests**
   - Test payment history viewing
   - Test payment status display

### Owner Feature Tests
1. **Property Management**
   - Test boarding house creation
   - Test boarding house update
   - Test room creation/editing/deletion
   - Test accreditation workflow

2. **Reservation Management**
   - Test viewing pending reservations
   - Test approving reservation
   - Test rejecting reservation with reason
   - Test cancellation

3. **Payment Management**
   - Test recording payments
   - Test payment status updates

### Admin Feature Tests
1. **User Management**
   - Test approving owner registration
   - Test deactivating user account
   - Test reactivating user account

2. **Accreditation**
   - Test approving boarding house
   - Test rejecting boarding house

3. **Emergency Broadcast**
   - Test sending emergency notification

## 11.3 Manual Testing Checklist

### Pre-Deployment Testing
- [ ] All user roles can register successfully
- [ ] All user roles can login and logout
- [ ] Students can search and filter boarding houses
- [ ] Students can make and cancel reservations
- [ ] Owners can manage properties and rooms
- [ ] Owners can approve/reject reservations
- [ ] Owners can submit charges for admin approval and review student payment proofs
- [ ] Students can submit payment proof for approved owner charges
- [ ] Admins can issue separate bills to selected or all active students/owners
- [ ] Admins can manage all users
- [ ] Admins can approve boarding houses
- [ ] Emergency broadcast works correctly
- [ ] All pages are responsive
- [ ] No JavaScript errors in console
- [ ] All forms have proper validation

---

# 12. DEPLOYMENT

## 12.1 Production Server Requirements

### Minimum Requirements
- Web Server: Apache 2.4+ or Nginx
- PHP Version: 8.0+
- MySQL Version: 5.7+
- Disk Space: 500MB minimum

### Recommended Specifications
- RAM: 2GB minimum
- CPU: 2 cores minimum
- SSD Storage for better performance

## 12.2 Deployment Steps

### Step 1: Prepare Server
1. Install LAMP stack (Linux) or configure IIS (Windows)
2. Configure PHP 8.0+ with required extensions:
   - PDO MySQL
   - JSON
   - mbstring
   - session

### Step 2: Upload Files
1. Transfer all BHMSS files to server
2. Set correct file permissions:
   ```bash
   chmod 755 -R /var/www/html/bhmss
   chown -R www-data:www-data /var/www/html/bhmss/uploads
   chmod 750 /var/www/html/bhmss/uploads
   ```
   Do not use world-writable permissions. Grant write access only to the web-server account and only for upload directories.

### Step 3: Configure Database
1. Create database in MySQL
2. Import `database/schema.sql` into a newly created, empty database. The schema does not drop an existing database; imports into a database with existing BHMSS tables will fail rather than overwrite data.
3. Configure database access using `BHMSS_DB_HOST`, `BHMSS_DB_NAME`, `BHMSS_DB_USER`, and `BHMSS_DB_PASS` environment variables. Set `BHMSS_BASE_URL` when the detected host/script path is not the public URL.
   For an existing installation, back up the database and run `database/migrations/20261204_finalize_runtime_fields.sql` (if not previously applied), `database/migrations/20261204_live_change_detection.sql`, and each applicable, unapplied migration once. Payment-related migrations include `20261204_payment_review_and_cancellation.sql`, `20261204_payment_penalties.sql`, `20261204_admin_owner_billing.sql`, `20261205_accounts_reservations_payments.sql`, `20261205_admin_bills.sql`, `20261205_owner_payment_confirmation.sql`, and `20261205_payment_proof_amount.sql`; password recovery uses `20261205_password_reset_tokens.sql`; per-account login lockout uses `20261205_per_user_login_lockout.sql`, followed by `20261205_progressive_login_lockouts.sql`; private owner permits and room photo galleries use `20261205_business_permit_and_room_images.sql`. Do not reapply migrations that already ran; some contain non-repeatable `ALTER TABLE` statements. The live-change migration installs database triggers that increment a shared version marker, allowing signed-in pages to detect writes from any user and safely refresh. New installations should run the live-change migration after importing the schema as well.
   The PHP process also needs write access to `storage/payment_documents/` and `storage/business_permits/`; keep these directories private (direct HTTP access is denied) and do not make them world-writable. Room and property photos are served through the application; do not expose the `storage/` directory directly.

### Step 4: Update Configuration
Set environment variables in the web-server/PHP configuration (do not commit credentials). Error display is disabled by default; review the PHP error log after deployment.

Email uses authenticated SMTP. For Gmail, configure `BHMSS_SMTP_USERNAME` as the sender account, `BHMSS_SMTP_PASSWORD` as that account's 16-character Google App Password without spaces, and `BHMSS_MAIL_FROM` as its verified sender address. The defaults are `smtp.gmail.com`, port `587`, and TLS. After setting Windows environment variables, fully exit and relaunch the XAMPP Control Panel so Apache inherits them. Do not use the normal Gmail sign-in password or commit SMTP credentials.

### Step 5: Secure Installation
1. Change default admin password immediately
2. Disable test accounts or delete them
3. Configure .htaccess for production
4. Enable HTTPS/SSL certificate

## 12.3 Server-Specific Configurations

### Apache Configuration (.htaccess)
```apache
# Enable rewrite engine
RewriteEngine On

# Force HTTPS (uncomment in production)
# RewriteCond %{HTTPS} off
# RewriteRule ^(.*)$ https://%{HTTP_HOST}%{REQUEST_URI} [L,R=301]

# Protect config files
<Files "config.php">
    Order allow,deny
    Deny from all
</Files>

# Prevent directory listing
Options -Indexes
```

### PHP Configuration (php.ini)
```ini
# Session security
session.cookie_httponly = 1
session.use_only_cookies = 1
session.use_strict_mode = 1

# Error handling
display_errors = Off
log_errors = On
error_log = /var/log/php_errors.log

# File uploads
upload_max_filesize = 5M
post_max_size = 8M
```

---

# 13. MAINTENANCE & TROUBLESHOOTING

## 13.1 Regular Maintenance Schedule

### Daily Tasks
- Monitor PHP error logs
- Check for failed login attempts
- Review pending reservation queue
- Verify automated tasks ran successfully

### Weekly Tasks
- Database backup
- Review activity logs for anomalies
- Check disk space usage
- Monitor user registrations

### Monthly Tasks
- Generate and review reports
- Archive old data if needed
- Review and optimize database queries
- Update system documentation

### Quarterly Tasks
- Security audit
- Performance review
- Backup retention review
- User account audit

## 13.2 Database Maintenance

### Optimization
```sql
-- Analyze tables for better performance
ANALYZE TABLE users;
ANALYZE TABLE students;
ANALYZE TABLE boarding_houses;
ANALYZE TABLE rooms;
ANALYZE TABLE reservations;
ANALYZE TABLE payments;

-- Optimize table storage
OPTIMIZE TABLE users;
OPTIMIZE TABLE students;
-- Repeat for all tables
```

### Cleanup Old Data
```sql
-- Delete old activity logs (older than 90 days)
DELETE FROM activity_logs 
WHERE created_at < DATE_SUB(NOW(), INTERVAL 90 DAY);

-- Delete old notifications (older than 30 days)
DELETE FROM notifications 
WHERE created_at < DATE_SUB(NOW(), INTERVAL 30 DAY);
```

## 13.3 Troubleshooting Common Issues

### Issue: White Screen of Death
**Cause:** PHP fatal error
**Solution:**
1. Enable error display in config.php temporarily
2. Check PHP error logs
3. Verify database connection
4. Check for missing files

### Issue: Slow Page Load Times
**Cause:** Database queries or large data
**Solution:**
1. Run EXPLAIN on slow queries
2. Add indexes to frequently searched columns
3. Implement pagination for large datasets
4. Enable OPcache in PHP

### Issue: Session Not Persisting
**Cause:** Cookie or session configuration
**Solution:**
1. Check session.save_path is writable
2. Verify cookie domain settings
3. Check browser accepts cookies
4. Ensure session.cookie_samesite is compatible

### Issue: Payment Status Not Updating
**Cause:** AutoUpdater not running
**Solution:**
1. Manually run AutoUpdater
2. Check cron job/scheduled task
3. Update overdue payments manually via admin

### Issue: Map Tiles Not Loading
**Cause:** The browser cannot reach the Leaflet CDN or OpenStreetMap tile service
**Solution:**
1. Check the browser's Internet access and content-blocking settings
2. Confirm the deployment permits requests to `unpkg.com` and `tile.openstreetmap.org`

---

# 14. APPENDICES

## Appendix A: Default Credentials

| Role | Email | Password | Description |
|------|-------|----------|-------------|
| Admin | admin@bhmss.com | password | Full system access |
| Student | student@bhmss.com password | Test student account | |
| Owner | owner@bhmss.com | password | Test owner account |

**SECURITY WARNING:** Change all default passwords immediately after first login!

## Appendix B: File Permissions

### Required Permissions by OS

#### Linux/Unix
```bash
# Set ownership
chown -R www-data:www-data /var/www/html/bhmss

# Set directory permissions
find /var/www/html/bhmss -type d -exec chmod 755 {} \;

# Set file permissions
find /var/www/html/bhmss -type f -exec chmod 644 {} \;

# Upload directory needs write access only for the web-server account
chmod 750 /var/www/html/bhmss/uploads

# Config should be protected
chmod 600 /var/www/html/bhmss/config/config.php
```

#### Windows
1. Right-click folder → Properties → Security
2. Grant Full Control to:
   - IIS_IUSRS (for IIS)
   - NETWORK SERVICE (for Windows Server)
3. Grant Read/Write to uploads folder

## Appendix C: Database ER Diagram Reference

### Table Relationships

```
users (1) ←→ (1) students
         ←→ (1) owners

owners (1) ←→ (N) boarding_houses

boarding_houses (1) ←→ (N) rooms
                   ←→ (N) reservations
                   ←→ (N) payments
                   ←→ (N) feedback

students (1) ←→ (N) reservations
            ←→ (N) payments
            ←→ (N) feedback

reservations (1) ←→ (N) payments
```

### Indexes Created
- users: email, role, status
- students: user_id, student_id
- owners: user_id
- boarding_houses: owner_id, accreditation_status, distance_from_campus, rating
- rooms: boarding_house_id, is_available
- reservations: student_id, boarding_house_id, status, dates
- payments: reservation_id, status, due_date, month
- feedback: boarding_house_id, status
- notifications: user_id, is_read
- activity_logs: user_id, action, created

## Appendix D: PHP Extensions Required

Ensure these extensions are enabled in php.ini:
- pdo
- pdo_mysql
- json
- mbstring
- session
- curl (optional, for external APIs)
- openssl (optional, for HTTPS)

## Appendix E: Browser Compatibility

| Browser | Version | Support |
|---------|---------|---------|
| Chrome | 90+ | Full Support |
| Firefox | 88+ | Full Support |
| Safari | 14+ | Full Support |
| Edge | 90+ | Full Support |
| IE 11 | - | Not Supported |

## Appendix F: Version Information

| Component | Version |
|-----------|---------|
| BHMSS | 1.0.0 |
| PHP | 8.0+ |
| MySQL | 5.7+ |
| Bootstrap | 5.3.0 |
| jQuery | 3.7.0 |

## Appendix G: Developer Contacts

For technical support or development questions:

- **Lead Developer:** Contact School IT Department
- **Email:** admin@bhmss.com
- **Documentation:** See docs/ folder
- **Issue Reporting:** Create ticket through IT department

---

## Document Information

**Document Title:** BHMSS Developer Documentation  
**Version:** 2.0  
**Last Updated:** January 2026  
**Author:** BHMSS Development Team  
**For:** Pangasinan State University Asingan Campus

---

*This documentation is intended for developers and technical administrators. For user instructions, refer to USER_MANUAL.md*

