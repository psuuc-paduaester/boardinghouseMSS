-- Boarding House Management System Database Schema
-- For Pangasinan State University Asingan Campus

-- Create the database only when it does not exist. This import never drops existing user data.
CREATE DATABASE IF NOT EXISTS bhmss;
USE bhmss;

-- Users table (all roles)
CREATE TABLE users (
    id INT PRIMARY KEY AUTO_INCREMENT,
    role ENUM('student', 'owner', 'admin') NOT NULL,
    account_code VARCHAR(20) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    status ENUM('active', 'inactive', 'pending', 'rejected') DEFAULT 'pending',
    failed_login_attempts TINYINT UNSIGNED NOT NULL DEFAULT 0,
    login_locked_until DATETIME NULL,
    login_lockout_level TINYINT UNSIGNED NOT NULL DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    UNIQUE KEY uq_users_account_code (account_code),
    INDEX idx_email (email),
    INDEX idx_role (role),
    INDEX idx_status (status)
) ENGINE=InnoDB;

CREATE TABLE account_sequences (
    role ENUM('student', 'owner', 'admin') PRIMARY KEY,
    last_value INT UNSIGNED NOT NULL DEFAULT 0
) ENGINE=InnoDB;

-- Short-lived, one-time codes for password recovery.
CREATE TABLE password_reset_tokens (
    user_id INT PRIMARY KEY,
    token_hash VARCHAR(255) NOT NULL,
    expires_at DATETIME NOT NULL,
    attempts TINYINT UNSIGNED NOT NULL DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_password_reset_expiry (expires_at)
) ENGINE=InnoDB;

-- Students table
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
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_user_id (user_id),
    INDEX idx_student_id (student_id)
) ENGINE=InnoDB;

-- Boarding House Owners table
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
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_user_id (user_id)
) ENGINE=InnoDB;

-- Boarding Houses table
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
    gcash_qr_image VARCHAR(255) NULL,
    bank_qr_image VARCHAR(255) NULL,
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
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (owner_id) REFERENCES owners(id) ON DELETE CASCADE,
    INDEX idx_owner_id (owner_id),
    INDEX idx_accreditation (accreditation_status),
    INDEX idx_distance (distance_from_campus),
    INDEX idx_rating (rating)
) ENGINE=InnoDB;

-- Rooms table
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
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (boarding_house_id) REFERENCES boarding_houses(id) ON DELETE CASCADE,
    INDEX idx_boarding_house (boarding_house_id),
    INDEX idx_availability (is_available),
    UNIQUE KEY unique_room (boarding_house_id, room_number)
) ENGINE=InnoDB;

-- Reservations table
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
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (student_id) REFERENCES students(id) ON DELETE CASCADE,
    FOREIGN KEY (boarding_house_id) REFERENCES boarding_houses(id) ON DELETE CASCADE,
    FOREIGN KEY (room_id) REFERENCES rooms(id) ON DELETE SET NULL,
    FOREIGN KEY (approved_by) REFERENCES users(id) ON DELETE SET NULL,
    INDEX idx_student (student_id),
    INDEX idx_boarding_house (boarding_house_id),
    INDEX idx_status (status),
    INDEX idx_dates (move_in_date, move_out_date)
) ENGINE=InnoDB;

