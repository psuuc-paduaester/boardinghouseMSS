# Boarding House Management System (BHMSS)

## Project Overview

**Project Name:** Boarding House Management System for Pangasinan State University Asingan Campus
**Project Type:** Web-Based Multi-Role Management System
**Core Functionality:** A centralized platform connecting students, school administration, and accredited boarding house owners to manage boarding house accreditation, reservations, payments, and communications.
**Target Users:** Students, Boarding House Owners, School Administrators (Pangasinan State University Asingan Campus)

---

## UI/UX Specification

### Layout Structure

**Common Layouts:**
- **Login/Register Pages:** Centered card layout with branding
- **Dashboard Pages:** Sidebar navigation + Top header + Main content area
- **Public Pages:** Clean header with navigation + Content area

**Responsive Breakpoints:**
- Mobile: < 768px
- Tablet: 768px - 1024px
- Desktop: > 1024px

### Visual Design

**Color Palette:**
- Primary: `#003366` (Navy Blue)
- Secondary: `#FDB913` (Gold)
- Accent: `#FFD700` (Bright Gold)
- Background: `#F8F9FA` (Light Gray)
- Card Background: `#FFFFFF`
- Text Primary: `#212529`
- Text Secondary: `#6C757D`
- Success: `#28A745`
- Warning: `#FFC107`
- Danger: `#DC3545`
- Info: `#17A2B8`

**Typography:**
- Headings: 'Poppins', sans-serif (weights: 600, 700)
- Body: 'Inter', sans-serif (weights: 400, 500, 600)
- Font Sizes:
  - H1: 2.5rem
  - H2: 2rem
  - H3: 1.5rem
  - Body: 1rem
  - Small: 0.875rem

**Spacing System:**
- Base unit: 0.25rem (4px)
- Section padding: 2rem
- Card padding: 1.5rem
- Element gap: 1rem

**Visual Effects:**
- Card shadows: `0 4px 6px rgba(0,0,0,0.1)`
- Hover shadows: `0 8px 15px rgba(0,0,0,0.15)`
- Border radius: 0.5rem (cards), 0.375rem (buttons/inputs)
- Transitions: all 0.3s ease

### Components

**Navigation:**
- Sidebar: 250px width, collapsible on mobile
- Top header: 60px height with user menu
- Breadcrumbs for page hierarchy

**Cards:**
- Stats cards with icons and trend indicators
- Profile cards with avatar
- Property cards with image gallery
- Notification cards

**Buttons:**
- Primary: Green background, white text
- Secondary: Brown outline
- Danger: Red background
- Sizes: sm, md, lg

**Forms:**
- Floating labels
- Inline validation
- Error messages below inputs

**Tables:**
- Striped rows
- Sortable columns
- Search/filter bar
- Pagination

**Modals:**
- Centered with backdrop
- Slide-in animation

**Toasts:**
- Top-right positioning
- Auto-dismiss after 5 seconds

---

## Functionality Specification

### Authentication System

**Features:**
- Role-based login (Student, Owner, Admin)
- Password hashing using bcrypt
- Session management
- Remember me functionality
- Logout with session destroy

**Security:**
- CSRF token protection
- SQL injection prevention (prepared statements)
- XSS protection (htmlspecialchars)
- Input validation
- Account lockout after 5 failed attempts

### Student Portal

**Registration:**
- Fields: Full name, Email, Phone, Address, Student ID, Password
- Email verification (optional for MVP)
- ID document upload

**Dashboard:**
- Welcome message with name
- Quick stats: Active reservations, Payment status, Messages
- Recent notifications
- Quick actions

**Boarding House Search:**
- Filter by: Rental rate range, Amenities, Vacancy, Distance
- Sort by: Price, Distance, Rating
- Grid/List view toggle
- Pagination (12 per page)

**Map View:**
- Leaflet map with OpenStreetMap tiles
- Markers for each boarding house
- Info windows with basic details
- Distance calculation from campus
- Filter within 2km radius

**Reservation System:**
- View room details
- Select move-in date
- Add notes
- Submit request
- Track status (Pending/Approved/Rejected)

