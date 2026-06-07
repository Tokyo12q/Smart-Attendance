# Smart Attendance Pro

A secure web-based student attendance system that leverages dynamic QR codes and geolocation (GPS verification) to prevent proxy attendance.

---

## Key Features

- **Dynamic QR Code Generation**: Teachers can generate live, refreshing QR codes for active class sessions.
- **GPS Verification**: Students must be within a configured radius (e.g., 50 meters) of the class coordinates to scan and register attendance.
- **Self-Healing Database Setup**: The application automatically creates the database and initializes tables upon first launch.
- **Interactive Dashboards**: Role-based access control with custom dashboards for Admins, Teachers, and Students.
- **Modern Glassmorphic UI**: Beautiful dark mode styled with high-performance animations, SweetAlert2 notifications, and DataTables.

---

## Directory Structure

```
smart_attendance/
│
├── index.php              ← Login page & Entry point
├── login.php              ← Login authentication processor
├── logout.php             ← Session destruction & logout
├── dashboard.php          ← Dynamic role-based router
├── manifest.json          ← PWA configuration
├── service-worker.js      ← PWA service worker
│
├── includes/              ← Shared resources
│   ├── db.php             ← Self-healing DB connection & schemas
│   ├── header.php         ← Core layout, styles (TailwindCSS), and assets
│   └── footer.php         ← Core layout scripts
│
├── admin/                 ← Admin actions
│   ├── admin_dashboard.php
│   └── admin_users.php
│
├── teacher/               ← Faculty actions
│   ├── teacher_dashboard.php
│   ├── create_session.php
│   ├── session_list.php
│   ├── generate_qr.php
│   ├── live_qr.php
│   ├── manual_attendance.php
│   ├── attendance_report.php
│   └── manage_courses.php
│
├── student/               ← Student actions
│   ├── student_dashboard.php
│   ├── scan_qr.php
│   └── my_attendance.php
│
├── api/                   ← AJAX & background APIs
│   ├── process_attendance.php
│   ├── get_live_attendance.php
│   ├── refresh_token.php
│   ├── export_attendance.php
│   └── toggle_session.php
│
└── setup/                 ← Maintenance & debug scripts
    ├── add_geo_columns.php
    ├── check_db.php
    ├── check_users.php
    ├── create_test_user.php
    ├── debug_session.php
    ├── fix_admin.php
    ├── master_key.php
    ├── migrate_passwords.php
    ├── scratch_get_creds.php
    ├── setup_admin.php
    ├── surgical_admin_fix.php
    └── update_sessions_table.php
```

---

## Installation & Setup

1. **Prerequisites**: Ensure you have XAMPP, WampServer, or a local PHP/MySQL stack running.
2. **Download Project**: Copy the `smart_attendance` directory to your web root (e.g. `C:\xampp\htdocs\smart_attendance`).
3. **Database Initialization**: Just navigate to the project in your browser:
   ```
   http://localhost/smart_attendance/
   ```
   *The database `smart_attendance` and all necessary tables will automatically be created and seeded.*

---

## Pre-seeded Credentials

| Role | Email Address | Password | Student Code |
| :--- | :--- | :--- | :--- |
| **Admin** | `admin@system.com` | `admin123` | *N/A* |
| **Teacher** | `teacher@system.com` | `teacher123` | *N/A* |
| **Student** | `student@system.com` | `student123` | `ST001` |
| **Test Student** | `test@student.com` | `test123` | `ST002` |
