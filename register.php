<?php
/**
 * College CRM - Student Registration Backend Handler
 */
require_once __DIR__ . '/config/constants.php';
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/includes/auth.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: registration.php');
    exit;
}

if (!validate_csrf()) {
    set_flash('error', 'Security token expired. Please try submitting again.');
    header('Location: registration.php');
    exit;
}

$pdo = get_db();

// Sanitize and extract form fields
$first_name      = trim($_POST['first_name'] ?? '');
$last_name       = trim($_POST['last_name'] ?? '');
$register_number = strtoupper(trim($_POST['register_number'] ?? ''));
$roll_number     = $register_number; // Use register number as unique roll identifier
$dob             = trim($_POST['dob'] ?? '');
$gender          = trim($_POST['gender'] ?? 'Male');
$email           = strtolower(trim($_POST['email'] ?? ''));
$phone           = trim($_POST['phone'] ?? '');
$address         = trim($_POST['address'] ?? '');
$department_id   = (int)($_POST['department_id'] ?? 0);
$year_of_study   = trim($_POST['year_of_study'] ?? '1st Year');
$password_plain  = trim($_POST['password'] ?? '');

$semester = match($year_of_study) {
    '2nd Year' => 'Semester 3',
    '3rd Year' => 'Semester 5',
    '4th Year' => 'Semester 7',
    default    => 'Semester 1'
};

// Validation checks
if (empty($first_name) || empty($last_name) || empty($register_number) || empty($email) || empty($phone) || empty($department_id) || empty($password_plain)) {
    set_flash('error', 'All required fields marked with * must be filled.');
    header('Location: registration.php');
    exit;
}

// Check for existing register number or email
$check_stmt = $pdo->prepare("SELECT id FROM students WHERE register_number = ? OR roll_number = ? OR email = ? LIMIT 1");
$check_stmt->execute([$register_number, $roll_number, $email]);

if ($check_stmt->fetch()) {
    set_flash('error', 'A student with this Register Number or Email already exists in the system.');
    header('Location: registration.php');
    exit;
}

// Hash password with bcrypt
$password_hash = password_hash($password_plain, PASSWORD_BCRYPT);
$admission_date = date('Y-m-d');

try {
    $ins = $pdo->prepare("INSERT INTO students 
        (department_id, register_number, roll_number, first_name, last_name, email, phone, dob, gender, year_of_study, semester, address, admission_date, password)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
    
    $ins->execute([
        $department_id,
        $register_number,
        $roll_number,
        $first_name,
        $last_name,
        $email,
        $phone,
        $dob,
        $gender,
        $year_of_study,
        $semester,
        $address,
        $admission_date,
        $password_hash
    ]);

    set_flash('success', "Registration successful! You can now log in using your Register No ({$register_number}) and chosen password.");
    header('Location: login.php?role=student');
    exit;
} catch (PDOException $e) {
    error_log("Student registration error: " . $e->getMessage());
    set_flash('error', 'An error occurred while saving your registration. Please try again.');
    header('Location: registration.php');
    exit;
}
