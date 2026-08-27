# 🎓 Apex College CRM & Campus Web Portal

A secure, modern, and production-ready **College Management System (CRM) & Public Institutional Web Portal** built with **PHP 8+**, **MySQL (PDO)**, **Bootstrap 5**, and **Vanilla CSS/JS**.

---

## 🌟 Overview & Architecture

Apex College CRM connects prospective applicants, enrolled students, faculty members, and administrative staff into a unified, high-performance platform.

```
College-crm/
├── admin/                     # Administrator Management Portal
│   ├── admin_dashboard.php    # Real-time institutional KPIs & quick shortcuts
│   ├── student_management.php # Complete student CRUD, search, and filters
│   ├── faculty_management.php # Teacher roster CRUD and department assignments
│   ├── departments.php        # Academic department CRUD & strength metrics
│   ├── notices.php            # Official circulars publisher & pin toggle
│   ├── exam_schedule.php      # Timetable creator & hall assignments
│   ├── library.php            # Central book catalog inventory & stock
│   ├── admin_management.php   # Multi-admin account management
│   ├── logout.php             # Session destruction & sign-out
│   └── includes/              # Admin layout headers, sidebar, topbar, footer
├── teachers/                  # Faculty Member Portal
│   ├── dashboard.php          # Daily timetable, KPI cards, student overview
│   ├── attendance.php         # Real-time roll call, bulk mark present/absent
│   ├── students.php           # Enrolled department student directory
│   ├── notices.php            # Department notices publisher & circulars
│   ├── exam_schedule.php      # Department exam schedules & hall lookup
│   ├── profile.php            # Personal faculty profile & password change
│   ├── logout.php             # Teacher session termination
│   └── includes/              # Faculty layout headers, sidebar, topbar, footer
├── student/                   # Student Academic Portal
│   ├── dashboard.php          # Student profile, attendance %, exam alerts
│   ├── attendance.php         # Date-by-date attendance breakdown & analytics
│   ├── exam_schedule.php      # Department examination timetable & hall guide
│   ├── library.php            # Live book search & availability checker
│   ├── notices.php            # Campus circulars & academic notices
│   ├── logout.php             # Student session termination
│   └── includes/              # Student layout headers, sidebar, topbar, footer
├── config/
│   ├── constants.php          # Global application definitions & session config
│   └── db.php                 # Environment-aware PDO database wrapper
├── database/
│   └── college_crm.sql        # Unified relational schema + rich dummy dataset
├── includes/
│   ├── auth.php               # Session security, CSRF protection, role guards
│   ├── header.php             # Public navigation header
│   └── footer.php             # Public footer & copyright
├── assets/
│   ├── css/
│   │   ├── style.css          # Modern academic UI theme & typography
│   │   └── dashboard.css      # Sidebar, topbar, KPI cards & table styles
│   └── js/
│       └── main.js            # Sidebar toggle, search filter, password toggle
├── index.php                  # Public college portal homepage
├── login.php                  # Unified role-based login portal (with 1-click demo fill)
├── registration.php           # Online student admission application
├── register.php               # Backend admission application processor
├── notices.php                # Public campus notice board & circulars
├── view_books.php             # Public library search directory
├── 404.php                    # Custom 404 error page
└── CHANGELOG.md               # Version history and upgrade log
```

---

## 🔒 Security Features Implemented

1. **100% Prepared Statements (PDO)**: Complete elimination of raw SQL queries. Protected against SQL Injection attacks.
2. **Bcrypt Password Hashing**: Passwords stored using `password_hash($pass, PASSWORD_BCRYPT)` and verified with `password_verify()`.
3. **Cross-Site Scripting (XSS) Sanitization**: All dynamic database outputs escaped using `htmlspecialchars(..., ENT_QUOTES, 'UTF-8')` via the `e()` helper.
4. **Cross-Site Request Forgery (CSRF) Protection**: Cryptographically secure CSRF tokens on all POST requests (`csrf_field()` and `validate_csrf()`).
5. **Session Security & Timeout**:
   - `session.cookie_httponly = 1`
   - `session.use_only_cookies = 1`
   - Automatic session invalidation after **30 minutes of inactivity**.
