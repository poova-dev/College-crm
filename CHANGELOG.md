# 📝 Changelog — Apex College CRM Upgrade

All notable improvements, security overhauls, schema redesigns, and feature additions are documented below.

---

## [Version 2.0.0] — Complete Professional Re-Architecture

### 🗄️ Database & Schema Unification (Task 1 & 2)
- **Consolidated Dual SQL Files**: Replaced conflicting `test.sql` and `u726595168_kgasc.sql` into a single relational schema: `database/college_crm.sql`.
- **Relational Integrity**: Enforced `InnoDB` engine, `utf8mb4_unicode_ci` character set, auto-incrementing primary keys, and `FOREIGN KEY ... ON DELETE CASCADE` relationships across all tables (`students`, `teachers`, `attendance`, `exam_schedules`, `books`, `notices`, `events`).
- **Standardized Naming Conventions**: Converted snake_case columns (`first_name`, `last_name`, `register_number`, `year_of_study`, `department_id`, `created_at`, `updated_at`).
- **Comprehensive Indian Context Dataset**:
  - 6 Academic Departments (CSE, IT, ECE, MECH, CIVIL, BBA) with HOD details.
  - 1 Superadmin account (`admin` / `Admin@123`).
  - 12 Full-time faculty profiles (`Teacher@123`) across all departments.
  - 48 Realistic student enrollments (`Student@123`) with register numbers (`24CS001`–`24CS008`, `24IT001`–`24IT008`, etc.).
  - 10 Campus notices & circulars with pin priorities.
  - 15 Examination timetable schedules with exam rooms.
  - 25 Central library book entries with shelf locations and stock counts.
  - 44 Daily attendance entries.

---

### 🛡️ Critical Security Overhaul (Task 3)
- **PDO Prepared Statements**: Converted 100% of raw query strings to parameterized PDO prepared statements across public and authenticated portals.
- **Bcrypt Password Security**: Migrated from plaintext and obsolete MD5 passwords to industry-standard Bcrypt hashing using `password_hash()` and `password_verify()`.
- **XSS Mitigation**: Sanitized dynamic HTML rendering across all templates using `htmlspecialchars(..., ENT_QUOTES, 'UTF-8')` via `e()` helper function.
- **CSRF Defense**: Generated cryptographically random session tokens (`csrf_token()`) and validated on all POST forms.
- **Session Protection & Inactivity Expiration**:
  - Secure session headers (`httponly`, `use_only_cookies`).
  - Automatic session expiration after 30 minutes of idle time.
- **Role-Based Guards**:
  - `require_admin()` on all `/admin/*` pages.
  - `require_teacher()` on all `/teachers/*` pages.
  - `require_student()` on all `/student/*` pages.
- **Case-Sensitivity & File Name Cleanup**: Standardized all Linux-incompatible uppercase extensions (`lecture.PHP`, `registranpage.PHP`) to lowercase `.php`.
- **Masked Production Errors**: Secure PDO exception handling preventing database credential leakage in the event of downtime.

---

### 🎨 Modern UI/UX Redesign (Task 4)
- **Contemporary Academic Theme**: Engineered custom CSS variables (`#0f2b48` Deep Academic Navy, `#f59e0b` Warm Gold/Amber, `#2563eb` Royal Blue, `#f8fafc` Light Neutral).
- **Modern Typography**: Integrated Google Fonts (`Plus Jakarta Sans` & `Outfit`).
- **Micro-Interactions**: Hover lifts, smooth box shadows, soft badge pills, and responsive layout wrappers.
- **Unified Portal Login (`login.php`)**:
  - Tabbed interface switching between Admin, Faculty, and Student authentication.
  - 1-Click Demo Credential Auto-Fill buttons for effortless evaluation.
  - Password visibility toggle (show/hide eye icon).
- **Public Institutional Portal**:
  - Hero banner with quick navigation cards.
  - Dynamic KPI statistics counter (Students, Faculty, Programs, Library Books).
  - Live announcements ticker & department showcase cards.
  - Campus facilities grid and Google Map footer embed.

---

### ⚡ Module & Feature Implementations (Task 5)

#### 🏛️ Administrator Portal (`/admin/`)
- **Interactive KPI Dashboard**: Real-time metric counts, recent admissions table, department distribution grid, and administrative shortcuts.
- **Student Management (Full CRUD)**:
  - Add Student modal with automatic register number allocation and department selection.
  - Edit Student modal with pre-populated details.
  - Delete student with confirmation dialog.
  - Live client-side and server-side filtering by department, year of study, and search keywords.
- **Faculty Management (Full CRUD)**:
  - Add Teacher modal with qualification, designation, and Bcrypt password hashing.
  - Edit Teacher details and department reassignment.
  - Delete teacher with cascade protections.
- **Department Management (Full CRUD)**:
  - Add/Edit department code, name, and Head of Department (HOD).
  - Live enrolled students and assigned faculty count indicators.
- **Notice Board Management (Full CRUD)**:
  - Publish notices with category (Academic, Exam, Event, General, Fee) and target audience (All, Students, Teachers).
  - Pin/Unpin circulars to top of notice boards.
  - Edit and delete circulars.
- **Exam Schedule Management (Full CRUD)**:
  - Schedule examination papers with subject code, date, start/end time, and room number.
  - Timetable filtering by department and semester.
- **Library Catalog Inventory (Full CRUD)**:
  - Add, edit, and delete book titles with ISBN, total copies, available copies, and shelf locations.
  - Real-time stock status badge (Available / Issued Out).
- **Admin Accounts Management**:
  - Multi-admin support with role assignment (Admin, Superadmin, Moderator).
  - Self-deletion and superadmin deletion safeguards.

#### 👨‍🏫 Faculty Member Portal (`/teachers/`)
- **Faculty Dashboard**: Department student counter, today's attendance status, upcoming exam papers, and notice feed.
- **Interactive Attendance Register**:
  - Date picker and year-of-study selector.
  - Class roster with radio controls for `Present`, `Absent`, `Late`, and `On Leave`.
  - 1-Click **"Mark All Present"** and **"Mark All Absent"** quick action buttons.
  - Bulk upsert into database with PDO transactions.
  - Department attendance history logs with percentage progress indicators.
- **Department Students Directory**: Searchable list of enrolled students with contact info, DOB, and address.
- **Department Circulars Publisher**: Post announcements directly to department students.
- **Exam Timetable Viewer**: Department examination schedules and room numbers.
- **Faculty Profile**: Update contact phone number, academic qualification, specialization, and change account password.

#### 🎓 Student Portal (`/student/`)
- **Student Dashboard**: Official student profile ID card, semester attendance percentage meter with exam eligibility warning/success alerts, upcoming exam papers, and campus circulars.
- **My Attendance Breakdown**:
  - Total working sessions, present days, absent days, and late days.
  - Visual semester progress bar.
  - Date-by-date attendance log with marked faculty names and remarks.
- **Exam Timetable**: Complete examination schedule for student's department with examination hall guidelines.
- **Library Catalog Search**: Search central library books by title, author, category, or ISBN with available copy counts.
- **Notices & Circulars**: Category-filtered institutional notice board.

---

### 🧹 Codebase Cleanup
- Removed legacy duplicate scripts (`test.sql`, `u726595168_kgasc.sql`, `admin/admin.html`, `admin/parentlogin.php`, `admin/staff_management.php`, `teachers/teacherlogin.php`, `student/dashbord.php`, etc.).
- Verified zero PHP syntax errors across all workspace scripts using PHP 8 CLI linter.