**Payment Tracking:**
- View payment history
- Current balance
- Due dates
- Download receipts

### Owner Portal

**Registration:**
- Fields: Full name, Email, Phone, Address, Boarding House Name, Password
- Admin approval required

**Dashboard:**
- Occupancy stats
- Pending requests
- Recent payments
- Messages/Feedback

**Property Management:**
- Add/Edit boarding house details
- Upload images (multiple)
- Set amenities (checkboxes)
- Set rental rates (room types)
- Update availability status
- Set house rules

**Room Management:**
- Add/Edit rooms
- Room types: Single, Double, Triple
- Capacity settings
- Price per room
- Availability toggle

**Reservation Management:**
- View pending requests
- Approve/Reject with reason
- View tenant list

**Payment Management:**
- Submit student payment requests
- Add owner payment QR codes
- View payment history
- Submit proof of payment
- Administrator validation and receipt generation
- Track unpaid/overdue status

### Admin Portal

**Dashboard:**
- Total students
- Total boarding houses
- Occupancy rate
- Pending approvals
- Revenue summary
- Recent activities

**Boarding House Management:**
- View all applications
- Approve/Reject accreditation
- View inspection reports
- Deactivate/Reactivate

**Student Management:**
- View all students
- Verify bona fide residents
- Manage UniFAST status
- View enrollment verification

**Reservation Management:**
- View all reservations
- Filter by status
- Cancel reservations

**Payment Reports:**
- Monthly collections
- Outstanding balances
- Generate master list for LGU

**Emergency Broadcast:**
- Send to: All students, By location, By boarding house
- Message composition
- Delivery status

**Reports Generation:**
- Tenant Master List (PDF/Excel)
- Bona Fide Resident Report
- Payment Reports
- Occupancy Reports
- Accreditation List

---

## Database Design

### Tables