-- Payments table
CREATE TABLE payments (
    id INT PRIMARY KEY AUTO_INCREMENT,
    target_role ENUM('student', 'owner') NOT NULL DEFAULT 'student',
    reservation_id INT NULL,
    student_id INT NULL,
    owner_id INT NULL,
    boarding_house_id INT NOT NULL,
    amount DECIMAL(10,2) NOT NULL,
    amount_paid DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    penalty_amount DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    penalty_note VARCHAR(500),
    penalty_applied_by INT,
    penalty_applied_at TIMESTAMP NULL,
    penalty_cancelled_by INT,
    penalty_cancelled_at TIMESTAMP NULL,
    penalty_cancel_reason VARCHAR(500),
    payment_type ENUM('monthly', 'deposit', 'advance', 'other') DEFAULT 'monthly',
    month_covered DATE,
    due_date DATE NOT NULL,
    paid_date DATE,
    status ENUM('paid', 'partial', 'overdue', 'unpaid', 'cancelled') DEFAULT 'unpaid',
    approval_status ENUM('pending', 'approved', 'rejected', 'cancelled') NOT NULL DEFAULT 'approved',
    reviewed_by INT,
    reviewed_at TIMESTAMP NULL,
    review_notes TEXT,
    payment_method VARCHAR(50),
    reference_number VARCHAR(100),
    receipt_image VARCHAR(255),
    proof_image VARCHAR(255),
    proof_amount DECIMAL(10,2) NULL,
    proof_status ENUM('none', 'submitted', 'approved', 'rejected') NOT NULL DEFAULT 'none',
    proof_reviewed_by INT NULL,
    proof_reviewed_at TIMESTAMP NULL,
    proof_review_notes TEXT NULL,
    notes TEXT,
    recorded_by INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (reservation_id) REFERENCES reservations(id) ON DELETE CASCADE,
    FOREIGN KEY (student_id) REFERENCES students(id) ON DELETE CASCADE,
    FOREIGN KEY (owner_id) REFERENCES owners(id) ON DELETE CASCADE,
    FOREIGN KEY (boarding_house_id) REFERENCES boarding_houses(id) ON DELETE CASCADE,
    FOREIGN KEY (recorded_by) REFERENCES users(id) ON DELETE SET NULL,
    FOREIGN KEY (reviewed_by) REFERENCES users(id) ON DELETE SET NULL,
    FOREIGN KEY (proof_reviewed_by) REFERENCES users(id) ON DELETE SET NULL,
    FOREIGN KEY (penalty_applied_by) REFERENCES users(id) ON DELETE SET NULL,
    FOREIGN KEY (penalty_cancelled_by) REFERENCES users(id) ON DELETE SET NULL,
    INDEX idx_reservation (reservation_id),
    INDEX idx_payment_recipient (target_role, student_id, owner_id),
    INDEX idx_status (status),
    INDEX idx_payment_approval (approval_status),
    INDEX idx_due_date (due_date),
    INDEX idx_payment_proof_status (proof_status),
    INDEX idx_month (month_covered)
) ENGINE=InnoDB;