6. **Role-Based Access Control (RBAC)**: Strict role guards (`require_admin()`, `require_teacher()`, `require_student()`) on all dashboard endpoints.
7. **Production Error Shielding**: Database connection credentials and query errors masked with generic user-friendly messages while logging errors securely on the server.

---

## 🚀 Quick Setup & Installation Guide

### Prerequisites
- **PHP**: 8.0 or higher (with `pdo_mysql` extension enabled)
- **MySQL / MariaDB**: 5.7+ / 10.3+
- **Web Server**: Apache / Nginx / XAMPP / WAMP / MAMP

### 1. Database Setup
1. Open your MySQL client (e.g. phpMyAdmin, MySQL Workbench, or Terminal).
2. Create a database named `college_crm` (or any name of your choice):
   ```sql
   CREATE DATABASE college_crm CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
   ```
3. Import the unified database dump located at:
   ```
   database/college_crm.sql
   ```

### 2. Configure Database Credentials
Edit `config/db.php` or set environment variables:
```php
define('DB_HOST', getenv('DB_HOST') ?: '127.0.0.1');
define('DB_PORT', getenv('DB_PORT') ?: '3306');
define('DB_NAME', getenv('DB_NAME') ?: 'college_crm');
define('DB_USER', getenv('DB_USER') ?: 'root');
define('DB_PASS', getenv('DB_PASS') ?: '');
```

### 3. Start Local Web Server
If using PHP's built-in server:
```bash
php -S localhost:8000
```
Then navigate to: `http://localhost:8000`

---

## 🔑 Demo Credentials (1-Click Autofill Available on `login.php`)

| Role | Username / Identifier | Password | Access Level |
| :--- | :--- | :--- | :--- |
| **Admin** | `admin` *(or `admin@collegecrm.edu`)* | `Admin@123` | Full CRM Administrative Access |
| **Faculty (Teacher)** | `rajesh.sharma@collegecrm.edu` | `Teacher@123` | Computer Science Faculty Portal |
| **Faculty (Teacher)** | `priya.patel@collegecrm.edu` | `Teacher@123` | IT Faculty Portal |
| **Student** | `24CS001` *(or `aarav.sharma@student.edu`)* | `Student@123` | CS Student Portal (Aarav Sharma) |
| **Student** | `24IT001` *(or `rohan.gupta@student.edu`)* | `Student@123` | IT Student Portal (Rohan Gupta) |

> 💡 **Tip:** On `login.php`, click the **"1-Click Fill Demo Credentials"** button under any tab to immediately fill and test.

---

## 📊 Pre-Populated Dataset Summary

- **6 Academic Departments**: Computer Science & Engineering (CSE), Information Technology (IT), Electronics & Communication (ECE), Mechanical Engineering (MECH), Civil Engineering (CIVIL), Business Administration (BBA).
- **1 Superadmin**: System administrator account.
- **12 Faculty Members**: 2 professors per department with qualifications, designations, and contact numbers.
- **48 Students**: 8 students per department across 1st, 2nd, and 3rd Years with realistic register numbers (`24CS001`–`24CS008`, etc.).
- **10 Campus Notices**: Pinned and unpinned circulars across Academic, Exam, Holiday, and Event categories.
- **15 Exam Schedules**: Timetables with subject codes, dates, session slots, and exam hall numbers.
- **25 Library Books**: Computer science, engineering, mathematics, business, and literature volumes with shelf locations and availability tracking.
- **44+ Attendance Records**: Real roll calls with Present, Absent, Late, and On Leave statuses.

---

## 📄 License
This project is released under the **MIT License**.