```
sql
-- Users (all roles)
CREATE TABLE users (
    id INT PRIMARY KEY AUTO_INCREMENT,
    role ENUM('student', 'owner', 'admin') NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    status ENUM('active', 'inactive', 'pending', 'rejected') DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Students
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
    is_unifast_scholar TINYINT(1) DEFAULT 0,
    residency_verified TINYINT(1) DEFAULT 0,
    verified_at DATE,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Boarding House Owners
CREATE TABLE owners (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT UNIQUE NOT NULL,
    first_name VARCHAR(50) NOT NULL,
    last_name VARCHAR(50) NOT NULL,
    phone VARCHAR(20),
    address TEXT,
    photo VARCHAR(255),
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Boarding Houses
CREATE TABLE boarding_houses (
    id INT PRIMARY KEY AUTO_INCREMENT,
    owner_id INT NOT NULL,
    name VARCHAR(150) NOT NULL,
    address TEXT NOT NULL,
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
    is_active TINYINT(1) DEFAULT 1,
    distance_from_campus DECIMAL(5,2),
    rating DECIMAL(3,2) DEFAULT 0,
    total_ratings INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (owner_id) REFERENCES owners(id) ON DELETE CASCADE
);

-- Rooms
CREATE TABLE rooms (
    id INT PRIMARY KEY AUTO_INCREMENT,
    boarding_house_id INT NOT NULL,
    room_number VARCHAR(20) NOT NULL,
    room_type ENUM('single', 'double', 'triple') NOT NULL,
    capacity INT NOT NULL,
    current_occupancy INT DEFAULT 0,
    price DECIMAL(10,2) NOT NULL,
    is_available TINYINT(1) DEFAULT 1,
    floor INT DEFAULT 1,
    amenities JSON,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (boarding_house_id) REFERENCES boarding_houses(id) ON DELETE CASCADE
);

-- Reservations
CREATE TABLE reservations (
    id INT PRIMARY KEY AUTO_INCREMENT,
    student_id INT NOT NULL,
    boarding_house_id INT NOT NULL,
    room_id INT,
    status ENUM('pending', 'approved', 'rejected', 'cancelled', 'completed') DEFAULT 'pending',
    move_in_date DATE,
    move_out_date DATE,
    notes TEXT,
    admin_notes TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (student_id) REFERENCES students(id) ON DELETE CASCADE,
    FOREIGN KEY (boarding_house_id) REFERENCES boarding_houses(id) ON DELETE CASCADE,
    FOREIGN KEY (room_id) REFERENCES rooms(id) ON DELETE SET NULL
);

-- Payments
CREATE TABLE payments (
    id INT PRIMARY KEY AUTO_INCREMENT,
    reservation_id INT NOT NULL,
    student_id INT NOT NULL,
    boarding_house_id INT NOT NULL,
    amount DECIMAL(10,2) NOT NULL,
    payment_type ENUM('monthly', 'deposit', 'advance') DEFAULT 'monthly',
    due_date DATE,
    paid_date DATE,
    status ENUM('paid', 'partial', 'overdue', 'unpaid') DEFAULT 'unpaid',
    payment_method VARCHAR(50),
    reference_number VARCHAR(100),
    notes TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (reservation_id) REFERENCES reservations(id) ON DELETE CASCADE,
    FOREIGN KEY (student_id) REFERENCES students(id) ON DELETE CASCADE,
    FOREIGN KEY (boarding_house_id) REFERENCES boarding_houses(id) ON DELETE CASCADE
);

-- Feedback & Ratings
CREATE TABLE feedback (
    id INT PRIMARY KEY AUTO_INCREMENT,
    student_id INT NOT NULL,
    boarding_house_id INT NOT NULL,
    rating INT CHECK (rating BETWEEN 1 AND 5),
    comment TEXT,
    status ENUM('pending', 'approved', 'hidden') DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (student_id) REFERENCES students(id) ON DELETE CASCADE,
    FOREIGN KEY (boarding_house_id) REFERENCES boarding_houses(id) ON DELETE CASCADE
);

-- Notifications
CREATE TABLE notifications (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NOT NULL,
    title VARCHAR(150) NOT NULL,
    message TEXT NOT NULL,
    type ENUM('info', 'warning', 'success', 'danger', 'emergency') DEFAULT 'info',
    is_read TINYINT(1) DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Emergency Broadcasts
CREATE TABLE emergency_broadcasts (
    id INT PRIMARY KEY AUTO_INCREMENT,
    admin_id INT NOT NULL,
    title VARCHAR(150) NOT NULL,
    message TEXT NOT NULL,
    target_type ENUM('all', 'location', 'boarding_house') DEFAULT 'all',
    target_id INT,
    status ENUM('sent', 'pending', 'failed') DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (admin_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Inspections
CREATE TABLE inspections (
    id INT PRIMARY KEY AUTO_INCREMENT,
    boarding_house_id INT NOT NULL,
    inspector_name VARCHAR(100),
    inspection_date DATE,
    status ENUM('scheduled', 'completed', 'failed') DEFAULT 'scheduled',
    findings TEXT,
    recommendations TEXT,
    rating INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (boarding_house_id) REFERENCES boarding_houses(id) ON DELETE CASCADE
);

-- Activity Logs
CREATE TABLE activity_logs (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NOT NULL,
    action VARCHAR(100) NOT NULL,
    description TEXT,
    ip_address VARCHAR(45),
    user_agent TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- System Settings
CREATE TABLE settings (
    id INT PRIMARY KEY AUTO_INCREMENT,
    setting_key VARCHAR(50) UNIQUE NOT NULL,
    setting_value TEXT,
    description VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);
```

---

## Acceptance Criteria

### Authentication
- [ ] Users can register with appropriate role selection
- [ ] Users can login with email and password
- [ ] Password is securely hashed
- [ ] Session persists across pages
- [ ] Logout destroys session

### Student Portal
- [ ] Student can complete registration with student ID
- [ ] Student can search boarding houses with filters
- [ ] Map displays all accredited boarding houses
- [ ] Distance filter works (within 2km)
- [ ] Student can view house details and rules
- [ ] Student can submit reservation request
- [ ] Student can view payment history
- [ ] Student receives notifications