-- Administration bills are separate from owner-to-student charges.
CREATE TABLE admin_bills (
    id INT PRIMARY KEY AUTO_INCREMENT,
    batch_token CHAR(32) NOT NULL,
    recipient_user_id INT NOT NULL,
    created_by INT NULL,
    title VARCHAR(150) NOT NULL,
    description TEXT,
    amount DECIMAL(10,2) NOT NULL,
    amount_paid DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    due_date DATE NOT NULL,
    status ENUM('unpaid', 'overdue', 'paid', 'cancelled') NOT NULL DEFAULT 'unpaid',
    payment_method VARCHAR(50),
    payment_method_other VARCHAR(100),
    reference_number VARCHAR(100),
    proof_image VARCHAR(255),
    proof_status ENUM('none', 'submitted', 'approved', 'rejected') NOT NULL DEFAULT 'none',
    paid_date DATE,
    reviewed_by INT NULL,
    reviewed_at TIMESTAMP NULL,
    review_notes TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (recipient_user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE SET NULL,
    FOREIGN KEY (reviewed_by) REFERENCES users(id) ON DELETE SET NULL,
    UNIQUE KEY uq_admin_bill_batch_recipient (batch_token, recipient_user_id),
    INDEX idx_admin_bill_recipient_status (recipient_user_id, status),
    INDEX idx_admin_bill_proof_status (proof_status, status),
    INDEX idx_admin_bill_due_date (due_date)
) ENGINE=InnoDB;

-- Feedback & Ratings table
CREATE TABLE feedback (
    id INT PRIMARY KEY AUTO_INCREMENT,
    student_id INT NOT NULL,
    boarding_house_id INT NOT NULL,
    rating INT CHECK (rating BETWEEN 1 AND 5),
    comment TEXT,
    status ENUM('pending', 'approved', 'hidden') DEFAULT 'pending',
    admin_response TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (student_id) REFERENCES students(id) ON DELETE CASCADE,
    FOREIGN KEY (boarding_house_id) REFERENCES boarding_houses(id) ON DELETE CASCADE,
    INDEX idx_boarding_house (boarding_house_id),
    INDEX idx_status (status)
) ENGINE=InnoDB;

-- Notifications table
CREATE TABLE notifications (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NOT NULL,
    title VARCHAR(150) NOT NULL,
    message TEXT NOT NULL,
    type ENUM('info', 'warning', 'success', 'danger', 'emergency') DEFAULT 'info',
    link VARCHAR(255),
    is_read TINYINT(1) DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_user (user_id),
    INDEX idx_read (is_read)
) ENGINE=InnoDB;

-- Emergency Broadcasts table
CREATE TABLE emergency_broadcasts (
    id INT PRIMARY KEY AUTO_INCREMENT,
    admin_id INT NOT NULL,
    title VARCHAR(150) NOT NULL,
    message TEXT NOT NULL,
    target_type ENUM('all', 'location', 'boarding_house', 'student', 'owner') DEFAULT 'all',
    target_id INT,
    status ENUM('sent', 'pending', 'failed') DEFAULT 'pending',
    sent_at TIMESTAMP NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (admin_id) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_target (target_type, target_id)
) ENGINE=InnoDB;

-- Inspections table
CREATE TABLE inspections (
    id INT PRIMARY KEY AUTO_INCREMENT,
    boarding_house_id INT NOT NULL,
    inspector_name VARCHAR(100),
    inspection_date DATE,
    status ENUM('scheduled', 'completed', 'failed') DEFAULT 'scheduled',
    findings TEXT,
    recommendations TEXT,
    rating INT CHECK (rating BETWEEN 1 AND 10),
    next_inspection_date DATE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (boarding_house_id) REFERENCES boarding_houses(id) ON DELETE CASCADE,
    INDEX idx_status (status),
    INDEX idx_date (inspection_date)
) ENGINE=InnoDB;

-- Activity Logs table
CREATE TABLE activity_logs (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NOT NULL,
    action VARCHAR(100) NOT NULL,
    description TEXT,
    ip_address VARCHAR(45),
    user_agent TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_user (user_id),
    INDEX idx_action (action),
    INDEX idx_created (created_at)
) ENGINE=InnoDB;

-- Incremented by database triggers installed by the live-change-detection migration.
CREATE TABLE app_change_version (
    id TINYINT UNSIGNED NOT NULL PRIMARY KEY,
    version BIGINT UNSIGNED NOT NULL DEFAULT 1,
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

INSERT INTO app_change_version (id, version) VALUES (1, 1);

-- System Settings table
CREATE TABLE settings (
    id INT PRIMARY KEY AUTO_INCREMENT,
    setting_key VARCHAR(50) UNIQUE NOT NULL,
    setting_value TEXT,
    setting_type VARCHAR(20) DEFAULT 'string',
    description VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Rate Limits table (for login attempts)
CREATE TABLE rate_limits (
    id INT PRIMARY KEY AUTO_INCREMENT,
    ip_address VARCHAR(45) NOT NULL,
    action VARCHAR(50) NOT NULL,
    attempts INT DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_ip_action (ip_address, action),
    INDEX idx_created (created_at)
) ENGINE=InnoDB;

-- Insert default settings
INSERT INTO settings (setting_key, setting_value, setting_type, description) VALUES
('system_name', 'Boarding House Management System', 'string', 'System name'),
('system_acronym', 'BHMSS', 'string', 'System acronym'),
('campus_name', 'Pangasinan State University Asingan Campus', 'string', 'Campus name'),
('campus_lat', '15.9870', 'string', 'Campus latitude'),
('campus_lng', '120.6700', 'string', 'Campus longitude'),
('radius_limit', '2', 'integer', 'Radius limit in km'),
('default_rental_single', '1500', 'integer', 'Default single room rental'),
('default_rental_double', '2500', 'integer', 'Default double room rental'),
('default_rental_triple', '3500', 'integer', 'Default triple room rental'),
('session_lifetime', '3600', 'integer', 'Session inactivity lifetime in seconds'),
('max_login_attempts', '3', 'integer', 'Maximum login failures before lockout'),
('lockout_duration', '900', 'integer', 'Login lockout duration in seconds'),
('password_min_length', '8', 'integer', 'Minimum password length'),
('currency', 'PHP', 'string', 'Currency code'),
('timezone', 'Asia/Manila', 'string', 'Timezone'),
('maintenance_mode', '0', 'boolean', 'Maintenance mode status'),
('emergency_contact', '09123456789', 'string', 'Emergency contact number');

-- Insert admin user (password: password)
-- Default admin credentials: admin@bhmss.com / password
INSERT INTO users (id, role, account_code, email, password, status) VALUES
(1, 'admin', 'ADMIN01', 'admin@bhmss.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'active');

-- Insert admin profile
INSERT INTO owners (id, user_id, first_name, last_name, phone, address) VALUES
(1, 1, 'System', 'Administrator', '09123456789', 'Pangasinan State University Asingan Campus');

-- Sample student user for testing (password: password)
INSERT INTO users (role, account_code, email, password, status) VALUES
('student', 'SB00001', 'student@bhmss.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'active');

INSERT INTO students (user_id, student_id, first_name, last_name, middle_name, phone, address, course, year_level) VALUES
(2, '2024-0001', 'Juan', 'Dela Cruz', 'M.', '09123456780', 'Asingan, Pangasinan', 'BSIT', 3);

-- Sample boarding house owner for testing (password: password)
-- IMPORTANT: owner@bhmss.com is specifically for Santos Boarding House
-- Each new boarding house must have its own unique email and password
INSERT INTO users (id, role, account_code, email, password, status) VALUES
(3, 'owner', 'LL00001', 'owner@bhmss.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'active');

INSERT INTO account_sequences (role, last_value) VALUES
('student', 1),
('owner', 1),
('admin', 1);

INSERT INTO owners (id, user_id, first_name, last_name, phone, address) VALUES
(2, 3, 'Maria', 'Santos', '09123456781', 'Asingan, Pangasinan');

-- Sample boarding house
INSERT INTO boarding_houses (owner_id, name, address, barangay, latitude, longitude, description, rules, amenities, rental_single, rental_double, rental_triple, accreditation_status, accreditation_date, is_active, is_within_radius, distance_from_campus, rating, total_ratings, contact_person, contact_phone) VALUES
(2, 'Santos Boarding House', 'Asingan, Pangasinan', 'Asingan', '15.9942', '120.6700', 'A comfortable and affordable boarding house near Pangasinan State University Asingan Campus. We provide a safe and peaceful environment for students.', '1. No smoking inside the premises\n2. No pets allowed\n3. Curfew at 10 PM on weekdays\n4. Keep noise levels low\n5. Respect other tenants', 
'["WiFi", "Free Parking", "CCTV", "Common Area", "Kitchen", "Laundry Area", "Security Guard"]',
1500, 2500, 3500, 'approved', '2024-01-15', 1, 1, 0.8, 4.5, 10, 'Maria Santos', '09123456781');

-- Sample rooms
INSERT INTO rooms (boarding_house_id, room_number, room_type, floor, capacity, current_occupancy, price, is_available, amenities, description) VALUES
(1, '101', 'single', 1, 1, 0, 1500, 1, '["Fan", "Light", "Outlet"]', 'Private single room with basic amenities'),
(1, '102', 'double', 1, 2, 1, 2500, 1, '["Fan", "Light", "Outlet"]', 'Spacious double room for two'),
(1, '103', 'triple', 1, 3, 2, 3500, 1, '["Fan", "Light", "Outlet"]', 'Triple occupancy room'),
(1, '201', 'single', 2, 1, 0, 1600, 1, '["Aircon", "Fan", "Light", "Outlet"]', 'Single room with airconditioning'),
(1, '202', 'double', 2, 2, 0, 2700, 1, '["Aircon", "Fan", "Light", "Outlet"]', 'Double room with AC');

-- Sample reservation
INSERT INTO reservations (student_id, boarding_house_id, room_id, status, move_in_date, move_out_date, duration_months, approved_by, approved_at) VALUES
(1, 1, 2, 'approved', '2024-06-01', '2025-05-31', 12, 1, '2024-05-20 10:30:00');

-- Sample payments
INSERT INTO payments (reservation_id, student_id, boarding_house_id, amount, payment_type, month_covered, due_date, paid_date, status, payment_method, recorded_by) VALUES
(1, 1, 1, 2500, 'deposit', '2024-06-01', '2024-06-01', '2024-05-25', 'paid', 'Cash', 1),
(1, 1, 1, 2500, 'monthly', '2024-07-01', '2024-07-05', '2024-07-03', 'paid', 'GCash', 2),
(1, 1, 1, 2500, 'monthly', '2024-08-01', '2024-08-05', '2024-08-04', 'paid', 'GCash', 2),
(1, 1, 1, 2500, 'monthly', '2024-09-01', '2024-09-05', NULL, 'overdue', NULL, NULL);

UPDATE payments SET amount_paid = amount WHERE status = 'paid';

-- Sample feedback
INSERT INTO feedback (student_id, boarding_house_id, rating, comment, status) VALUES
(1, 1, 5, 'Great place to stay! Very clean and the owner is very accommodating.', 'approved'),
(1, 1, 4, 'Good location and affordable. WiFi could be faster though.', 'approved');

-- Sample notification
INSERT INTO notifications (user_id, title, message, type) VALUES
(2, 'Welcome to BHMSS', 'Welcome to the Boarding House Management System! Start searching for your ideal boarding house.', 'success'),
(2, 'Payment Due', 'Your monthly payment for September 2025 is due on September 5, 2025.', 'warning');

-- Create views for common queries
DROP VIEW IF EXISTS v_active_reservations;
CREATE VIEW v_active_reservations AS
SELECT 
    r.id,
    r.student_id,
    r.boarding_house_id,
    r.room_id,
    r.status,
    r.move_in_date,
    r.move_out_date,
    r.duration_months,
    r.notes,
    r.admin_notes,
    r.approved_by,
    r.approved_at,
    r.created_at,
    r.updated_at,
    s.first_name as student_first_name, 
    s.last_name as student_last_name, 
    s.student_id as student_id_number,
    bh.name as boarding_house_name, 
    bh.address as boarding_house_address,
    rm.room_number, 
    rm.room_type
FROM reservations r
INNER JOIN students s ON r.student_id = s.id
INNER JOIN boarding_houses bh ON r.boarding_house_id = bh.id
LEFT JOIN rooms rm ON r.room_id = rm.id
WHERE r.status = 'approved';

DROP VIEW IF EXISTS v_payment_summary;
CREATE VIEW v_payment_summary AS
SELECT 
    YEAR(p.due_date) as year,
    MONTH(p.due_date) as month,
    COUNT(*) as total_payments,
    SUM(CASE WHEN p.status = 'paid' THEN p.amount ELSE 0 END) as total_collected,
    SUM(CASE WHEN p.status = 'overdue' THEN p.amount ELSE 0 END) as total_overdue,
    SUM(CASE WHEN p.status = 'unpaid' THEN p.amount ELSE 0 END) as total_unpaid
FROM payments p
GROUP BY YEAR(p.due_date), MONTH(p.due_date);

DROP VIEW IF EXISTS v_boarding_house_stats;
CREATE VIEW v_boarding_house_stats AS
SELECT 
    bh.id,
    bh.name,
    COUNT(DISTINCT r.id) as total_reservations,
    COUNT(DISTINCT CASE WHEN r.status = 'approved' THEN r.id END) as active_tenants,
    SUM(rm.current_occupancy) as total_occupancy,
    SUM(rm.capacity) as total_capacity,
    AVG(f.rating) as average_rating
FROM boarding_houses bh
LEFT JOIN reservations r ON bh.id = r.boarding_house_id
LEFT JOIN rooms rm ON bh.id = rm.boarding_house_id
LEFT JOIN feedback f ON bh.id = f.boarding_house_id AND f.status = 'approved'
GROUP BY bh.id;
