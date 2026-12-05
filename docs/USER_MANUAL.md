# BOARDING HOUSE MANAGEMENT SYSTEM (BHMSS)
## USER MANUAL
### For Non-Developers

---

**Document Version:** 2.0  
**Date:** January 2026  
**For Pangasinan State University Asingan Campus**

---

## DOCUMENT REVISION HISTORY

| Version | Date | Description | Author |
|---------|------|-------------|--------|
| 1.0 | January 2026 | Initial release | BHMSS Team |
| 2.0 | January 2026 | Enhanced with detailed instructions | BHMSS Team |

---

# TABLE OF CONTENTS

1. [Introduction](#1-introduction)
2. [Getting Started](#2-getting-started)
3. [Student User Guide](#3-student-user-guide)
4. [Boarding House Owner Guide](#4-boarding-house-owner-guide)
5. [Administrator Guide](#5-administrator-guide)
6. [Detailed Feature Explanations](#6-detailed-feature-explanations)
7. [Workflows and Processes](#7-workflows-and-processes)
8. [Frequently Asked Questions](#8-frequently-asked-questions)
9. [Troubleshooting](#9-troubleshooting)
10. [Best Practices](#10-best-practices)
11. [Glossary](#11-glossary)
12. [Support and Contact](#12-support-and-contact)

---

# 1. INTRODUCTION

## 1.1 What is BHMSS?

The **Boarding House Management System (BHMSS)** is a web-based platform designed to help students at Pangasinan State University Asingan Campus find and manage boarding houses near the school campus. The system connects three main groups of people:

- **Students** - Students looking for safe and affordable boarding houses
- **Boarding House Owners** - Property owners who want to rent rooms to students
- **Administrators** - School staff who verify and accredit boarding houses

## 1.2 Key Features

### For Students
- Search and filter accredited boarding houses
- Interactive map showing locations near campus
- Submit reservation requests
- Track payment history
- Leave feedback and ratings for boarding houses

### For Owners
- Register and manage boarding house information
- Add and manage rooms (single, double, triple occupancy)
- View and approve/reject reservation requests
- Record and track payments from tenants

### For Administrators
- Verify and accredit boarding houses
- Manage all system users
- Generate reports and statistics
- Send emergency notifications to all users

## 1.3 Understanding User Roles

| Role | Description | Access Level |
|------|-------------|--------------|
| Student | School students seeking boarding | Can search, reserve, pay, give feedback |
| Owner | Boarding house property owners | Can manage property, rooms, reservations |
| Admin | School administrators | Full system access and control |

---

# 2. GETTING STARTED

## 2.1 System Requirements

To use BHMSS, you need:

- **Computer or Mobile Device** with internet connection
- **Web Browser:** Google Chrome, Mozilla Firefox, Safari, or Microsoft Edge (latest versions recommended)
- **Valid Email Address** - Required for registration and account recovery
- **Student ID** (for students only)

## 2.2 Accessing the System

1. Open your web browser
2. Navigate to: `http://localhost/BHMSS/` (for local installation)
3. You will see the BHMSS homepage

## 2.3 Creating an Account

### Students

1. Click **"Register"** on the homepage
2. Fill in the registration form:
   - Full Name (First, Middle, Last)
   - Student ID (e.g., 2024-0001)
   - Email Address
   - Phone Number
   - Course and Year Level
   - Home Address
   - Password (minimum 8 characters)
3. Click **"Register"**
4. Your account will be created immediately

### Boarding House Owners

1. Click **"Login"** on the homepage
2. Click **"Register as Owner"** below the login form
3. Fill in the registration form:
   - Full Name
   - Email Address
   - Phone Number
   - Boarding House Name
   - Boarding House Address
   - Business permit image (JPEG, PNG, GIF, or WebP; maximum 5 MB)
   - Password
4. Click **"Register"**
5. **Important:** Your account requires approval by the administrator before you can login. Only administrators can view the uploaded permit.

## 2.4 Logging In

1. Go to the BHMSS login page
2. Enter your **Email** and **Password**
3. Click **"Login"**
4. You will be redirected to your dashboard

## 2.5 Logging Out

1. Click on your name/profile icon in the top right corner
2. Click **"Logout"**
3. You will be redirected to the login page

### Recovering a forgotten password

1. Select **"Forgot password?"** on the login page and enter the email address on your active account
2. Enter the one-time code sent to that email within 10 minutes
3. Choose and confirm a new password that meets the displayed requirements
4. If no email arrives, check spam or contact an administrator

---

# 3. STUDENT USER GUIDE

## 3.1 Student Dashboard

After logging in, you will see your student dashboard which shows:

- **Welcome Message** with your name
- **Quick Stats:**
  - Total Reservations
  - Active Reservations
  - Pending Reservations
- **Recent Notifications** from the system

## 3.2 Searching for Boarding Houses

### Using the Search Feature

1. From your dashboard, click **"Search Boarding Houses"** in the sidebar
2. Use the search filters:
   - **Search box** - Type boarding house name or address
   - **Maximum Price** - Filter by rental price range
   - **Within Radius** - Show only boarding houses within 2km of campus
3. Click **"Search"** to view results
4. Click on a boarding house card to view details

### Viewing Boarding House Details

On the boarding house detail page, you will see:

- **Photos** of the boarding house
- **Name and Address**
- **Description** of the property
- **House Rules**
- **Amenities** (WiFi, parking, CCTV, etc.)
- **Room Types and Prices:**
  - Single Room
  - Double Room
  - Triple Room
- **Rating** (based on student feedback)
- **Distance** from campus

## 3.3 Making a Reservation

1. Find the boarding house you want to reserve
2. Click **"Reserve Now"** or select a room
3. Fill in the reservation form:
   - **Move-in Date** - When you want to move in
   - **Duration** - Number of months (1-12)
   - **Room Type** - Single, Double, or Triple
   - **Notes** - Any special requests
4. Click **"Submit Reservation"**
5. You will receive a confirmation message

### Reservation Status

Your reservation can have one of these statuses:

| Status | Meaning |
|--------|---------|
| Pending | Waiting for owner approval |
| Approved | Your reservation has been accepted |
| Rejected | Your reservation was not accepted |
| Cancelled | You or the owner cancelled the reservation |
| Completed | Your reservation period has ended |

## 3.4 Viewing Your Reservations

1. Click **"My Reservations"** in the sidebar
2. You will see a list of all your reservations with:
   - Boarding house name
   - Room type
   - Move-in/out dates
   - Status
3. Click **"View Details"** for more information
4. You can **Cancel** a reservation if it's still pending

## 3.5 Payment Tracking

1. Click **"My Payments"** in the sidebar
2. View your payment history including:
   - Base amount, any administrator-assessed penalty, and total due
   - Payment type (monthly, deposit, advance)
   - Due date
   - Status (Paid, Partial, Overdue, Unpaid)
3. Admin-issued payment requests and penalties appear here only when addressed to your student account
4. Use the displayed QR code or other instructions from your boarding-house owner to pay
5. Submit the amount, payment method, reference, and receipt for an approved owner charge; the owner confirms or rejects the proof. If only part of the balance is confirmed, the charge remains open and you can submit proof for the remaining balance
6. Administration-issued bills are shown separately and their payment proof is reviewed by an administrator

## 3.6 Giving Feedback

1. Click **"Feedback"** in the sidebar
2. Select a boarding house you've stayed at
3. Rate your experience (1-5 stars)
4. Write your comments
5. Click **"Submit Feedback"**

**Privacy:** Your name is hidden from boarding-house owners and other users. Only administrators can see who submitted feedback. An administrator reviews feedback before it is published.

## 3.7 Updating Your Profile

1. Click **"My Profile"** in the sidebar
2. Update your information:
   - Personal details
   - Contact information
   - Emergency contact
   - Course and year level
   - Profile photo (optional)
   - Email address
3. Optionally enter a new password and confirm it. Leave both password fields blank to keep your current password.
4. Click **"Save profile"**

---

# 4. BOARDING HOUSE OWNER GUIDE

## 4.1 Owner Dashboard

After logging in, you will see your owner dashboard showing:

- **Welcome Message** with your name
- **Quick Stats:**
  - Total Rooms
  - Occupied Rooms
  - Pending Reservations
  - Recent Payments
- **Quick Actions** buttons

## 4.2 Managing Your Boarding House

### First Time Setup

If you haven't set up your boarding house yet:

1. Click **"My Boarding House"** in the sidebar
2. Fill in the boarding house details:
   - **Name** - Your boarding house name
   - **Address** - Full address including barangay
   - **Description** - Describe your property
   - **Contact Person** - Who tenants should contact
   - **Contact Phone** - Phone number
   - **Property photos** - Optional JPEG, PNG, GIF, or WebP images, up to 10 per upload (5 MB each)
   - **Map location** - Select the property location on the map
   - **Rental Prices:**
     - Single Room
     - Double Room
     - Triple Room
3. Click **"Submit for Accreditation"**

**Important:** Your boarding house will be marked as "Pending" until an administrator approves it.
Property photos appear in the student-facing boarding-house details. When editing the property, new photos are added to the existing gallery.

### Updating Boarding House Information

1. Go to **"My Boarding House"**
2. Make your changes, add property photos if needed, or update the map pin
3. Click **"Save Changes"**

## 4.3 Managing Rooms

### Adding a New Room

1. Click **"Rooms"** in the sidebar
2. Click **"Add Room"**
3. Fill in room details:
   - **Room Number** (e.g., 101, 102)
   - **Room Type** (Single, Double, Triple)
   - **Floor** (1, 2, 3, etc.)
   - **Capacity** (number of occupants)
   - **Price** (monthly rental)
   - **Description** (optional)
   - **Room photos** (at least 1 valid image, maximum 5 MB each)
4. Click **"Save Room"**

Room photos are shown on the student-facing boarding-house details page and in the owner's Rooms list. When editing a room, its existing photos are kept; at least 1 photo is required.

### Editing a Room

1. Click **"Rooms"** in the sidebar
2. Find the room you want to edit
3. Click **"Edit"**
4. Update the details
5. Click **"Save Changes"**

### Deleting a Room

1. Click **"Rooms"** in the sidebar
2. Find the room you want to delete
3. Click **"Delete"**
4. Confirm the deletion

## 4.4 Handling Reservations

### Viewing Reservation Requests

1. Click **"Reservations"** in the sidebar
2. You will see all reservations including:
   - Student name
   - Requested room
   - Move-in date
   - Status

### Approving a Reservation

1. Find the pending reservation
2. Click **"Approve"**
3. The student will be notified
4. Room occupancy will be updated

### Rejecting a Reservation

1. Find the pending reservation
2. Click **"Reject"**
3. Provide a reason (optional)
4. The student will be notified

### Cancelling a Reservation

1. Find an approved reservation
2. Click **"Cancel"**
3. Confirm the cancellation
4. The student will be notified
5. Room occupancy will be reduced

## 4.5 Managing Student Payments

1. Click **"Payments"** in the sidebar and add or update your GCash and bank-transfer QR codes when needed
2. Select a student with an approved reservation, enter the charge amount and due date, and attach its supporting document
3. Submit the charge for administrator approval; students cannot see it before approval
4. After a student pays and submits proof, review the receipt and transaction details
5. Confirm the proof to apply the submitted amount to the balance, or reject it with a note so the student can resubmit. A partial confirmation leaves the charge open for further payments
6. Apply or cancel penalties using the administrator controls; owners cannot manually mark a student's payment as received

Administration-issued bills appear separately in this page. Submit proof for those bills to the administrator; their review is not part of the owner-to-student transaction.

## 4.6 Generating Financial Statements

1. Click **"Reports"** in the sidebar
2. Filter approved charges by due-date range, student, or charge status
3. Review per-student totals and the charge ledger, including confirmed collections and outstanding or overdue balances
4. Click **"Download CSV"** to generate a spreadsheet-compatible statement, or **"Print / Save PDF"** to print or save the filtered report

## 4.7 Viewing Feedback

1. Click **"Feedback"** in the sidebar
2. View anonymous feedback from students:
   - Star rating
   - Comments
   - Date submitted

## 4.8 Updating Your Profile

1. Click **"My Profile"** in the sidebar
2. Update your personal details and optionally upload a profile photo
3. To change your password, enter and confirm a new password. Leave both fields blank to keep the current password.
4. Click **"Save profile"**

---

# 5. ADMINISTRATOR GUIDE

## 5.1 Admin Dashboard

After logging in, you will see the admin dashboard with:

- **Statistics Cards:**
  - Total Students
  - Accredited Houses
  - Pending Approvals
  - Active Tenants
  - Total Reservations
  - Pending Reservations
  - Total Payments
  - Overdue Payments

- **Recent Activities** - Latest system actions
- **Quick Actions** - Shortcuts to common tasks

## 5.2 Managing Boarding Houses

### Viewing All Boarding Houses

1. Click **"Boarding Houses"** in the sidebar
2. View all registered boarding houses with:
   - Name and address
   - Owner name
   - Accreditation status
   - Rating

### Filtering by Status

- **All** - Show all boarding houses
- **Pending** - Show houses awaiting accreditation
- **Approved** - Show accredited houses
- **Rejected** - Show rejected houses

### Approving a Boarding House

1. Find the pending boarding house
2. Click **"Approve"**
3. The owner will be notified
4. The boarding house becomes visible to students

### Rejecting a Boarding House

1. Find the pending boarding house
2. Click **"Reject"**
3. Provide a reason
4. The owner will be notified

### Deleting a Boarding House

1. Find the boarding house
2. Click **"Delete"**
3. Confirm deletion
4. All associated data will be removed

## 5.3 Managing Students

1. Click **"Students"** in the sidebar
2. View all registered students:
   - Student ID
   - Name
   - Course
   - Year Level
   - Verification status

### Verifying a Student

1. Find the student
2. Click **"Verify"**
3. The student's residency is confirmed

## 5.4 Managing Users

1. Click **"Users"** in the sidebar
2. View all system users:
   - Email
   - Role (Student, Owner, Admin)
   - Status (Active, Inactive, Pending)

### Approving an Owner

1. Find the pending owner
2. Click **"Approve"**
3. The owner can now login

### Deactivating a User

1. Find the user
2. Click **"Deactivate"**
3. The user cannot login until reactivated

## 5.5 Managing Reservations

1. Click **"Reservations"** in the sidebar
2. View all reservations across all boarding houses
3. Filter by status if needed

### Cancelling a Reservation

1. Find the reservation
2. Click **"Cancel"**
3. Confirm cancellation

## 5.6 Managing Payments

1. Click **"Payments"** in the sidebar
2. Choose recipients from the billing dropdown: all active students, all active owners, all active students and owners, or multiple specific accounts
3. Review and confirm or reject proof submitted for administration bills
4. Review owner-submitted student charges and approve or reject them before they are visible to students
5. Apply a penalty to an unsettled owner-to-student charge, or cancel it while no amount has been allocated to the penalty
6. Owners—not administrators—confirm student payment proofs for approved owner charges

## 5.7 Managing Feedback

1. Click **"Feedback"** in the sidebar
2. View all student feedback
   - Only administrators can see submitter identities; owners see feedback anonymously
3. Actions available:
   - **Approve** - Make visible to public
   - **Hide** - Keep in system but hide from public
   - **Delete** - Remove completely

## 5.8 Emergency Broadcast

1. Click **"Emergency"** in the sidebar
2. Compose an emergency message:
   - **Title** - Brief summary
   - **Message** - Detailed information
   - **Target** - All users or specific groups
3. Click **"Send"**
4. All targeted users will receive the notification

## 5.9 Generating Reports

1. Click **"Reports"** in the sidebar
2. Generate various reports:
   - Tenant Master List
   - Payment Reports
   - Occupancy Reports
   - Bona Fide Resident Report
3. Use the student and owner financial statement tables to monitor approved owner charges, confirmed collections, balances, overdue amounts, and pending approvals/proof reviews
4. Review the separate administration billing ledger for bills issued to students and owners, paid amounts, balances, due status, and submitted proof

## 5.10 Viewing Activity Logs

1. Click **"Activity Logs"** in the sidebar
2. View all system activities:
   - User actions
   - Timestamps
   - IP addresses

## 5.11 System Settings

1. Click **"Settings"** in the sidebar
2. Configure system options:
   - System name
   - Campus location
   - Radius limit
   - Default prices
   - Campus coordinates and radius used for property distance calculations

---

# 6. DETAILED FEATURE EXPLANATIONS

## 6.1 Understanding the Boarding House Search

The search feature in BHMSS is designed to help students find the perfect boarding house that meets their needs and preferences. Here's a detailed explanation of how each search parameter works:

### Search by Name or Address
- You can type either the name of the boarding house (e.g., "Santos Boarding House") or a location/area (e.g., "San Juan")
- The system will search through both the boarding house names and addresses to find matches

### Price Range Filter
- The "Maximum Price" filter allows you to set the highest monthly rental you're willing to pay
- The system will only show boarding houses where at least one room type is within your budget
- Default prices range from PHP 1,500 (single room) to PHP 3,500 (triple room)

### Radius Filter
- BHMSS calculates the distance from each boarding house to the campus coordinates configured by the administrator
- When enabled, only boarding houses within the configured radius will be shown
- This feature helps students find accommodations within walking or easy commuting distance

### Interactive Map View
- The system uses Leaflet and OpenStreetMap tiles to show boarding house locations visually (Internet access is required)
- Each marker on the map represents a boarding house
- Clicking on a marker shows basic information about the property
- The map updates automatically based on your search filters

## 6.2 Reservation System Explained

The reservation system in BHMSS manages the entire process from application to approval. Understanding each step helps ensure a smooth experience:

### Step 1: Application Submission
When you submit a reservation request, the following information is recorded:
- Your student profile information
- The boarding house and room type you've selected
- Your desired move-in date
- Duration of stay (1-12 months)
- Any special notes or requests

### Step 2: Owner Review
Once submitted, the boarding house owner receives notification of your request. They can:
- View your profile information
- Check room availability
- Consider any special requests

### Step 3: Decision
The owner will either:
- **Approve** - Your reservation is accepted, and you can proceed with payment
- **Reject** - Your reservation is declined (with optional reason)
- **No Action** - After 7 days, the request expires

### Step 4: Confirmation
If approved, you will receive a notification and can:
- Proceed with the move-in process
- Start making rental payments
- Contact the owner for move-in details

## 6.3 Payment Tracking System

The payment tracking system helps both students and owners keep track of rental payments:

### Payment Types
- **Deposit** - Initial security deposit paid before moving in
- **Monthly** - Regular monthly rental payment
- **Advance** - Prepayment for future months
- **Other** - Miscellaneous charges or fees

### Payment Statuses
- **Paid** - Payment has been received and recorded
- **Partial** - Only part of the amount has been paid
- **Unpaid** - No payment has been made yet
- **Overdue** - Payment due date has passed without payment

### Automatic Status Updates
The system automatically checks payment status daily:
- Payments become "Overdue" if not paid by the due date
- The system updates statuses to help track outstanding payments

## 6.4 Feedback and Rating System

The feedback system allows students to share their experiences and helps others make informed decisions:

### Rating Scale
- **5 Stars** - Excellent
- **4 Stars** - Good
- **3 Stars** - Average
- **2 Stars** - Below Average
- **1 Star** - Poor

### How Ratings Work
1. Only students with approved reservations can leave feedback
2. Each boarding house shows an average rating based on all approved feedback
3. The total number of ratings is also displayed to indicate popularity

### Feedback Moderation
- All feedback goes through administrator review before being published
- Submitter identities are visible only to administrators; owners see approved feedback anonymously
- Inappropriate or false feedback can be hidden or removed
- Owners can respond to feedback through the admin

## 6.5 Emergency Broadcast System

The emergency broadcast feature allows administrators to quickly communicate with all system users during critical situations:

### Types of Emergencies
- **Natural Disasters** - Typhoons, earthquakes, floods
- **Health Emergencies** - Disease outbreaks, medical alerts
- **Security Threats** - Safety warnings, campus incidents
- **System Issues** - Maintenance notifications

### How It Works
1. Admin composes the emergency message
2. Selects the target audience (all users or specific groups)
3. System sends notifications to all selected users
4. Notifications appear in the user's dashboard

## 6.6 Accreditation Process

The accreditation system ensures all boarding houses in BHMSS meet certain standards:

### Accreditation Levels
1. **Pending** - Initial state when owner registers
2. **Approved** - Meets all requirements, visible to students
3. **Rejected** - Does not meet requirements

### What Gets Accredited
- Physical property condition
- Safety features
- Proximity to campus (within 2km)
- Compliance with local regulations
- Owner verification

  

# 7. WORKFLOWS AND PROCESSES

## 7.1 Complete Student Workflow

### Phase 1: Registration and Setup
```
1. Create Account → 2. Verify Email → 3. Complete Profile → 4. Login
```

**Detailed Steps:**
1. Visit the BHMSS homepage
2. Click "Register"
3. Fill in personal details:
   - Full legal name (matching school records)
   - Valid student ID number
   - Active email address (for notifications)
   - Current phone number
   - Course and year level
4. Create a secure password (minimum 8 characters)
5. Submit registration
6. Login with new credentials
7. Complete profile with emergency contact information

### Phase 2: Finding Accommodation
```
1. Search → 2. Filter → 3. View Details → 4. Compare Options
```

**Detailed Steps:**
1. Navigate to "Search Boarding Houses"
2. Apply desired filters (price, distance, amenities)
3. Review search results
4. Click on boarding houses to view details
5. Read house rules and policies
6. Check available room types
7. View ratings and feedback from previous tenants

### Phase 3: Making Reservation
```
1. Select Room → 2. Choose Move-in Date → 3. Set Duration → 4. Submit Request
```

**Detailed Steps:**
1. Click "Reserve Now" on chosen boarding house
2. Select preferred room type (single/double/triple)
3. Choose desired move-in date
4. Select duration of stay (1-12 months)
5. Add any special requests or notes
6. Review reservation details
7. Submit reservation request

### Phase 4: After Approval
```
1. Receive Notification → 2. Make Payment → 3. Move In → 4. Stay → 5. Provide Feedback
```

**Detailed Steps:**
1. Check notifications for approval status
2. Contact owner for payment instructions
3. Make initial payment (deposit + first month)
4. Receive confirmation and move-in details
5. Occupy the room
6. Make monthly payments on time
7. At end of stay, provide feedback and rating

## 7.2 Complete Owner Workflow

### Phase 1: Registration
```
1. Register as Owner → 2. Wait for Approval → 3. Receive Login Access
```

**Detailed Steps:**
1. Visit homepage and click "Login"
2. Click "Register as Owner"
3. Fill in personal details:
   - Full name
   - Contact information
   - Valid ID number
4. Provide boarding house information:
   - Property name
   - Full address
   - Description
5. Set initial rental prices
6. Submit registration
7. Wait for administrator approval
8. Once approved, login to owner dashboard

### Phase 2: Property Setup
```
1. Complete Profile → 2. Add Rooms → 3. Set Availability → 4. Wait for Accreditation
```

**Detailed Steps:**
1. Login to owner dashboard
2. Navigate to "My Boarding House"
3. Complete all property details:
   - Accurate address (for map placement)
   - Detailed description
   - House rules
   - Available amenities
4. Add rooms one by one:
   - Room number
   - Type (single/double/triple)
   - Floor location
   - Capacity
   - Monthly price
   - At least 1 room photo
5. Set room availability status
6. Submit for accreditation review

### Phase 3: Managing Operations
```
1. Review Reservations → 2. Approve/Reject → 3. Submit charges for admin approval → 4. Confirm student payment proofs
```

**Detailed Steps:**
1. Check dashboard for new reservation requests
2. Review student details and requests
3. Make decision:
   - Approve: Update room occupancy, notify student
   - Reject: Provide reason, notify student
4. Submit student charges for admin approval and review proofs submitted by students
5. Track payment status and separately submit proof for administration bills
6. Respond to student inquiries
7. Handle any issues or complaints

### Phase 4: Ongoing Management
```
1. Maintain Property → 2. Update Information → 3. Monitor Feedback → 4. Renew Accreditations
```

**Detailed Steps:**
1. Keep property information up to date
2. Add or remove rooms as needed
3. Adjust pricing seasonally if necessary
4. Monitor feedback and ratings
5. Address any negative feedback
6. Renew accreditation annually

## 7.3 Complete Administrator Workflow

### Daily Tasks
```
1. Check Dashboard → 2. Review Pending Items → 3. Address Issues → 4. Generate Reports
```

**Recommended Daily Activities:**
- Review pending boarding house accreditations
- Check pending owner registrations
- Monitor new student registrations
- Review any reported issues
- Check emergency broadcast logs

### Weekly Tasks
```
1. Generate Reports → 2. Review Analytics → 3. Check Feedback → 4. Update Settings
```

**Recommended Weekly Activities:**
- Generate occupancy reports
- Review payment collection status
- Check feedback moderation queue
- Update system settings if needed
- Review activity logs for anomalies

### Monthly Tasks
```
1. Comprehensive Reports → 2. Data Backup → 3. User Review → 4. System Maintenance
```

**Recommended Monthly Activities:**
- Generate comprehensive reports
- Backup database
- Review user account status
- Check system performance
- Update documentation as needed

---

# 8. FREQUENTLY ASKED QUESTIONS

## General Questions

### Q: What is BHMSS?
A: BHMSS (Boarding House Management System) is a web platform that helps Pangasinan State University Asingan Campus students find and manage boarding houses near the campus.

### Q: Is there a mobile app?
A: Currently, BHMSS works through a web browser on both desktop and mobile devices.

### Q: Is BHMSS free to use?
A: Yes, BHMSS is a free platform provided by Pangasinan State University Asingan Campus for its students.

### Q: What browsers are supported?
A: BHMSS supports the latest versions of Chrome, Firefox, Safari, and Edge. Internet Explorer is not supported.

### Q: Can I access BHMSS from my phone?
A: Yes, BHMSS is responsive and works on mobile devices through the web browser.

### Q: How is my personal information protected?
A: BHMSS uses secure password hashing, encrypted connections (HTTPS), and follows data protection best practices.

## Student Questions

### Q: How do I register as a student?
A: Click "Register" on the homepage, fill in your details including your Student ID, and create a password.

### Q: Can I search for boarding houses without logging in?
A: You can view the homepage, but you need to login to search and make reservations.

### Q: How long does it take for my reservation to be approved?
A: The boarding house owner typically reviews reservations within 1-3 business days.

### Q: Can I cancel my reservation?
A: Yes, you can cancel a pending reservation from your reservations page.

### Q: What if I have a problem with my boarding house?
A: Contact your boarding house owner first. If unresolved, contact the school administrator.

### Q: How do I update my profile information?
A: Go to "My Profile" in the sidebar, make your changes, and click "Save Changes".

Your Student ID is fixed after registration and cannot be changed from your profile. Contact an administrator if it needs correction.

### Q: Can I change my password?
A: Contact the administrator to reset your password if you've forgotten it.

### Q: What if my student ID is already registered?
A: Each student can only have one account. Contact the administrator if you believe there's an error.

### Q: How do I know if a boarding house is good?
A: Check the ratings and feedback from previous tenants on the boarding house detail page.

### Q: Can I reserve multiple boarding houses?
A: You can submit multiple requests, but you can only have one active reservation at a time.

### Q: What happens when my reservation expires?
A: When your reservation period ends, it will be marked as "Completed" and you can submit a new reservation if needed.

## Owner Questions

### Q: Why can't I login after registering?
A: Owner accounts require administrator approval before access is granted. Please wait for approval notification.

### Q: How do I add rooms to my boarding house?
A: Go to "Rooms" in your dashboard and click "Add Room".

### Q: Can I change my boarding house details?
A: Yes, go to "My Boarding House" to update your information.

### Q: What happens when a reservation is approved?
A: The room's occupancy count increases, and the student is notified.

### Q: How is a student payment confirmed?
A: The student submits payment proof for an approved charge. The boarding-house owner reviews and confirms or rejects that proof.

### Q: Can I reject a reservation request?
A: Yes, you can reject any reservation with a reason. The student will be notified.

### Q: What if a tenant doesn't pay on time?
A: The system will automatically mark the payment as "Overdue". You can follow up with the student directly.

### Q: How do I respond to feedback?
A: Feedback responses must be submitted through the administrator. Contact them with your response.

### Q: Do I need to renew my accreditation?
A: Yes, accreditations should be renewed annually. The system will notify you when renewal is due.

### Q: Can I have multiple boarding houses?
A: Currently, each owner account is limited to one boarding house. Contact admin for special arrangements.

## Admin Questions

### Q: How do I approve a boarding house?
A: Go to "Boarding Houses", find the pending property, and click "Approve".

### Q: Can I generate reports?
A: Yes, click "Reports" in the sidebar to generate various reports.

### Q: How do I send emergency notifications?
A: Go to "Emergency" in the sidebar, compose your message, and click "Send".

### Q: What reports are available?
A: Available reports include Tenant Master List, Payment Reports, Occupancy Reports, and Bona Fide Resident Report.

### Q: How do I verify a student?
A: Go to "Students", find the student, and click "Verify" to confirm their residency status.

### Q: Can I deactivate a user account?
A: Yes, go to "Users", find the user, and click "Deactivate".

---

# 7. TROUBLESHOOTING

## Common Issues and Solutions

### Login Problems

| Problem | Solution |
|---------|----------|
| "Invalid email or password" | Check your email and password, ensure caps lock is off |
| "Account not active" | Contact administrator for account activation |
| "Too many login attempts" | Wait 15 minutes before trying again |

### Registration Problems

| Problem | Solution |
|---------|----------|
| "Email already registered" | Use a different email or reset your password |
| "Student ID already registered" | Contact administrator |
| "Password too short" | Use at least 8 characters |

### Reservation Problems

| Problem | Solution |
|---------|----------|
| Cannot submit reservation | Ensure all required fields are filled |
| Reservation not showing | Check that it's not pending approval |
| Cannot cancel | Only pending reservations can be cancelled |

### Payment Problems

| Problem | Solution |
|---------|----------|
| Payment not recorded | Contact your boarding house owner |
| Overdue status | Make payment and inform owner |

### Technical Problems

| Problem | Solution |
|---------|----------|
| Page not loading | Refresh your browser or clear cache |
| Images not showing | Check your internet connection |
| Session expired | Login again |

---

# 9. TROUBLESHOOTING

This section provides detailed solutions to common problems you may encounter while using BHMSS. If you cannot find a solution to your problem here, please contact support.

## 9.1 Login Problems

### Problem: "Invalid email or password" Error

**Explanation:** This error occurs when the system cannot match your entered credentials with any registered user in the database.

**Detailed Solutions:**
1. **Check your email spelling** - Make sure there are no typos in your email address
2. **Check Caps Lock** - Passwords are case-sensitive
3. **Try your old email** - You might have registered with a different email
4. **Use the correct role** - Ensure you're using the right login page for your role
5. **Clear browser cache** - Old saved passwords might be interfering
6. **Try password reset** - Contact administrator to reset your password

### Problem: "Account not active" Error

**Explanation:** This typically happens with owner accounts that require administrator approval, or accounts that have been deactivated.

**Detailed Solutions:**
1. **For Owners:** Your account requires admin approval. Wait for notification or contact admin
2. **For All Users:** Your account may have been deactivated. Contact the administrator
3. **Check your email** for any notifications about account status

### Problem: "Too many login attempts" Error

**Explanation:** The system has detected multiple failed login attempts from your IP address as a security measure against brute force attacks.

**Detailed Solutions:**
1. **Wait 15 minutes** - The lockout automatically expires after 15 minutes
2. **Use a different device** - Try logging in from a different computer or phone
3. **Contact admin** - If you need immediate access, contact the administrator

### Problem: Session Expired Frequently

**Explanation:** Your login session has timed out due to inactivity.

**Detailed Solutions:**
1. **Login again** - This is normal behavior after inactivity
2. **Adjust session timeout** - Contact admin if you need longer sessions
3. **Stay active** - Avoid leaving the browser open without interaction for long periods

## 9.2 Registration Problems

### Problem: "Email already registered" Error

**Explanation:** The email address you entered is already associated with an existing account.

**Detailed Solutions:**
1. **Use a different email** - Register with a different email address
2. **Try password reset** - If you forgot your password, use the reset function
3. **Contact admin** - If you believe this is an error, contact support

### Problem: "Student ID already registered" Error

**Explanation:** Each student can only have one account, and this student ID is already in use.

**Detailed Solutions:**
1. **Check if you already have an account** - You might have registered before
2. **Contact administrator** - Provide proof of enrollment to resolve duplicate issues
3. **Verify correct ID** - Make sure you're entering your correct student ID

### Problem: Registration Form Won't Submit

**Explanation:** Required fields may be missing or contain invalid data.

**Detailed Solutions:**
1. **Fill all required fields** - Check for red indicators on the form
2. **Check password requirements** - Password must be at least 8 characters
3. **Match passwords** - Password and confirm password must match
4. **Valid email format** - Use a properly formatted email address
5. **Valid phone format** - Use Philippine phone format (e.g., 09123456789)

## 9.3 Reservation Problems

### Problem: Cannot Find Submit Reservation Button

**Explanation:** The boarding house may not be accepting reservations or is fully occupied.

**Detailed Solutions:**
1. **Check if boarding house is active** - Look for the status indicator
2. **Check room availability** - All rooms may be occupied
3. **Try a different boarding house** - Some may have restrictions
4. **Contact the owner** - Inquire about availability directly

### Problem: Reservation Status Stuck on "Pending"

**Explanation:** The owner has not yet reviewed your reservation request.

**Detailed Solutions:**
1. **Wait 1-3 business days** - Owners typically respond within this timeframe
2. **Contact the owner** - Use contact information on the boarding house page
3. **Submit a new request** - You can cancel and resubmit if needed

### Problem: Cannot Cancel Reservation

**Explanation:** Only pending reservations can be cancelled.

**Detailed Solutions:**
1. **Check reservation status** - Cancelling is only available for "Pending" status
2. **Contact the owner** - For approved reservations, you must coordinate with the owner
3. **Contact admin** - In special circumstances, admin can cancel any reservation

## 9.4 Payment Problems

### Problem: Payment Status Shows "Overdue"

**Explanation:** The payment due date has passed without payment being recorded.

**Detailed Solutions:**
1. **Make payment immediately** - Contact owner for payment instructions
2. **Record payment with owner** - Once you pay, owner must record it in system
3. **Avoid late fees** - Pay before due date to prevent complications

### Problem: Payment Not Recorded After Payment

**Explanation:** The owner has not yet recorded your payment in the system.

**Detailed Solutions:**
1. **Contact owner** - Provide proof of payment (receipt, transaction ID)
2. **Wait for processing** - The owner reviews the proof and confirms or rejects it
3. **Follow up** - Contact the owner if the proof remains under review

## 9.5 Technical Problems

### Problem: Page Not Loading or Shows Error

**Explanation:** There may be a temporary server issue or your internet connection is unstable.

**Detailed Solutions:**
1. **Refresh the page** - Press F5 or click the refresh button
2. **Clear browser cache** - Go to browser settings and clear cache
3. **Try a different browser** - Some browsers may have compatibility issues
4. **Check internet connection** - Ensure you have a stable connection
5. **Try again later** - Server maintenance may be in progress

### Problem: Images Not Displaying

**Explanation:** The browser may be blocking images or the upload folder has issues.

**Detailed Solutions:**
1. **Enable images** - Check browser settings to allow images from the site
2. **Check internet connection** - Images require internet to load
3. **Clear cache** - Old cached images may be corrupted
4. **Try different device** - This helps determine if it's a device issue

### Problem: Form Submit Button Not Working

**Explanation:** JavaScript may be disabled or there are validation errors.

**Detailed Solutions:**
1. **Enable JavaScript** - Check browser settings
2. **Fill all required fields** - Look for red indicators
3. **Check for errors** - Read any error messages on the page
4. **Try different browser** - Test with Chrome, Firefox, or Edge

## 9.6 Emergency Problems

### Problem: Not Receiving Notifications

**Explanation:** Your notification settings may be incorrect or there's a system issue.

**Detailed Solutions:**
1. **Check notification panel** - Look in the notification area of dashboard
2. **Refresh the page** - New notifications may not have loaded
3. **Contact admin** - Report if you're not receiving emergency alerts
4. **Check email** - Some notifications may be sent via email

---

# 10. BEST PRACTICES

## 10.1 For Students

### Creating a Strong Account
1. **Use a valid email** - Ensure your email is active and checked regularly
2. **Strong password** - Use at least 8 characters with letters and numbers
3. **Complete profile** - Fill in all profile information including emergency contact

### Finding the Right Boarding House
1. **Start early** - Begin your search at least one month before needed move-in date
2. **Read all details** - Review house rules, amenities, and policies
3. **Check ratings** - Look at feedback from previous tenants
4. **Consider location** - Distance from campus affects daily commute
5. **Compare options** - Don't settle on the first option you find

### Managing Your Reservation
1. **Read the terms** - Understand cancellation policies before reserving
2. **Keep records** - Save all communication with owners
3. **Pay on time** - Avoid overdue status by paying before due dates
4. **Communicate** - Inform owner of any issues or changes

### Leaving Feedback
1. **Be honest** - Provide accurate ratings based on your experience
2. **Be specific** - Mention both positives and areas for improvement
3. **Be constructive** - Suggest improvements rather than just complaining
4. **Be timely** - Provide feedback soon after your stay while details are fresh

## 10.2 For Boarding House Owners

### Setting Up Your Property
1. **Complete all information** - Fill every field to attract more tenants
2. **Quality photos** - Add clear, well-lit photos of your property
3. **Accurate pricing** - Set competitive prices based on market rates
4. **Clear rules** - Write house rules that are reasonable and enforceable

### Managing Reservations
1. **Respond quickly** - Review requests within 1-2 days
2. **Be professional** - Provide clear communication with students
3. **Document everything** - Keep records of all agreements
4. **Fair policies** - Have clear cancellation and refund policies

### Recording Payments
1. **Record immediately** - Enter payments as soon as received
2. **Keep records** - Save transaction references and receipts
3. **Issue receipts** - Provide tenants with payment receipts
4. **Track status** - Monitor payment due dates and follow up on overdue

### Maintaining Your Property
1. **Keep information updated** - Update details when things change
2. **Respond to feedback** - Take student feedback seriously
3. **Maintain standards** - Keep property clean and safe
4. **Renew accreditation** - Keep your accreditation current

## 10.3 For Administrators

### Managing Users
1. **Verify documents** - Check all owner credentials before approval
2. **Monitor activity** - Review activity logs regularly for suspicious behavior
3. **Communicate clearly** - Provide clear reasons for rejections
4. **Keep records** - Document all actions taken in the system

### Handling Feedback
1. **Review promptly** - Check feedback queue regularly
2. **Remove inappropriate content** - Hide or delete offensive feedback
3. **Investigate complaints** - Look into serious complaints from students
4. **Maintain fairness** - Give owners chance to respond to negative feedback

### Emergency Preparedness
1. **Test system** - Send test notifications periodically
2. **Keep contact list updated** - Ensure all user contact info is current
3. **Plan ahead** - Have templates ready for common emergencies
4. **Act quickly** - Don't delay in sending critical alerts

### Data Management
1. **Regular backups** - Backup database at least weekly
2. **Monitor reports** - Review generated reports for anomalies
3. **Archive old data** - Clean up old records periodically
4. **Maintain security** - Regularly review user access and permissions

---

# 11. GLOSSARY

## A

**Accreditation** - The official approval process that boarding houses must undergo to be listed in the BHMSS system.

**Active Reservation** - A reservation that is currently being used by a student; the student has moved in and the reservation is ongoing.

**Admin** - Short for Administrator; the user role with full system access and control.

## B

**Boarding House (BH)** - A private residence where students can rent rooms for lodging, typically with shared common areas.

**BHMSS** - Boarding House Management System; the software platform described in this manual.

## C

**Cascading Delete** - A database feature where deleting a parent record also deletes related child records.

**Course** - The academic program or field of study that a student is enrolled in.

## D

**Dashboard** - The main page that users see after logging in, showing quick stats and important information.

**Due Date** - The date by which a payment must be made to avoid being marked as overdue.

## E

**Emergency Broadcast** - A system feature that allows administrators to send urgent notifications to all or selected users.

## F

**Feedback** - Comments and ratings submitted by students about their boarding house experience.

## I

**Index** - A database structure that improves the speed of data retrieval operations.

## L

**Login** - The process of accessing your account by entering your email and password.

**Logout** - The process of ending your session and securing your account.

## M

**Move-in Date** - The date when a student begins occupying a rented room.

**Move-out Date** - The date when a student ends their stay and vacates the room.

## N

**Notification** - A message from the system alerting users about important events or updates.

## O

**Occupancy** - The number of people currently staying in a room or boarding house.

**Owner** - A user role representing a boarding house property owner or manager.

## P

**Pagination** - The process of dividing content into separate pages for easier viewing.

**PDO** - PHP Data Objects; a database access method used in the system.

**Pending** - A status indicating that something is awaiting action or approval.

**PHP** - Hypertext Preprocessor; the programming language used to build BHMSS.

## R

**Radius** - The maximum distance from the campus that boarding houses can be located (default: 2km).

**Reservation** - A formal request from a student to stay at a boarding house.

**Role** - A user category that determines what actions a user can perform in the system.

## S

**Schema** - The structure that defines how data is organized in a database.

**Session** - A temporary period during which a user is logged into the system.

**SQL** - Structured Query Language; used to communicate with databases.

**Student** - A user role for enrolled students seeking boarding accommodations.

## T

**Tenant** - A student who is currently renting a room in a boarding house.

## U

**UniFAST** - Unified Student Financial Assistance System; a government program for student financial aid.

**User** - Any person who has an account in the BHMSS system.

## V

**Verification** - The process of confirming a student's identity or residency status.

---

# 12. SUPPORT AND CONTACT

## Need Help?

If you encounter issues not covered in this manual, please reach out through the appropriate channel:

### For Students
- **Primary Contact:** Your school's Student Affairs Office
- **Email:** admin@bhmss.com
- **In-Person:** Visit the administration building during office hours

### For Boarding House Owners
- **Email:** admin@bhmss.com
- **Phone:** 0912 345 6789
- **Office Hours:** Monday-Friday, 8:00 AM - 5:00 PM

### For Administrators
- **Technical Support:** See Developer Documentation
- **System Issues:** Contact IT support team
- **Emergency:** Use emergency broadcast system for critical situations

## Reporting Problems

When contacting support, please provide:
1. Your name and user role
2. The page or feature where the issue occurred
3. A detailed description of the problem
4. Any error messages you saw
5. Steps you took before the problem occurred
6. Screenshots (if applicable)

## Feedback on Documentation

We welcome suggestions for improving this manual. Please send your feedback to: admin@bhmss.com

---

## Document Information

**Document Title:** BHMSS User Manual  
**Version:** 2.0  
**Last Updated:** January 2026  
**Author:** BHMSS Development Team  
**For:** Pangasinan State University Asingan Campus

---

*This manual is provided for educational purposes. For the latest version, please check the system documentation.*

