-- phpMyAdmin SQL Dump
-- version 5.2.2
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3306
-- Generation Time: Jan 19, 2026 at 10:37 AM
-- Server version: 11.8.3-MariaDB-log
-- PHP Version: 7.2.34

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `u726595168_kgasc`
--

-- --------------------------------------------------------

--
-- Table structure for table `admindata`
--

CREATE TABLE `admindata` (
  `admin_id` int(11) NOT NULL,
  `full_name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('superadmin','admin','moderator') NOT NULL DEFAULT 'admin',
  `last_login` datetime DEFAULT NULL,
  `is_active` tinyint(1) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admindata`
--

INSERT INTO `admindata` (`admin_id`, `full_name`, `email`, `password`, `role`, `last_login`, `is_active`, `created_at`) VALUES
(1, 'poovaragavan Anburose', 'ragavananbu2018@gmail.com', '$2y$10$5R0c8DGGj1VqniIH81STmukKioYipsDQ8ONnzQcPfBsZTKA/6rRXm', 'admin', NULL, 1, '2025-07-10 11:32:38'),
(3, 'poovaragavan', 'editingonly2004@gmail.com', '$2y$10$hkm6s2g/JvxkqiUxo0lgfuiHPBt4aPFUJHvDQF0P/8LRxHyQWO9iS', 'moderator', NULL, 1, '2025-07-11 10:40:50'),
(4, 'admin123', 'admin123@gmail.com', '$2y$10$hlll5CbtrYxEussfYVMiEumv/A54s5/f85P2tnboK8n2FeQTc6FMy', 'moderator', NULL, 1, '2025-07-11 10:46:20');

-- --------------------------------------------------------

--
-- Table structure for table `admins`
--

CREATE TABLE `admins` (
  `id` int(11) NOT NULL,
  `username` varchar(50) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admins`
--

INSERT INTO `admins` (`id`, `username`, `password`) VALUES
(1, 'admin', '0192023a7bbd73250516f069df18b500'),
(2, 'kgasc', '3a45a42d1f243cd62c58f4e923f9a565');

-- --------------------------------------------------------

--
-- Table structure for table `books`
--

CREATE TABLE `books` (
  `id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `author` varchar(255) DEFAULT NULL,
  `category` varchar(100) DEFAULT NULL,
  `isbn` varchar(50) DEFAULT NULL,
  `added_on` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `books`
--

INSERT INTO `books` (`id`, `title`, `author`, `category`, `isbn`, `added_on`) VALUES
(1, 'WINGS OF FIRE', 'APJ', 'LIFE STYLE', '', '2025-07-11 10:52:36'),
(2, 'The Alchemist', 'Paulo Coelho', 'Fiction', '9780061122415', '2025-07-11 10:58:30'),
(3, 'To Kill a Mockingbird', 'Harper Lee', 'Classic', '9780060935467', '2025-07-11 10:58:30'),
(4, 'The Power of Now', 'Eckhart Tolle', 'Self-Help', '9781577314806', '2025-07-11 10:58:30'),
(5, 'Atomic Habits', 'James Clear', 'Productivity', '9780735211292', '2025-07-11 10:58:30'),
(6, 'Deep Work', 'Cal Newport', 'Productivity', '9781455586691', '2025-07-11 10:58:30'),
(7, 'Sapiens', 'Yuval Noah Harari', 'History', '9780062316097', '2025-07-11 10:58:30'),
(8, 'Rich Dad Poor Dad', 'Robert T. Kiyosaki', 'Finance', '9781612680194', '2025-07-11 10:58:30'),
(9, 'The 5 AM Club', 'Robin Sharma', 'Self-Help', '9789387944893', '2025-07-11 10:58:30'),
(10, 'Ikigai', 'Héctor García', 'Philosophy', '9780143130727', '2025-07-11 10:58:30'),
(11, 'Zero to One', 'Peter Thiel', 'Startup', '9780804139298', '2025-07-11 10:58:30'),
(12, 'The Lean Startup', 'Eric Ries', 'Business', '9780307887894', '2025-07-11 10:58:30'),
(13, '1984', 'George Orwell', 'Dystopian', '9780451524935', '2025-07-11 10:58:30'),
(14, 'Brave New World', 'Aldous Huxley', 'Sci-Fi', '9780060850524', '2025-07-11 10:58:30'),
(15, 'Thinking, Fast and Slow', 'Daniel Kahneman', 'Psychology', '9780374533557', '2025-07-11 10:58:30'),
(16, 'The Psychology of Money', 'Morgan Housel', 'Finance', '9789390166268', '2025-07-11 10:58:30'),
(17, 'Digital Fortress', 'Dan Brown', 'Thriller', '9780312263126', '2025-07-11 10:58:30'),
(18, 'Inferno', 'Dan Brown', 'Thriller', '9780804172264', '2025-07-11 10:58:30'),
(19, 'Angels and Demons', 'Dan Brown', 'Thriller', '9781416524793', '2025-07-11 10:58:30'),
(20, 'The Da Vinci Code', 'Dan Brown', 'Mystery', '9780307474278', '2025-07-11 10:58:30'),
(21, 'Educated', 'Tara Westover', 'Memoir', '9780399590504', '2025-07-11 10:58:30'),
(22, 'Becoming', 'Michelle Obama', 'Memoir', '9781524763138', '2025-07-11 10:58:30'),
(23, 'Grit', 'Angela Duckworth', 'Motivation', '9781501111105', '2025-07-11 10:58:30'),
(24, 'The Subtle Art of Not Giving a F*ck', 'Mark Manson', 'Self-Help', '9780062457714', '2025-07-11 10:58:30'),
(25, 'Can’t Hurt Me', 'David Goggins', 'Motivation', '9781544512280', '2025-07-11 10:58:30'),
(26, 'Start With Why', 'Simon Sinek', 'Leadership', '9781591846444', '2025-07-11 10:58:30'),
(27, 'Leaders Eat Last', 'Simon Sinek', 'Leadership', '9781591848011', '2025-07-11 10:58:30'),
(28, 'Hooked', 'Nir Eyal', 'Technology', '9781591847786', '2025-07-11 10:58:30'),
(29, 'Steal Like an Artist', 'Austin Kleon', 'Creativity', '9780761169253', '2025-07-11 10:58:30'),
(30, 'Show Your Work', 'Austin Kleon', 'Creativity', '9780761178972', '2025-07-11 10:58:30'),
(31, 'Contagious', 'Jonah Berger', 'Marketing', '9781451686586', '2025-07-11 10:58:30'),
(32, 'Made to Stick', 'Chip Heath', 'Marketing', '9781400064281', '2025-07-11 10:58:30'),
(33, 'Cracking the Coding Interview', 'Gayle Laakmann McDowell', 'Programming', '9780984782857', '2025-07-11 10:58:30'),
(34, 'Clean Code', 'Robert C. Martin', 'Programming', '9780132350884', '2025-07-11 10:58:30'),
(35, 'The Pragmatic Programmer', 'Andy Hunt', 'Programming', '9780201616224', '2025-07-11 10:58:30'),
(36, 'Eloquent JavaScript', 'Marijn Haverbeke', 'Programming', '9781593279509', '2025-07-11 10:58:30'),
(37, 'JavaScript: The Good Parts', 'Douglas Crockford', 'Programming', '9780596517748', '2025-07-11 10:58:30'),
(38, 'Head First Java', 'Kathy Sierra', 'Programming', '9780596009205', '2025-07-11 10:58:30'),
(39, 'Think Python', 'Allen Downey', 'Programming', '9781491939369', '2025-07-11 10:58:30'),
(40, 'Automate the Boring Stuff with Python', 'Al Sweigart', 'Programming', '9781593275990', '2025-07-11 10:58:30'),
(41, 'Python Crash Course', 'Eric Matthes', 'Programming', '9781593279288', '2025-07-11 10:58:30'),
(42, 'You Don’t Know JS', 'Kyle Simpson', 'Programming', '9781491904244', '2025-07-11 10:58:30'),
(43, 'HTML & CSS', 'Jon Duckett', 'Web Design', '9781118008188', '2025-07-11 10:58:30'),
(44, 'Design Patterns', 'Erich Gamma', 'Software Engineering', '9780201633610', '2025-07-11 10:58:30');

-- --------------------------------------------------------

--
-- Table structure for table `class_routines`
--

CREATE TABLE `class_routines` (
  `id` int(11) NOT NULL,
  `department` varchar(100) DEFAULT NULL,
  `program` varchar(100) DEFAULT NULL,
  `day` varchar(20) DEFAULT NULL,
  `time` varchar(50) DEFAULT NULL,
  `subject` varchar(100) DEFAULT NULL,
  `teacher` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `class_routines`
--

INSERT INTO `class_routines` (`id`, `department`, `program`, `day`, `time`, `subject`, `teacher`) VALUES
(1, 'Computer Science', 'ok', 'Monday', '10 ', 'indru netru', 'poo');

-- --------------------------------------------------------

--
-- Table structure for table `departments`
--

CREATE TABLE `departments` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `description` text NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `departments`
--

INSERT INTO `departments` (`id`, `name`, `description`, `image`, `created_at`) VALUES
(1, 'Computer Science', 'The Department of Computer Science was established in 2013–2014... [FULL TEXT]', '1752170497_87f63acafc8dfe4c3652c296364bab90.jpg', '2025-07-10 09:49:57'),
(2, 'Mathematics', 'The Department of Mathematics...', '1752170275_mathematics.jpg', '2025-07-10 09:49:57'),
(3, 'Commerce', 'The Department of Commerce...', '1752169955_commerce.jpg', '2025-07-10 09:49:57'),
(4, 'Chemistry', 'The Department of Chemistry...', '1752170178_download.jpg', '2025-07-10 09:49:57'),
(5, 'Physics', 'The Department of Physics...', '1752170345_images.jpg', '2025-07-10 09:49:57'),
(6, 'Tamil', 'The Department of Tamil...', '1752170425_TamilDep-360x260.jpg', '2025-07-10 09:49:57'),
(7, 'English', 'The Department of English...', '1752170111_Department-of-English.webp', '2025-07-10 09:49:57'),
(8, 'Botany', '', '1755970932_botany.jpg', '2025-07-12 06:23:26');

-- --------------------------------------------------------

--
-- Table structure for table `events`
--

CREATE TABLE `events` (
  `id` int(11) NOT NULL,
  `image` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `exam_schedule`
--

CREATE TABLE `exam_schedule` (
  `id` int(11) NOT NULL,
  `subject` varchar(100) NOT NULL,
  `exam_date` date NOT NULL,
  `department` varchar(100) NOT NULL,
  `semester` varchar(50) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `hostels`
--

CREATE TABLE `hostels` (
  `id` int(11) NOT NULL,
  `block_name` varchar(100) NOT NULL,
  `gender` enum('Boys','Girls','Other') NOT NULL,
  `total_students` int(11) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `laboratories`
--

CREATE TABLE `laboratories` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `department` varchar(255) NOT NULL,
  `incharge` varchar(255) DEFAULT NULL,
  `equipments` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `laboratories`
--

INSERT INTO `laboratories` (`id`, `name`, `department`, `incharge`, `equipments`, `created_at`) VALUES
(1, 'Poovaragavan', 'Computer Science', '', '', '2025-07-11 11:02:03');

-- --------------------------------------------------------

--
-- Table structure for table `notices`
--

CREATE TABLE `notices` (
  `id` int(11) NOT NULL,
  `heading` varchar(255) NOT NULL,
  `content` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `notices`
--

INSERT INTO `notices` (`id`, `heading`, `content`, `created_at`) VALUES
(9, 'notice is good', 'its good create student and parents', '2025-07-10 11:45:17'),
(10, 'welcome', 'this year admission open', '2025-07-15 06:51:12');

-- --------------------------------------------------------

--
-- Table structure for table `parents`
--

CREATE TABLE `parents` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `phone` varchar(15) NOT NULL,
  `student_roll_number` varchar(50) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `pending_teachers`
--

CREATE TABLE `pending_teachers` (
  `id` int(11) NOT NULL,
  `name` varchar(100) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `phone` varchar(15) DEFAULT NULL,
  `department` varchar(50) DEFAULT NULL,
  `otp` int(11) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `programs`
--

CREATE TABLE `programs` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `department` varchar(255) NOT NULL,
  `duration` varchar(50) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `staff`
--

CREATE TABLE `staff` (
  `id` int(11) NOT NULL,
  `name` varchar(100) DEFAULT NULL,
  `gender` enum('Male','Female') DEFAULT NULL,
  `phone` varchar(15) DEFAULT NULL,
  `department` varchar(100) DEFAULT NULL,
  `category` enum('Government','Aided','Temporary') DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `email` varchar(100) DEFAULT NULL,
  `dob` date DEFAULT NULL,
  `address` varchar(100) DEFAULT NULL,
  `verification_code` int(11) DEFAULT NULL,
  `is_verified` tinyint(4) DEFAULT 0,
  `login_otp` int(11) DEFAULT NULL,
  `otp_generated_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `staff`
--

INSERT INTO `staff` (`id`, `name`, `gender`, `phone`, `department`, `category`, `created_at`, `email`, `dob`, `address`, `verification_code`, `is_verified`, `login_otp`, `otp_generated_at`) VALUES
(1, 'Poovaragavan Anburose', 'Male', '09042115140', NULL, 'Government', '2025-07-09 10:49:20', 'ragavananbu2018@gmail.com', '2025-07-10', '22/A Bharathi nagar,Pattukkottai.', NULL, 1, 7284, '2025-07-19 13:51:50'),
(2, 'Daniel raj', 'Male', '9042115140', 'Computer Science', 'Government', '2025-07-12 08:51:21', 'danielraj1999@gmail.com', '1999-09-11', '7th-srinivasa nagar,Pattukkottai.', 325217, 1, 1028, '2025-07-12 09:00:55'),
(3, 'Poovaragavan Anburose', 'Male', '9042115140', 'Computer Science', 'Government', '2025-07-12 08:59:59', 'ragavananbu2018@gmail.com', '2004-10-13', '22/A Bharathi nagar,Pattukkottai.', 334538, 1, 7284, '2025-07-19 13:51:50'),
(4, 'pravin', 'Male', '9042115140', 'Mathematics', 'Government', '2025-07-14 08:08:03', 'editingonly2004@gmail.com', '2222-10-13', '22/A Bharathi nagar,Pattukkottai.', 408295, 1, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `staff_logins`
--

CREATE TABLE `staff_logins` (
  `id` int(11) NOT NULL,
  `staff_email` varchar(100) DEFAULT NULL,
  `login_time` datetime DEFAULT current_timestamp(),
  `ip_address` varchar(50) DEFAULT NULL,
  `user_agent` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `students`
--

CREATE TABLE `students` (
  `id` int(11) NOT NULL,
  `first_name` varchar(50) DEFAULT NULL,
  `last_name` varchar(50) DEFAULT NULL,
  `roll_number` varchar(20) DEFAULT NULL,
  `dob` date DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `phone` varchar(15) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `department` varchar(50) DEFAULT NULL,
  `year` varchar(10) DEFAULT NULL,
  `gender` varchar(10) DEFAULT NULL,
  `admission_date` date DEFAULT NULL,
  `photo` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `students`
--

INSERT INTO `students` (`id`, `first_name`, `last_name`, `roll_number`, `dob`, `email`, `phone`, `address`, `department`, `year`, `gender`, `admission_date`, `photo`) VALUES
(1, 'poovaragavan', 'ANBUROSE', 'CB22S615404', '2004-10-13', 'ragavananbu2018@gmail.com', '9042115140', 'HHHH', 'Computer Science', NULL, 'Male', '2025-10-31', '1752580061_akatsuki-members-strength.avif'),
(9, 'Balaji ', 'K', 'Cb22s615377', '2005-09-20', 'rleo38523@gmail.com', '9025610859', 'Panikondanviduthi dr  NO3 /443\r\nKADUVETUUVIDUTHI THIRUVONAM\r\nTHANJAVUR 614614', 'Computer Science', NULL, 'Male', '2025-08-18', '1752580090_IMG-20250714-WA0008.jpg'),
(10, 'Anbarasan', 'A', 'Cb22s615374', '2004-11-10', 'sparrow6583@gmail.com', '7904866844', '144/1,South Street,\r\nKuppudaiyanppatti,\r\nManaviduthi(Post),\r\nPudukkottai-622203', 'Computer Science', NULL, 'Male', '2025-09-17', '1752586879_1000096843.jpg'),
(11, 'LAKSHMIKANTHAN', 'G', 'CB22S615394', '2004-10-28', 'lakshug999@gmail.com', '9360237456', 'Pudukkottai', 'Computer Science', NULL, 'Male', '2023-04-21', '1752639289_IMG_20250713_202358.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `teachers`
--

CREATE TABLE `teachers` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `phone` varchar(15) NOT NULL,
  `department` varchar(100) NOT NULL,
  `gender` enum('Male','Female') NOT NULL,
  `password` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admindata`
--
ALTER TABLE `admindata`
  ADD PRIMARY KEY (`admin_id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `admins`
--
ALTER TABLE `admins`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- Indexes for table `books`
--
ALTER TABLE `books`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `class_routines`
--
ALTER TABLE `class_routines`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `departments`
--
ALTER TABLE `departments`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `events`
--
ALTER TABLE `events`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `exam_schedule`
--
ALTER TABLE `exam_schedule`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `hostels`
--
ALTER TABLE `hostels`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `laboratories`
--
ALTER TABLE `laboratories`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `notices`
--
ALTER TABLE `notices`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `parents`
--
ALTER TABLE `parents`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `phone` (`phone`);

--
-- Indexes for table `pending_teachers`
--
ALTER TABLE `pending_teachers`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `programs`
--
ALTER TABLE `programs`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `staff`
--
ALTER TABLE `staff`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `staff_logins`
--
ALTER TABLE `staff_logins`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `students`
--
ALTER TABLE `students`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `roll_number` (`roll_number`);

--
-- Indexes for table `teachers`
--
ALTER TABLE `teachers`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admindata`
--
ALTER TABLE `admindata`
  MODIFY `admin_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `admins`
--
ALTER TABLE `admins`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `books`
--
ALTER TABLE `books`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=45;

--
-- AUTO_INCREMENT for table `class_routines`
--
ALTER TABLE `class_routines`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `departments`
--
ALTER TABLE `departments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `events`
--
ALTER TABLE `events`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `exam_schedule`
--
ALTER TABLE `exam_schedule`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `hostels`
--
ALTER TABLE `hostels`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `laboratories`
--
ALTER TABLE `laboratories`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `notices`
--
ALTER TABLE `notices`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `parents`
--
ALTER TABLE `parents`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `pending_teachers`
--
ALTER TABLE `pending_teachers`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `programs`
--
ALTER TABLE `programs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `staff`
--
ALTER TABLE `staff`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `staff_logins`
--
ALTER TABLE `staff_logins`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `students`
--
ALTER TABLE `students`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `teachers`
--
ALTER TABLE `teachers`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
