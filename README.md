# College CRM - Management System

A comprehensive College Relationship Management (CRM) system designed to streamline academic and administrative operations. This platform provides distinct portals for Admins, Faculty, Students, and Parents to manage academic records, communication, and college activities efficiently.

## 🚀 Features

### 🔐 Multi-Role Authentication
- **Admin Portal**: Centralized control for the entire institution.
- **Faculty/Staff Portal**: Tools for faculty to manage teaching and administrative tasks.
- **Student Portal**: Access to academic records, notices, and schedules.
- **Parent Portal**: Monitoring student progress and college updates.
- **OTP Verification**: Enhanced security for teacher registration.

### 🛠 Administrative Tools
- **User Management**: Add, edit, and delete staff, faculty, and student accounts.
- **Academic Setup**: Manage departments and exam schedules.
- **Communication**: Post notices and organize college events.
- **Library Management**: Digital tracking of library resources.
- **Staff Management**: Detailed dashboards for staff activities.

### 📅 College Operations
- **Notice Board**: Real-time updates for important college announcements.
- **Event Management**: Planning and displaying upcoming institutional events.
- **Exam Schedules**: Organized view of examination dates and times.
- **Library System**: Management of books and resources.

## 💻 Tech Stack

- **Backend**: PHP (7.4+)
- **Database**: MySQL (MariaDB)
- **Frontend**: HTML5, CSS3, JavaScript
- **Server**: Apache (via XAMPP/WAMP)

## 🛠 Installation Guide

### Prerequisites
- [XAMPP](https://www.apachefriends.org/) or [WAMP](https://www.wampserver.com/en/) installed on your machine.

### Setup Steps
1. **Clone the Repository**:
   ```bash
   git clone https://github.com/poova-dev/College-crm.git
   ```
2. **Move to Web Directory**:
   Copy the project folder to `C:/xampp/htdocs/` (Windows) or `/Applications/XAMPP/xamppfiles/htdocs/` (macOS).

3. **Database Setup**:
   - Open **phpMyAdmin** (`http://localhost/phpmyadmin`).
   - Create a new database named `test` (or as per your `config/db.php`).
   - Import the `test.sql` or `u726595168_kgasc.sql` file provided in the repository.

4. **Configuration**:
   - Update `config/db.php` if you have a different database name, user, or password.

5. **Run the Application**:
   - Open your browser and navigate to `http://localhost/College-crm/index.php`.

## 📁 Project Structure
- `/admin`: Admin-specific pages and logic.
- `/teachers`: Faculty registration and dashboard.
- `/student`: Student login and views.
- `/config`: Database connection settings.
- `/assets`: CSS, Images, and JavaScript files.
- `/includes`: Reusable components like headers, footers, and sidebars.

---
*Created by [poova-dev](https://github.com/poova-dev)*
