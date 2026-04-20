<?php
require '../config/db.php'; // Adjust path if needed
include('includes/head.php');

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    die("Invalid student ID.");
}

$id = (int)$_GET['id'];

// Fetch student data
$stmt = $conn->prepare("SELECT * FROM students WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$student = $result->fetch_assoc();

if (!$student) {
    die("Student not found.");
}

// Update logic
$success = $error = "";
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name  = trim($_POST['student_name']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    $dob   = trim($_POST['dob']);
    $dept  = trim($_POST['department']);
    $roll  = trim($_POST['student_roll']);

    if ($name && $email && $phone && $dob && $dept && $roll) {
        $update = $conn->prepare("UPDATE students SET student_name=?, email=?, phone=?, dob=?, department=?, student_roll=? WHERE id=?");
        $update->bind_param("ssssssi", $name, $email, $phone, $dob, $dept, $roll, $id);
        if ($update->execute()) {
            header("Location: student_management.php?status=updated");
            exit;
        } else {
            $error = "Update failed: " . $update->error;
        }
    } else {
        $error = "All fields are required.";
    }
}
?>

<body class="bg-gray-100">
<?php include('admin_topbar.php'); ?>
<div class="vertical-menu"><?php include('admin_sidebar.php'); ?></div>

<div class="main-content p-5">
    <div class="container-fluid">
        <h2 class="text-2xl font-bold mb-4">Edit Student</h2>

        <?php if ($error): ?>
            <div class="bg-red-100 text-red-800 p-3 rounded mb-4"><?= $error ?></div>
        <?php endif; ?>

        <form method="POST" action="register.php?id=<?= $id ?>" class="bg-white p-6 rounded shadow-md max-w-lg">
            <div class="mb-4">
                <label class="block">Student Name</label>
                <input type="text" name="student_name" value="<?= htmlspecialchars($student['student_name']) ?>" class="w-full border px-3 py-2 rounded" required>
            </div>

            <div class="mb-4">
                <label class="block">Email</label>
                <input type="email" name="email" value="<?= htmlspecialchars($student['email']) ?>" class="w-full border px-3 py-2 rounded" required>
            </div>

            <div class="mb-4">
                <label class="block">Phone Number</label>
                <input type="text" name="phone" value="<?= htmlspecialchars($student['phone']) ?>" class="w-full border px-3 py-2 rounded" required>
            </div>

            <div class="mb-4">
                <label class="block">Date of Birth</label>
                <input type="date" name="dob" value="<?= htmlspecialchars($student['dob']) ?>" class="w-full border px-3 py-2 rounded" required>
            </div>

            <div class="mb-4">
                <label class="block">Department</label>
                <input type="text" name="department" value="<?= htmlspecialchars($student['department']) ?>" class="w-full border px-3 py-2 rounded" required>
            </div>

            <div class="mb-4">
                <label class="block">Roll Number</label>
                <input type="text" name="student_roll" value="<?= htmlspecialchars($student['student_roll']) ?>" class="w-full border px-3 py-2 rounded" required>
            </div>

            <button type="submit" class="bg-green-600 text-white px-4 py-2 rounded btn btn-primary">Update Student</button>
            <a href="student_management.php" class="ml-3 text-gray-600 hover:underline">Cancel</a>
        </form>
    </div>
</div>
</body>
