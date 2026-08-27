-- ==========================================================
-- COLLEGE CRM UNIFIED DATABASE SCHEMA & DUMMY DATA
-- Database: college_crm
-- Standard: MySQL 5.7+ / MariaDB 10.3+ / PHP 8+
-- ==========================================================

-- Note: If running on local MySQL, create database first: CREATE DATABASE college_crm; USE college_crm;
-- On shared hosts (InfinityFree/cPanel), select your database in phpMyAdmin and import this file directly.

SET FOREIGN_KEY_CHECKS = 0;

-- ----------------------------------------------------------
-- 1. Table: departments
-- ----------------------------------------------------------
DROP TABLE IF EXISTS `departments`;
CREATE TABLE `departments` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `name` VARCHAR(100) NOT NULL UNIQUE,
  `code` VARCHAR(20) NOT NULL UNIQUE,
  `description` TEXT NULL,
  `head_of_department` VARCHAR(100) NULL,
  `image` VARCHAR(255) DEFAULT 'department_default.jpg',
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------
-- 2. Table: admins
-- ----------------------------------------------------------
DROP TABLE IF EXISTS `admins`;
CREATE TABLE `admins` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `username` VARCHAR(50) NOT NULL UNIQUE,
  `full_name` VARCHAR(100) NOT NULL,
  `email` VARCHAR(100) NOT NULL UNIQUE,
  `password` VARCHAR(255) NOT NULL,
  `role` ENUM('superadmin', 'admin', 'moderator') NOT NULL DEFAULT 'admin',
  `is_active` TINYINT(1) NOT NULL DEFAULT 1,
  `last_login` DATETIME NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------
-- 3. Table: teachers (Faculty)
-- ----------------------------------------------------------
DROP TABLE IF EXISTS `teachers`;
CREATE TABLE `teachers` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `department_id` INT NOT NULL,
  `name` VARCHAR(100) NOT NULL,
  `email` VARCHAR(100) NOT NULL UNIQUE,
  `phone` VARCHAR(20) NOT NULL,
  `gender` ENUM('Male', 'Female', 'Other') NOT NULL,
  `designation` VARCHAR(100) NOT NULL DEFAULT 'Assistant Professor',
  `qualification` VARCHAR(100) NOT NULL DEFAULT 'M.Sc., M.Phil., Ph.D',
  `subject_assigned` VARCHAR(100) NULL,
  `joining_date` DATE NOT NULL,
  `address` TEXT NULL,
  `password` VARCHAR(255) NOT NULL,
  `is_active` TINYINT(1) NOT NULL DEFAULT 1,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  FOREIGN KEY (`department_id`) REFERENCES `departments`(`id`) ON DELETE CASCADE,
  INDEX `idx_teachers_department` (`department_id`),
  INDEX `idx_teachers_email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------
-- 4. Table: students
-- ----------------------------------------------------------
DROP TABLE IF EXISTS `students`;
CREATE TABLE `students` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `department_id` INT NOT NULL,
  `register_number` VARCHAR(30) NOT NULL UNIQUE,
  `roll_number` VARCHAR(30) NOT NULL UNIQUE,
  `first_name` VARCHAR(50) NOT NULL,
  `last_name` VARCHAR(50) NOT NULL,
  `email` VARCHAR(100) NOT NULL UNIQUE,
  `phone` VARCHAR(20) NOT NULL,
  `dob` DATE NOT NULL,
  `gender` ENUM('Male', 'Female', 'Other') NOT NULL,
  `year_of_study` ENUM('1st Year', '2nd Year', '3rd Year', '4th Year') NOT NULL DEFAULT '1st Year',
  `semester` ENUM('Semester 1', 'Semester 2', 'Semester 3', 'Semester 4', 'Semester 5', 'Semester 6') NOT NULL DEFAULT 'Semester 1',
  `address` TEXT NOT NULL,
  `admission_date` DATE NOT NULL,
  `password` VARCHAR(255) NOT NULL,
  `photo` VARCHAR(255) DEFAULT 'default_student.png',
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  FOREIGN KEY (`department_id`) REFERENCES `departments`(`id`) ON DELETE CASCADE,
  INDEX `idx_students_department` (`department_id`),
  INDEX `idx_students_reg_no` (`register_number`),
  INDEX `idx_students_roll_no` (`roll_number`),
  INDEX `idx_students_email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------