### Owner Portal
- [ ] Owner registration requires admin approval
- [ ] Owner can manage boarding house profile
- [ ] Owner can upload multiple images
- [ ] Owner can set rental rates
- [ ] Owner can manage rooms
- [ ] Owner can approve/reject reservations
- [ ] Owner can submit student payment requests and upload payment QR codes
- [ ] Only admins can approve requests and validate student payment proof

### Admin Portal
- [ ] Dashboard shows accurate statistics
- [ ] Admin can approve/reject boarding house accreditation
- [ ] Admin can verify bona fide residents
- [ ] Admin can send emergency broadcasts
- [ ] Admin can generate PDF/Excel reports
- [ ] Admin can manage all users

### Security
- [ ] All forms have CSRF protection
- [ ] Prepared statements prevent SQL injection
- [ ] Output is escaped to prevent XSS
- [ ] Sessions are securely managed
- [ ] Activity logs are maintained

### Reports
- [ ] Tenant Master List exports correctly
- [ ] Payment reports are accurate
- [ ] Occupancy reports show current status
- [ ] Bona Fide Resident Report generates

---

## File Structure

```
BHMSS/
├── config/
│   ├── config.php
│   ├── database.php
│   └── constants.php
├── models/
│   ├── User.php
│   ├── Student.php
│   ├── Owner.php
│   ├── BoardingHouse.php
│   ├── Room.php
│   ├── Reservation.php
│   ├── Payment.php
│   ├── Feedback.php
│   └── Notification.php
├── controllers/
│   ├── AuthController.php
│   ├── StudentController.php
│   ├── OwnerController.php
│   ├── AdminController.php
│   └── HomeController.php
├── views/
│   ├── auth/
│   │   ├── login.php
│   │   ├── register.php
│   │   └── register_owner.php
│   ├── student/
│   │   ├── dashboard.php
│   │   ├── search.php
│   │   ├── details.php
│   │   ├── reservation.php
│   │   ├── payments.php
│   │   └── profile.php
│   ├── owner/
│   │   ├── dashboard.php
│   │   ├── boarding_house.php
│   │   ├── rooms.php
│   │   ├── reservations.php
│   │   ├── payments.php
│   │   └── profile.php
│   ├── admin/
│   │   ├── dashboard.php
│   │   ├── students.php
│   │   ├── boarding_houses.php
│   │   ├── reservations.php
│   │   ├── payments.php
│   │   ├── reports.php
│   │   ├── emergency.php
│   │   └── settings.php
│   ├── layout/
│   │   ├── header.php
│   │   ├── footer.php
│   │   ├── sidebar.php
│   │   └── auth_layout.php
│   └── components/
│       ├── navbar.php
│       ├── sidebar.php
│       ├── modal.php
│       └── toast.php
├── assets/
│   ├── css/
│   │   ├── style.css
│   │   └── custom.css
│   ├── js/
│   │   ├── main.js
│   │   ├── ajax.js
│   │   ├── map.js
│   │   └── charts.js
│   ├── images/
│   │   ├── logo.png
│   │   └── placeholder.jpg
│   └── plugins/
│       ├── DataTables/
│       ├── Chart.js/
│       └── Bootstrap Icons/
├── includes/
│   ├── functions.php
│   ├── helpers.php
│   ├── validation.php
│   └── upload.php
├── uploads/
│   ├── images/
│   └── documents/
├── index.php
├── logout.php
├── database/
│   └── schema.sql
└── README.md
```

---

## Technology Stack

- **Backend:** PHP 8+ (OOP)
- **Database:** MySQL (XAMPP)
- **Frontend:** HTML5, CSS3, JavaScript
- **Framework:** Bootstrap 5
- **Maps:** Leaflet + OpenStreetMap tiles
- **Charts:** Chart.js
- **Tables:** DataTables
- **Icons:** Bootstrap Icons

---

## Performance Requirements

- Page load time < 3 seconds
- Database queries optimized with indexes
- Images lazy loaded
- Pagination for large datasets
- AJAX for dynamic content
- Minified CSS/JS in production