-- 5. Table: notices
-- ----------------------------------------------------------
DROP TABLE IF EXISTS `notices`;
CREATE TABLE `notices` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `department_id` INT NULL,
  `title` VARCHAR(255) NOT NULL,
  `content` TEXT NOT NULL,
  `category` ENUM('General', 'Academic', 'Exam', 'Event', 'Holiday', 'Fee') NOT NULL DEFAULT 'General',
  `target_audience` ENUM('all', 'students', 'teachers', 'parents') NOT NULL DEFAULT 'all',
  `is_pinned` TINYINT(1) NOT NULL DEFAULT 0,
  `posted_by` VARCHAR(100) NOT NULL DEFAULT 'Administration',
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  FOREIGN KEY (`department_id`) REFERENCES `departments`(`id`) ON DELETE SET NULL,
  INDEX `idx_notices_target` (`target_audience`),
  INDEX `idx_notices_pinned` (`is_pinned`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------
-- 6. Table: exam_schedules
-- ----------------------------------------------------------
DROP TABLE IF EXISTS `exam_schedules`;
CREATE TABLE `exam_schedules` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `department_id` INT NOT NULL,
  `subject_name` VARCHAR(150) NOT NULL,
  `subject_code` VARCHAR(30) NOT NULL,
  `semester` VARCHAR(50) NOT NULL,
  `exam_date` DATE NOT NULL,
  `start_time` TIME NOT NULL,
  `end_time` TIME NOT NULL,
  `room_number` VARCHAR(50) NOT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  FOREIGN KEY (`department_id`) REFERENCES `departments`(`id`) ON DELETE CASCADE,
  INDEX `idx_exam_dept` (`department_id`),
  INDEX `idx_exam_date` (`exam_date`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------
-- 7. Table: books (Library)
-- ----------------------------------------------------------
DROP TABLE IF EXISTS `books`;
CREATE TABLE `books` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `department_id` INT NULL,
  `title` VARCHAR(255) NOT NULL,
  `author` VARCHAR(255) NOT NULL,
  `category` VARCHAR(100) NOT NULL DEFAULT 'General',
  `isbn` VARCHAR(50) NULL UNIQUE,
  `total_copies` INT NOT NULL DEFAULT 5,
  `available_copies` INT NOT NULL DEFAULT 5,
  `shelf_location` VARCHAR(50) DEFAULT 'Rack A-1',
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  FOREIGN KEY (`department_id`) REFERENCES `departments`(`id`) ON DELETE SET NULL,
  INDEX `idx_books_category` (`category`),
  INDEX `idx_books_title` (`title`),
  INDEX `idx_books_isbn` (`isbn`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------
-- 8. Table: attendance
-- ----------------------------------------------------------
DROP TABLE IF EXISTS `attendance`;
CREATE TABLE `attendance` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `student_id` INT NOT NULL,
  `teacher_id` INT NULL,
  `attendance_date` DATE NOT NULL,
  `status` ENUM('present', 'absent', 'late', 'on_leave') NOT NULL DEFAULT 'present',
  `remarks` VARCHAR(255) NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  UNIQUE KEY `unique_student_date` (`student_id`, `attendance_date`),
  FOREIGN KEY (`student_id`) REFERENCES `students`(`id`) ON DELETE CASCADE,
  FOREIGN KEY (`teacher_id`) REFERENCES `teachers`(`id`) ON DELETE SET NULL,
  INDEX `idx_att_date` (`attendance_date`),
  INDEX `idx_att_status` (`status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------
-- 9. Table: events
-- ----------------------------------------------------------
DROP TABLE IF EXISTS `events`;
CREATE TABLE `events` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `title` VARCHAR(255) NOT NULL,
  `description` TEXT NOT NULL,
  `event_date` DATE NOT NULL,
  `event_time` VARCHAR(50) NULL,
  `location` VARCHAR(255) NOT NULL DEFAULT 'College Auditorium',
  `image` VARCHAR(255) DEFAULT 'event_default.jpg',
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------
-- 10. Table: class_routines
-- ----------------------------------------------------------
DROP TABLE IF EXISTS `class_routines`;
CREATE TABLE `class_routines` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `department_id` INT NOT NULL,
  `teacher_id` INT NULL,
  `day_of_week` ENUM('Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday') NOT NULL,
  `time_slot` VARCHAR(50) NOT NULL,
  `subject` VARCHAR(100) NOT NULL,
  `room_number` VARCHAR(50) NOT NULL DEFAULT 'Room 101',
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  FOREIGN KEY (`department_id`) REFERENCES `departments`(`id`) ON DELETE CASCADE,
  FOREIGN KEY (`teacher_id`) REFERENCES `teachers`(`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------
-- 11. Table: parents
-- ----------------------------------------------------------
DROP TABLE IF EXISTS `parents`;
CREATE TABLE `parents` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `student_id` INT NOT NULL,
  `name` VARCHAR(100) NOT NULL,
  `phone` VARCHAR(20) NOT NULL,
  `email` VARCHAR(100) NULL,
  `relationship` VARCHAR(50) DEFAULT 'Father',
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  FOREIGN KEY (`student_id`) REFERENCES `students`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

SET FOREIGN_KEY_CHECKS = 1;


-- ==========================================================
-- DUMMY DATA INSERTIONS
-- ==========================================================

-- ----------------------------------------------------------
-- 1. Insert Departments (6 core departments)
-- ----------------------------------------------------------
INSERT INTO `departments` (`id`, `name`, `code`, `description`, `head_of_department`, `image`) VALUES
(1, 'Computer Science', 'CS', 'Department of Computer Science & Engineering offers UG and PG programs with advanced computing, AI, Web and Software development labs.', 'Dr. Ramesh Kumar', 'cs_dept.jpg'),
(2, 'Commerce', 'COM', 'Department of Commerce provides specialized training in Financial Accounting, Corporate Taxation, Banking, and Business Management.', 'Dr. Anandhakrishnan', 'com_dept.jpg'),
(3, 'Mathematics', 'MATH', 'Department of Mathematics fosters analytical thinking, pure mathematics, applied statistics, and computational mathematical modeling.', 'Dr. Meenakshi Sundaram', 'math_dept.jpg'),
(4, 'English', 'ENG', 'Department of English Literature emphasizes language proficiency, comparative literature, creative writing, and linguistic communication.', 'Dr. Kavitha Rajan', 'eng_dept.jpg'),
(5, 'Physics', 'PHY', 'Department of Physics is equipped with cutting-edge optical, semiconductor, electronic, and material science research laboratories.', 'Dr. Suresh Balaji', 'phy_dept.jpg'),
(6, 'Business Administration', 'BBA', 'Department of Business Administration equips students with entrepreneurial leadership, marketing, human resources, and business analytics skills.', 'Dr. Deepa Natarajan', 'bba_dept.jpg');

-- ----------------------------------------------------------
-- 2. Insert Admin Account
-- Username: admin
-- Password: Admin@123 ($2y$10$yJflY0glUlg7ohBne51yY.8rtXWPHvITixeYtc4lsqmWDClAwQgq2)
-- ----------------------------------------------------------
INSERT INTO `admins` (`id`, `username`, `full_name`, `email`, `password`, `role`, `is_active`) VALUES
(1, 'admin', 'Chief System Administrator', 'admin@collegecrm.edu', '$2y$10$yJflY0glUlg7ohBne51yY.8rtXWPHvITixeYtc4lsqmWDClAwQgq2', 'superadmin', 1);

-- ----------------------------------------------------------
-- 3. Insert Teachers (12 Faculty members, 2 per dept)
-- Password for all: Teacher@123 ($2y$10$biaxZZC1LFzXinFqLXS43us0KD/gfQL5PXN8NLlarIOG8TE7/hRI2)
-- ----------------------------------------------------------
INSERT INTO `teachers` (`id`, `department_id`, `name`, `email`, `phone`, `gender`, `designation`, `qualification`, `subject_assigned`, `joining_date`, `password`) VALUES
(1, 1, 'Dr. Ramesh Kumar', 'ramesh.cs@college.edu', '9841012345', 'Male', 'Professor & Head', 'Ph.D in Computer Science', 'Artificial Intelligence & ML', '2015-06-15', '$2y$10$biaxZZC1LFzXinFqLXS43us0KD/gfQL5PXN8NLlarIOG8TE7/hRI2'),
(2, 1, 'Prof. Priya Sundaram', 'priya.cs@college.edu', '9841023456', 'Female', 'Assistant Professor', 'M.Tech, M.E in CSE', 'Database Management Systems', '2018-08-01', '$2y$10$biaxZZC1LFzXinFqLXS43us0KD/gfQL5PXN8NLlarIOG8TE7/hRI2'),
(3, 2, 'Dr. Anandhakrishnan M', 'anand.com@college.edu', '9841034567', 'Male', 'Associate Professor & Head', 'Ph.D in Commerce & Finance', 'Corporate Accounting', '2014-07-10', '$2y$10$biaxZZC1LFzXinFqLXS43us0KD/gfQL5PXN8NLlarIOG8TE7/hRI2'),
(4, 2, 'Prof. Lakshmi Narayanan', 'lakshmi.com@college.edu', '9841045678', 'Male', 'Assistant Professor', 'M.Com, M.Phil, NET', 'Banking Law & Practices', '2019-01-05', '$2y$10$biaxZZC1LFzXinFqLXS43us0KD/gfQL5PXN8NLlarIOG8TE7/hRI2'),
(5, 3, 'Dr. Meenakshi Sundaram', 'meenakshi.math@college.edu', '9841056789', 'Female', 'Professor & Head', 'Ph.D in Applied Mathematics', 'Discrete Mathematics & Graph Theory', '2013-09-20', '$2y$10$biaxZZC1LFzXinFqLXS43us0KD/gfQL5PXN8NLlarIOG8TE7/hRI2'),
(6, 3, 'Prof. Vigneshwar Murugan', 'vignesh.math@college.edu', '9841067890', 'Male', 'Assistant Professor', 'M.Sc., B.Ed, SET', 'Differential Equations & Calculus', '2020-03-12', '$2y$10$biaxZZC1LFzXinFqLXS43us0KD/gfQL5PXN8NLlarIOG8TE7/hRI2'),
(7, 4, 'Dr. Kavitha Rajan', 'kavitha.eng@college.edu', '9841078901', 'Female', 'Associate Professor & Head', 'Ph.D in English Literature', 'Modern British Literature', '2016-02-18', '$2y$10$biaxZZC1LFzXinFqLXS43us0KD/gfQL5PXN8NLlarIOG8TE7/hRI2'),
(8, 4, 'Prof. Saravanan Shanmugam', 'saravanan.eng@college.edu', '9841089012', 'Male', 'Assistant Professor', 'M.A., M.Phil in English', 'Communicative English & Phonetics', '2021-07-01', '$2y$10$biaxZZC1LFzXinFqLXS43us0KD/gfQL5PXN8NLlarIOG8TE7/hRI2'),
(9, 5, 'Dr. Suresh Balaji', 'suresh.phy@college.edu', '9841090123', 'Male', 'Professor & Head', 'Ph.D in Solid State Physics', 'Quantum Mechanics & Optics', '2012-05-14', '$2y$10$biaxZZC1LFzXinFqLXS43us0KD/gfQL5PXN8NLlarIOG8TE7/hRI2'),
(10, 5, 'Prof. Revathi Subramanian', 'revathi.phy@college.edu', '9841101234', 'Female', 'Assistant Professor', 'M.Sc., M.Phil in Physics', 'Electromagnetism & Electronics', '2019-11-25', '$2y$10$biaxZZC1LFzXinFqLXS43us0KD/gfQL5PXN8NLlarIOG8TE7/hRI2'),
(11, 6, 'Dr. Deepa Natarajan', 'deepa.bba@college.edu', '9841112345', 'Female', 'Associate Professor & Head', 'Ph.D in Management Studies', 'Strategic Management & HR', '2017-04-10', '$2y$10$biaxZZC1LFzXinFqLXS43us0KD/gfQL5PXN8NLlarIOG8TE7/hRI2'),
(12, 6, 'Prof. Karthik Senthil', 'karthik.bba@college.edu', '9841123456', 'Male', 'Assistant Professor', 'MBA in Marketing, UGC-NET', 'Marketing Principles & Analytics', '2020-09-15', '$2y$10$biaxZZC1LFzXinFqLXS43us0KD/gfQL5PXN8NLlarIOG8TE7/hRI2');

-- ----------------------------------------------------------
-- 4. Insert Students (48 Students across 6 departments)
-- Password for all: Student@123 ($2y$10$BOWHfeI1.0xFHHuPazLUdu0XX8rAvVbOPvWc3eM988O/7ldH0vdSe)
-- ----------------------------------------------------------
INSERT INTO `students` (`id`, `department_id`, `register_number`, `roll_number`, `first_name`, `last_name`, `email`, `phone`, `dob`, `gender`, `year_of_study`, `semester`, `address`, `admission_date`, `password`) VALUES
-- Computer Science (Dept 1)
(1, 1, '24CS001', 'CS2401', 'Aadhavan', 'Selvam', 'aadhavan.cs@collegecrm.edu', '9876543210', '2004-05-14', 'Male', '1st Year', 'Semester 1', '12 Gandhi Road, Anna Nagar, Chennai', '2024-06-10', '$2y$10$BOWHfeI1.0xFHHuPazLUdu0XX8rAvVbOPvWc3eM988O/7ldH0vdSe'),
(2, 1, '24CS002', 'CS2402', 'Bhavani', 'Ramesh', 'bhavani.cs@collegecrm.edu', '9876543211', '2004-08-22', 'Female', '1st Year', 'Semester 1', '45 Cross Street, RS Puram, Coimbatore', '2024-06-10', '$2y$10$BOWHfeI1.0xFHHuPazLUdu0XX8rAvVbOPvWc3eM988O/7ldH0vdSe'),
(3, 1, '24CS003', 'CS2403', 'Chandran', 'Murugan', 'chandran.cs@collegecrm.edu', '9876543212', '2003-11-09', 'Male', '2nd Year', 'Semester 3', '88 Main Bazaar, Thanjavur', '2023-06-12', '$2y$10$BOWHfeI1.0xFHHuPazLUdu0XX8rAvVbOPvWc3eM988O/7ldH0vdSe'),
(4, 1, '24CS004', 'CS2404', 'Divya', 'Lakshmanan', 'divya.cs@collegecrm.edu', '9876543213', '2003-03-18', 'Female', '2nd Year', 'Semester 3', '10 Nehru Nagar, Madurai', '2023-06-12', '$2y$10$BOWHfeI1.0xFHHuPazLUdu0XX8rAvVbOPvWc3eM988O/7ldH0vdSe'),
(5, 1, '24CS005', 'CS2405', 'Ezhil', 'Vasanthan', 'ezhil.cs@collegecrm.edu', '9876543214', '2002-09-30', 'Male', '3rd Year', 'Semester 5', '23 Temple Street, Tiruchirappalli', '2022-06-15', '$2y$10$BOWHfeI1.0xFHHuPazLUdu0XX8rAvVbOPvWc3eM988O/7ldH0vdSe'),
(6, 1, '24CS006', 'CS2406', 'Gowri', 'Manikandan', 'gowri.cs@collegecrm.edu', '9876543215', '2002-12-05', 'Female', '3rd Year', 'Semester 5', '71 Kamaraj Salai, Salem', '2022-06-15', '$2y$10$BOWHfeI1.0xFHHuPazLUdu0XX8rAvVbOPvWc3eM988O/7ldH0vdSe'),
(7, 1, '24CS007', 'CS2407', 'Hariharan', 'Sundar', 'hari.cs@collegecrm.edu', '9876543216', '2004-01-25', 'Male', '1st Year', 'Semester 1', '14 North Car Street, Karur', '2024-06-10', '$2y$10$BOWHfeI1.0xFHHuPazLUdu0XX8rAvVbOPvWc3eM988O/7ldH0vdSe'),
(8, 1, '24CS008', 'CS2408', 'Janani', 'Ravichandran', 'janani.cs@collegecrm.edu', '9876543217', '2003-07-14', 'Female', '2nd Year', 'Semester 3', '52 Bharathiyar Road, Erode', '2023-06-12', '$2y$10$BOWHfeI1.0xFHHuPazLUdu0XX8rAvVbOPvWc3eM988O/7ldH0vdSe'),

-- Commerce (Dept 2)
(9, 2, '24COM001', 'COM2401', 'Karthik', 'Natarajan', 'karthik.com@collegecrm.edu', '9876543218', '2004-06-19', 'Male', '1st Year', 'Semester 1', '33 Trunk Road, Vellore', '2024-06-10', '$2y$10$BOWHfeI1.0xFHHuPazLUdu0XX8rAvVbOPvWc3eM988O/7ldH0vdSe'),
(10, 2, '24COM002', 'COM2402', 'Lavanya', 'Balasubramanian', 'lavanya.com@collegecrm.edu', '9876543219', '2004-10-12', 'Female', '1st Year', 'Semester 1', '60 Periyar Street, Dindigul', '2024-06-10', '$2y$10$BOWHfeI1.0xFHHuPazLUdu0XX8rAvVbOPvWc3eM988O/7ldH0vdSe'),
(11, 2, '24COM003', 'COM2403', 'Manoj', 'Kalyan', 'manoj.com@collegecrm.edu', '9876543220', '2003-04-02', 'Male', '2nd Year', 'Semester 3', '17 Sivan Koil Street, Kumbakonam', '2023-06-12', '$2y$10$BOWHfeI1.0xFHHuPazLUdu0XX8rAvVbOPvWc3eM988O/7ldH0vdSe'),
(12, 2, '24COM004', 'COM2404', 'Nithya', 'Gopal', 'nithya.com@collegecrm.edu', '9876543221', '2003-08-27', 'Female', '2nd Year', 'Semester 3', '84 West Boulevard, Tiruchirappalli', '2023-06-12', '$2y$10$BOWHfeI1.0xFHHuPazLUdu0XX8rAvVbOPvWc3eM988O/7ldH0vdSe'),
(13, 2, '24COM005', 'COM2405', 'Pradeep', 'Kumar', 'pradeep.com@collegecrm.edu', '9876543222', '2002-11-15', 'Male', '3rd Year', 'Semester 5', '9 Park View, Tambaram, Chennai', '2022-06-15', '$2y$10$BOWHfeI1.0xFHHuPazLUdu0XX8rAvVbOPvWc3eM988O/7ldH0vdSe'),
(14, 2, '24COM006', 'COM2406', 'Radhika', 'Srinivasan', 'radhika.com@collegecrm.edu', '9876543223', '2002-02-20', 'Female', '3rd Year', 'Semester 5', '28 VOC Street, Tirunelveli', '2022-06-15', '$2y$10$BOWHfeI1.0xFHHuPazLUdu0XX8rAvVbOPvWc3eM988O/7ldH0vdSe'),
(15, 2, '24COM007', 'COM2407', 'Santhosh', 'Anand', 'santhosh.com@collegecrm.edu', '9876543224', '2004-09-08', 'Male', '1st Year', 'Semester 1', '5 High School Road, Pudukkottai', '2024-06-10', '$2y$10$BOWHfeI1.0xFHHuPazLUdu0XX8rAvVbOPvWc3eM988O/7ldH0vdSe'),
(16, 2, '24COM008', 'COM2408', 'Swathi', 'Venkat', 'swathi.com@collegecrm.edu', '9876543225', '2003-12-19', 'Female', '2nd Year', 'Semester 3', '41 Lake View Street, Kodaikanal', '2023-06-12', '$2y$10$BOWHfeI1.0xFHHuPazLUdu0XX8rAvVbOPvWc3eM988O/7ldH0vdSe'),

-- Mathematics (Dept 3)
(17, 3, '24MATH001', 'MATH2401', 'Arun', 'Prakash', 'arun.math@collegecrm.edu', '9876543226', '2004-03-11', 'Male', '1st Year', 'Semester 1', '19 College Road, Nagercoil', '2024-06-10', '$2y$10$BOWHfeI1.0xFHHuPazLUdu0XX8rAvVbOPvWc3eM988O/7ldH0vdSe'),
(18, 3, '24MATH002', 'MATH2402', 'Deepika', 'Moorthy', 'deepika.math@collegecrm.edu', '9876543227', '2004-07-29', 'Female', '1st Year', 'Semester 1', '72 Station Road, Cuddalore', '2024-06-10', '$2y$10$BOWHfeI1.0xFHHuPazLUdu0XX8rAvVbOPvWc3eM988O/7ldH0vdSe'),
(19, 3, '24MATH003', 'MATH2403', 'Gautham', 'Sridhar', 'gautham.math@collegecrm.edu', '9876543228', '2003-01-16', 'Male', '2nd Year', 'Semester 3', '55 Beach Road, Tuticorin', '2023-06-12', '$2y$10$BOWHfeI1.0xFHHuPazLUdu0XX8rAvVbOPvWc3eM988O/7ldH0vdSe'),
(20, 3, '24MATH004', 'MATH2404', 'Harini', 'Rangarajan', 'harini.math@collegecrm.edu', '9876543229', '2003-05-24', 'Female', '2nd Year', 'Semester 3', '31 South Street, Mayiladuthurai', '2023-06-12', '$2y$10$BOWHfeI1.0xFHHuPazLUdu0XX8rAvVbOPvWc3eM988O/7ldH0vdSe'),
(21, 3, '24MATH005', 'MATH2405', 'Jeeva', 'Kannan', 'jeeva.math@collegecrm.edu', '9876543230', '2002-10-08', 'Male', '3rd Year', 'Semester 5', '16 Market Lane, Theni', '2022-06-15', '$2y$10$BOWHfeI1.0xFHHuPazLUdu0XX8rAvVbOPvWc3eM988O/7ldH0vdSe'),
(22, 3, '24MATH006', 'MATH2406', 'Keerthana', 'Velusamy', 'keerthana.math@collegecrm.edu', '9876543231', '2002-04-14', 'Female', '3rd Year', 'Semester 5', '90 Palace Road, Ramanathapuram', '2022-06-15', '$2y$10$BOWHfeI1.0xFHHuPazLUdu0XX8rAvVbOPvWc3eM988O/7ldH0vdSe'),
(23, 3, '24MATH007', 'MATH2407', 'Lokesh', 'Dhanapal', 'lokesh.math@collegecrm.edu', '9876543232', '2004-12-01', 'Male', '1st Year', 'Semester 1', '68 Green Park, Hosur', '2024-06-10', '$2y$10$BOWHfeI1.0xFHHuPazLUdu0XX8rAvVbOPvWc3eM988O/7ldH0vdSe'),
(24, 3, '24MATH008', 'MATH2408', 'Mythili', 'Somu', 'mythili.math@collegecrm.edu', '9876543233', '2003-06-17', 'Female', '2nd Year', 'Semester 3', '24 Mill Road, Pollachi', '2023-06-12', '$2y$10$BOWHfeI1.0xFHHuPazLUdu0XX8rAvVbOPvWc3eM988O/7ldH0vdSe'),

-- English (Dept 4)
(25, 4, '24ENG001', 'ENG2401', 'Naveen', 'Chandrasekar', 'naveen.eng@collegecrm.edu', '9876543234', '2004-02-17', 'Male', '1st Year', 'Semester 1', '11 Fort Street, Tirupattur', '2024-06-10', '$2y$10$BOWHfeI1.0xFHHuPazLUdu0XX8rAvVbOPvWc3eM988O/7ldH0vdSe'),
(26, 4, '24ENG002', 'ENG2402', 'Pavithra', 'Govindaraj', 'pavithra.eng@collegecrm.edu', '9876543235', '2004-09-13', 'Female', '1st Year', 'Semester 1', '43 Garden Street, Ooty', '2024-06-10', '$2y$10$BOWHfeI1.0xFHHuPazLUdu0XX8rAvVbOPvWc3eM988O/7ldH0vdSe'),
(27, 4, '24ENG003', 'ENG2403', 'Raghav', 'Kishore', 'raghav.eng@collegecrm.edu', '9876543236', '2003-08-04', 'Male', '2nd Year', 'Semester 3', '85 Gandhi Nagar, Krishnagiri', '2023-06-12', '$2y$10$BOWHfeI1.0xFHHuPazLUdu0XX8rAvVbOPvWc3eM988O/7ldH0vdSe'),
(28, 4, '24ENG004', 'ENG2404', 'Sneha', 'Parthiban', 'sneha.eng@collegecrm.edu', '9876543237', '2003-10-31', 'Female', '2nd Year', 'Semester 3', '29 River View, Namakkal', '2023-06-12', '$2y$10$BOWHfeI1.0xFHHuPazLUdu0XX8rAvVbOPvWc3eM988O/7ldH0vdSe'),
(29, 4, '24ENG005', 'ENG2405', 'Tharun', 'Aditya', 'tharun.eng@collegecrm.edu', '9876543238', '2002-07-21', 'Male', '3rd Year', 'Semester 5', '73 Hill View, Dharmapuri', '2022-06-15', '$2y$10$BOWHfeI1.0xFHHuPazLUdu0XX8rAvVbOPvWc3eM988O/7ldH0vdSe'),
(30, 4, '24ENG006', 'ENG2406', 'Uma', 'Maheswari', 'uma.eng@collegecrm.edu', '9876543239', '2002-01-09', 'Female', '3rd Year', 'Semester 5', '18 Old Bus Stand, Ariyalur', '2022-06-15', '$2y$10$BOWHfeI1.0xFHHuPazLUdu0XX8rAvVbOPvWc3eM988O/7ldH0vdSe'),
(31, 4, '24ENG007', 'ENG2407', 'Varun', 'Tej', 'varun.eng@collegecrm.edu', '9876543240', '2004-11-28', 'Male', '1st Year', 'Semester 1', '62 Car Street, Perambalur', '2024-06-10', '$2y$10$BOWHfeI1.0xFHHuPazLUdu0XX8rAvVbOPvWc3eM988O/7ldH0vdSe'),
(32, 4, '24ENG008', 'ENG2408', 'Yamuna', 'Shankar', 'yamuna.eng@collegecrm.edu', '9876543241', '2003-03-05', 'Female', '2nd Year', 'Semester 3', '37 New Colony, Sivagangai', '2023-06-12', '$2y$10$BOWHfeI1.0xFHHuPazLUdu0XX8rAvVbOPvWc3eM988O/7ldH0vdSe'),

-- Physics (Dept 5)
(33, 5, '24PHY001', 'PHY2401', 'Akash', 'Gurunathan', 'akash.phy@collegecrm.edu', '9876543242', '2004-04-15', 'Male', '1st Year', 'Semester 1', '94 High Road, Virudhunagar', '2024-06-10', '$2y$10$BOWHfeI1.0xFHHuPazLUdu0XX8rAvVbOPvWc3eM988O/7ldH0vdSe'),
(34, 5, '24PHY002', 'PHY2402', 'Brindha', 'Sarathy', 'brindha.phy@collegecrm.edu', '9876543243', '2004-12-10', 'Female', '1st Year', 'Semester 1', '50 West Street, Nagapattinam', '2024-06-10', '$2y$10$BOWHfeI1.0xFHHuPazLUdu0XX8rAvVbOPvWc3eM988O/7ldH0vdSe'),
(35, 5, '24PHY003', 'PHY2403', 'Charan', 'Raj', 'charan.phy@collegecrm.edu', '9876543244', '2003-09-14', 'Male', '2nd Year', 'Semester 3', '26 Big Bazaar, Tiruvarur', '2023-06-12', '$2y$10$BOWHfeI1.0xFHHuPazLUdu0XX8rAvVbOPvWc3eM988O/7ldH0vdSe'),
(36, 5, '24PHY004', 'PHY2404', 'Dhanalakshmi', 'M', 'dhana.phy@collegecrm.edu', '9876543245', '2003-02-26', 'Female', '2nd Year', 'Semester 3', '81 East Coast Road, Karaikal', '2023-06-12', '$2y$10$BOWHfeI1.0xFHHuPazLUdu0XX8rAvVbOPvWc3eM988O/7ldH0vdSe'),
(37, 5, '24PHY005', 'PHY2405', 'Elango', 'Ponnusamy', 'elango.phy@collegecrm.edu', '9876543246', '2002-08-19', 'Male', '3rd Year', 'Semester 5', '15 North Street, Chidambaram', '2022-06-15', '$2y$10$BOWHfeI1.0xFHHuPazLUdu0XX8rAvVbOPvWc3eM988O/7ldH0vdSe'),
(38, 5, '24PHY006', 'PHY2406', 'Gayathri', 'Krishnan', 'gayathri.phy@collegecrm.edu', '9876543247', '2002-06-03', 'Female', '3rd Year', 'Semester 5', '48 Court Road, Chengalpattu', '2022-06-15', '$2y$10$BOWHfeI1.0xFHHuPazLUdu0XX8rAvVbOPvWc3eM988O/7ldH0vdSe'),
(39, 5, '24PHY007', 'PHY2407', 'Hemachandran', 'V', 'hema.phy@collegecrm.edu', '9876543248', '2004-01-30', 'Male', '1st Year', 'Semester 1', '39 Kamarajar Salai, Kanchipuram', '2024-06-10', '$2y$10$BOWHfeI1.0xFHHuPazLUdu0XX8rAvVbOPvWc3eM988O/7ldH0vdSe'),
(40, 5, '24PHY008', 'PHY2408', 'Indhuja', 'Raman', 'indhu.phy@collegecrm.edu', '9876543249', '2003-11-22', 'Female', '2nd Year', 'Semester 3', '67 Lake Street, Tiruvannamalai', '2023-06-12', '$2y$10$BOWHfeI1.0xFHHuPazLUdu0XX8rAvVbOPvWc3eM988O/7ldH0vdSe'),

-- Business Administration (Dept 6)
(41, 6, '24BBA001', 'BBA2401', 'Jagadeesh', 'Venkatesan', 'jagadeesh.bba@collegecrm.edu', '9876543250', '2004-07-07', 'Male', '1st Year', 'Semester 1', '83 Cross Cut Road, Gandhipuram, Coimbatore', '2024-06-10', '$2y$10$BOWHfeI1.0xFHHuPazLUdu0XX8rAvVbOPvWc3eM988O/7ldH0vdSe'),
(42, 6, '24BBA002', 'BBA2402', 'Kanimozhi', 'Tamilarasan', 'kanimozhi.bba@collegecrm.edu', '9876543251', '2004-05-18', 'Female', '1st Year', 'Semester 1', '27 Mettur Road, Erode', '2024-06-10', '$2y$10$BOWHfeI1.0xFHHuPazLUdu0XX8rAvVbOPvWc3eM988O/7ldH0vdSe'),
(43, 6, '24BBA003', 'BBA2403', 'Lingesh', 'Muthu', 'lingesh.bba@collegecrm.edu', '9876543252', '2003-10-14', 'Male', '2nd Year', 'Semester 3', '63 West Veli Street, Madurai', '2023-06-12', '$2y$10$BOWHfeI1.0xFHHuPazLUdu0XX8rAvVbOPvWc3eM988O/7ldH0vdSe'),
(44, 6, '24BBA004', 'BBA2404', 'Monisha', 'David', 'monisha.bba@collegecrm.edu', '9876543253', '2003-04-25', 'Female', '2nd Year', 'Semester 3', '91 Salai Road, Tiruchirappalli', '2023-06-12', '$2y$10$BOWHfeI1.0xFHHuPazLUdu0XX8rAvVbOPvWc3eM988O/7ldH0vdSe'),
(45, 6, '24BBA005', 'BBA2405', 'Nishanth', 'Jayaraman', 'nishanth.bba@collegecrm.edu', '9876543254', '2002-12-12', 'Male', '3rd Year', 'Semester 5', '46 Ponmeni Main Road, Madurai', '2022-06-15', '$2y$10$BOWHfeI1.0xFHHuPazLUdu0XX8rAvVbOPvWc3eM988O/7ldH0vdSe'),
(46, 6, '24BBA006', 'BBA2406', 'Pooja', 'Shankar', 'pooja.bba@collegecrm.edu', '9876543255', '2002-09-02', 'Female', '3rd Year', 'Semester 5', '13 Gandhi Park, Pollachi', '2022-06-15', '$2y$10$BOWHfeI1.0xFHHuPazLUdu0XX8rAvVbOPvWc3eM988O/7ldH0vdSe'),
(47, 6, '24BBA007', 'BBA2407', 'Rohit', 'Sundaram', 'rohit.bba@collegecrm.edu', '9876543256', '2004-03-21', 'Male', '1st Year', 'Semester 1', '78 Bye Pass Road, Tirunelveli', '2024-06-10', '$2y$10$BOWHfeI1.0xFHHuPazLUdu0XX8rAvVbOPvWc3eM988O/7ldH0vdSe'),
(48, 6, '24BBA008', 'BBA2408', 'Sandhya', 'Kannan', 'sandhya.bba@collegecrm.edu', '9876543257', '2003-08-11', 'Female', '2nd Year', 'Semester 3', '35 Palayamkottai Road, Tuticorin', '2023-06-12', '$2y$10$BOWHfeI1.0xFHHuPazLUdu0XX8rAvVbOPvWc3eM988O/7ldH0vdSe');

-- ----------------------------------------------------------
-- 5. Insert Notices (10 realistic college notices)
-- ----------------------------------------------------------
INSERT INTO `notices` (`id`, `department_id`, `title`, `content`, `category`, `target_audience`, `is_pinned`, `posted_by`, `created_at`) VALUES
(1, NULL, 'End Semester Examination Timetable Released (Nov-Dec 2026)', 'The comprehensive schedule for the upcoming November-December 2026 Semester Examinations has been published. All undergraduate and postgraduate students are requested to download their hall tickets from the student portal and review room assignments.', 'Exam', 'all', 1, 'Controller of Examinations', '2026-08-20 09:30:00'),
(2, NULL, 'Annual College Cultural Fest "Tarang 2026" - Call for Registrations', 'We are delighted to announce that our flagship Annual Inter-College Cultural Extravaganza "Tarang 2026" will take place on September 18-20, 2026. Events include Dance, Music, Drama, Coding Hackathon, and Literary Arts. Student coordinators must register their teams at the student activity centre.', 'Event', 'all', 1, 'Cultural Committee', '2026-08-18 11:00:00'),
(3, NULL, 'Even Semester Tuition Fee Payment Deadline - Aug 31, 2026', 'All students who have not yet cleared their semester tuition fees and laboratory dues are instructed to complete their online payments via the college payment portal on or before August 31, 2026 to avoid late penalty charges.', 'Fee', 'students', 0, 'Finance & Accounts Office', '2026-08-15 14:20:00'),
(4, 1, 'Guest Lecture: "Next-Gen Artificial Intelligence & Quantum Computing"', 'The Department of Computer Science is organizing a special guest lecture by Dr. S. K. Narayanan, Senior Principal Scientist at Microsoft AI Labs on Friday at 10:30 AM in Seminar Hall 1. Attendance is mandatory for 2nd and 3rd year CS students.', 'Academic', 'students', 0, 'Dr. Ramesh Kumar (HOD CS)', '2026-08-22 10:15:00'),
(5, NULL, 'Campus Placement Drive by TCS, Infosys & Wipro for Final Year Students', 'The Training and Placement Cell is hosting the Phase 1 Campus Recruitment Drive starting from September 5, 2026. Eligible students with 60% and above aggregate with no standing arrears must upload their updated resume on the portal before August 30.', 'General', 'students', 1, 'Placement Cell', '2026-08-21 16:45:00'),
(6, NULL, 'National Science Day Science Exhibition & Model Presentation', 'Entries are invited from students of all science streams (Physics, Mathematics, Computer Science) for the National Science Day intra-college project exhibition. Cash prizes and certificates will be awarded to top 3 innovations.', 'Event', 'students', 0, 'Science Club', '2026-08-10 10:00:00'),
(7, NULL, 'Library Book Return Notice for Graduating & Continuing Batches', 'Students holding overdue library books issued during the previous semester are advised to return or renew them at the Central Library circulation counter by Friday to avoid fine escalation.', 'General', 'students', 0, 'Chief Librarian', '2026-08-12 12:00:00'),
(8, NULL, 'Faculty Development Program (FDP) on Outcome-Based Education (OBE)', 'A 3-day Faculty Development Program on "Outcome-Based Pedagogical Methods & NAAC Accreditation Readiness" will be conducted from September 10-12 in the Conference Hall. All teaching faculty are requested to register.', 'Academic', 'teachers', 0, 'IQAC Coordinator', '2026-08-14 09:00:00'),
(9, NULL, 'Independence Day Holiday & Flag Hoisting Ceremony', 'On the occasion of Independence Day, the college campus will observe a holiday. The ceremonial National Flag Hoisting will take place at 8:30 AM on the college grounds. All staff and students are cordially invited.', 'Holiday', 'all', 0, 'Principal Office', '2026-08-13 17:00:00'),
(10, 6, 'Workshop on Entrepreneurship & Startup Venture Capital', 'The Department of Business Administration is conducting a one-day interactive workshop with angel investors and industry startup founders on August 28, 2026 in the MBA Seminar Hall.', 'Academic', 'students', 0, 'Dr. Deepa Natarajan (HOD BBA)', '2026-08-24 11:30:00');

-- ----------------------------------------------------------
-- 6. Insert Exam Schedules (15 schedules across departments)
-- ----------------------------------------------------------
INSERT INTO `exam_schedules` (`id`, `department_id`, `subject_name`, `subject_code`, `semester`, `exam_date`, `start_time`, `end_time`, `room_number`) VALUES
(1, 1, 'Design and Analysis of Algorithms', 'CS501', 'Semester 5', '2026-09-15', '09:30:00', '12:30:00', 'Exam Hall A-101'),
(2, 1, 'Database Management Systems & SQL', 'CS302', 'Semester 3', '2026-09-17', '09:30:00', '12:30:00', 'Exam Hall A-102'),
(3, 1, 'Programming in Python & C++', 'CS101', 'Semester 1', '2026-09-19', '09:30:00', '12:30:00', 'Exam Hall A-103'),
(4, 2, 'Corporate Accounting & Auditing', 'COM501', 'Semester 5', '2026-09-15', '09:30:00', '12:30:00', 'Exam Hall B-201'),
(5, 2, 'Financial Management & Markets', 'COM302', 'Semester 3', '2026-09-17', '09:30:00', '12:30:00', 'Exam Hall B-202'),
(6, 2, 'Principles of Management & Banking', 'COM101', 'Semester 1', '2026-09-19', '09:30:00', '12:30:00', 'Exam Hall B-203'),
(7, 3, 'Linear Algebra & Matrix Theory', 'MATH501', 'Semester 5', '2026-09-16', '09:30:00', '12:30:00', 'Exam Hall C-301'),
(8, 3, 'Calculus & Differential Geometry', 'MATH302', 'Semester 3', '2026-09-18', '09:30:00', '12:30:00', 'Exam Hall C-302'),
(9, 3, 'Algebra & Trigonometry', 'MATH101', 'Semester 1', '2026-09-21', '09:30:00', '12:30:00', 'Exam Hall C-303'),
(10, 4, 'Shakespeare & Elizabethan Drama', 'ENG501', 'Semester 5', '2026-09-16', '09:30:00', '12:30:00', 'Language Hall L-1'),
(11, 4, 'History of English Literature', 'ENG302', 'Semester 3', '2026-09-18', '09:30:00', '12:30:00', 'Language Hall L-2'),
(12, 4, 'Communicative English & Grammar', 'ENG101', 'Semester 1', '2026-09-21', '09:30:00', '12:30:00', 'Language Hall L-3'),
(13, 5, 'Quantum Physics & Relativity', 'PHY501', 'Semester 5', '2026-09-15', '09:30:00', '12:30:00', 'Science Block S-101'),
(14, 5, 'Optics, Waves & Acoustic Systems', 'PHY302', 'Semester 3', '2026-09-17', '09:30:00', '12:30:00', 'Science Block S-102'),
(15, 6, 'Strategic Marketing & Consumer Analytics', 'BBA501', 'Semester 5', '2026-09-16', '09:30:00', '12:30:00', 'Management Hall M-1');

-- ----------------------------------------------------------
-- 7. Insert Books (25 standard library books)
-- ----------------------------------------------------------
INSERT INTO `books` (`id`, `department_id`, `title`, `author`, `category`, `isbn`, `total_copies`, `available_copies`, `shelf_location`) VALUES
(1, 1, 'Introduction to Algorithms (CLRS)', 'Thomas H. Cormen, Charles E. Leiserson', 'Computer Science', '9780262033848', 12, 10, 'Rack CS-01'),
(2, 1, 'Clean Code: A Handbook of Agile Software Craftsmanship', 'Robert C. Martin', 'Computer Science', '9780132350884', 8, 6, 'Rack CS-02'),
(3, 1, 'Database System Concepts (7th Edition)', 'Abraham Silberschatz, Henry Korth', 'Computer Science', '9780078022159', 10, 8, 'Rack CS-03'),
(4, 1, 'Artificial Intelligence: A Modern Approach', 'Stuart Russell, Peter Norvig', 'Computer Science', '9780136042594', 7, 5, 'Rack CS-04'),
(5, 1, 'Python Crash Course (3rd Edition)', 'Eric Matthes', 'Programming', '9781718502703', 15, 12, 'Rack CS-05'),
(6, 2, 'Financial Accounting for Management', 'N. Ramachandran, Ram Kumar Kakani', 'Commerce', '9789352601950', 10, 7, 'Rack COM-01'),
(7, 2, 'Corporate Accounting (Theory & Practice)', 'T.S. Reddy, A. Murthy', 'Commerce', '9788190776417', 14, 11, 'Rack COM-02'),
(8, 2, 'The Intelligent Investor', 'Benjamin Graham', 'Finance', '9780060555665', 8, 6, 'Rack COM-03'),
(9, 2, 'Business Law and Regulatory Framework', 'N.D. Kapoor', 'Commerce', '9789351610489', 9, 8, 'Rack COM-04'),
(10, 3, 'Higher Engineering Mathematics', 'Dr. B.S. Grewal', 'Mathematics', '9788193328491', 20, 16, 'Rack MATH-01'),
(11, 3, 'Linear Algebra and Its Applications', 'Gilbert Strang', 'Mathematics', '9780030105678', 10, 7, 'Rack MATH-02'),
(12, 3, 'Discrete Mathematics with Applications', 'Susanna S. Epp', 'Mathematics', '9780495391326', 8, 5, 'Rack MATH-03'),
(13, 3, 'Probability and Statistics for Engineers', 'Richard A. Johnson', 'Mathematics', '9789332573888', 12, 9, 'Rack MATH-04'),
(14, 4, 'The Complete Works of William Shakespeare', 'William Shakespeare', 'Literature', '9781853268953', 6, 5, 'Rack ENG-01'),
(15, 4, 'High School English Grammar and Composition', 'Wren & Martin', 'English', '9789352530144', 25, 20, 'Rack ENG-02'),
(16, 4, 'A Glossary of Literary Terms', 'M.H. Abrams, Geoffrey Harpham', 'Literature', '9781285465067', 10, 8, 'Rack ENG-03'),
(17, 4, 'Word Power Made Easy', 'Norman Lewis', 'Vocabulary', '9780143424680', 18, 14, 'Rack ENG-04'),
(18, 5, 'Concepts of Physics (Vol 1 & 2)', 'Dr. H.C. Verma', 'Physics', '9788177091878', 22, 18, 'Rack PHY-01'),
(19, 5, 'Fundamentals of Physics', 'David Halliday, Robert Resnick, Jearl Walker', 'Physics', '9781118230718', 10, 7, 'Rack PHY-02'),
(20, 5, 'Introduction to Electrodynamics', 'David J. Griffiths', 'Physics', '9781108420419', 8, 6, 'Rack PHY-03'),
(21, 6, 'Marketing Management (16th Global Edition)', 'Philip Kotler, Kevin Lane Keller', 'Management', '9780135887158', 12, 9, 'Rack BBA-01'),
(22, 6, 'Human Resource Management: Text and Cases', 'K. Aswathappa', 'Management', '9789353168537', 10, 8, 'Rack BBA-02'),
(23, 6, 'Strategic Management and Business Policy', 'Thomas L. Wheelen, J. David Hunger', 'Management', '9780132153355', 8, 6, 'Rack BBA-03'),
(24, NULL, 'Wings of Fire: An Autobiography', 'A.P.J. Abdul Kalam, Arun Tiwari', 'Biography', '9788173711466', 15, 12, 'Rack GEN-01'),
(25, NULL, 'Atomic Habits: An Easy & Proven Way to Build Good Habits', 'James Clear', 'Self-Help', '9780735211292', 12, 10, 'Rack GEN-02');

-- ----------------------------------------------------------
-- 8. Insert Attendance Records (Sample past 5 days for CS & COM batches)
-- ----------------------------------------------------------
INSERT INTO `attendance` (`student_id`, `teacher_id`, `attendance_date`, `status`, `remarks`) VALUES
(1, 1, '2026-08-20', 'present', 'On time'),
(2, 1, '2026-08-20', 'present', 'On time'),
(3, 1, '2026-08-20', 'present', 'On time'),
(4, 1, '2026-08-20', 'absent', 'Medical leave'),
(5, 1, '2026-08-20', 'present', 'On time'),
(6, 1, '2026-08-20', 'present', 'On time'),
(7, 1, '2026-08-20', 'present', 'On time'),
(8, 1, '2026-08-20', 'late', '10 mins late'),
(1, 1, '2026-08-21', 'present', 'On time'),
(2, 1, '2026-08-21', 'present', 'On time'),
(3, 1, '2026-08-21', 'present', 'On time'),
(4, 1, '2026-08-21', 'present', 'On time'),
(5, 1, '2026-08-21', 'absent', 'Informed leave'),
(6, 1, '2026-08-21', 'present', 'On time'),
(7, 1, '2026-08-21', 'present', 'On time'),
(8, 1, '2026-08-21', 'present', 'On time'),
(1, 1, '2026-08-22', 'present', 'On time'),
(2, 1, '2026-08-22', 'present', 'On time'),
(3, 1, '2026-08-22', 'present', 'On time'),
(4, 1, '2026-08-22', 'present', 'On time'),
(5, 1, '2026-08-22', 'present', 'On time'),
(6, 1, '2026-08-22', 'present', 'On time'),
(7, 1, '2026-08-22', 'present', 'On time'),
(8, 1, '2026-08-22', 'present', 'On time'),
(1, 1, '2026-08-25', 'present', 'On time'),
(2, 1, '2026-08-25', 'absent', 'Uninformed'),
(3, 1, '2026-08-25', 'present', 'On time'),
(4, 1, '2026-08-25', 'present', 'On time'),
(5, 1, '2026-08-25', 'present', 'On time'),
(6, 1, '2026-08-25', 'present', 'On time'),
(7, 1, '2026-08-25', 'late', 'Bus delay'),
(8, 1, '2026-08-25', 'present', 'On time'),
(9, 3, '2026-08-20', 'present', 'On time'),
(10, 3, '2026-08-20', 'present', 'On time'),
(11, 3, '2026-08-20', 'present', 'On time'),
(12, 3, '2026-08-20', 'present', 'On time'),
(13, 3, '2026-08-20', 'present', 'On time'),
(14, 3, '2026-08-20', 'absent', 'Leave'),
(15, 3, '2026-08-20', 'present', 'On time'),
(16, 3, '2026-08-20', 'present', 'On time'),
(9, 3, '2026-08-21', 'present', 'On time'),
(10, 3, '2026-08-21', 'present', 'On time'),
(11, 3, '2026-08-21', 'absent', 'Medical'),
(12, 3, '2026-08-21', 'present', 'On time'),
(13, 3, '2026-08-21', 'present', 'On time'),
(14, 3, '2026-08-21', 'present', 'On time'),
(15, 3, '2026-08-21', 'present', 'On time'),
(16, 3, '2026-08-21', 'present', 'On time');

-- ----------------------------------------------------------
-- 9. Insert Events
-- ----------------------------------------------------------
INSERT INTO `events` (`id`, `title`, `description`, `event_date`, `event_time`, `location`, `image`) VALUES
(1, 'Tarang 2026 - Annual Inter-Collegiate Cultural Festival', 'Three days of vibrant music, classical and folk dance, theater, fine arts, and literary competitions with participants across 40+ colleges.', '2026-09-18', '09:00 AM - 08:00 PM', 'Main College Open Air Auditorium', 'event_cultural.jpg'),
(2, 'TechSpark 2026 - National Level Technical Symposium & Hackathon', 'Annual 24-hour coding marathon, project expos, robotics arena, and UI/UX design challenges organized by the Dept of Computer Science.', '2026-09-25', '09:30 AM - 05:30 PM', 'Tech Complex & Computer Center', 'event_hackathon.jpg'),
(3, 'National Seminar on Green Energy & Sustainable Technologies', 'Invited keynote speakers from IITs and ISRO discussing renewable energy, solar storage systems, and environmental physics research.', '2026-10-08', '10:00 AM - 04:00 PM', 'Sir C.V. Raman Seminar Hall', 'event_seminar.jpg');
