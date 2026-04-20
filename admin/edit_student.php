<?php
require '../config/db.php';
include('includes/head.php');

$id = $_GET['id'] ?? 0;
$success = $error = "";

// Fetch student data
$stmt = $conn->prepare("SELECT * FROM students WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$student = $result->fetch_assoc();

if (!$student) {
    die("Invalid student ID.");
}

// Update form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name  = trim($_POST['firts_name']);
    $email = trim($_POST['email']);
    $dept  = trim($_POST['department']);
    $roll  = trim($_POST['roll_number']);

    if ($name && $email && $dept && $roll) {
        $update = $conn->prepare("UPDATE students SET firts_name=?, email=?, department=?, roll_number=? WHERE id=?");
        $update->bind_param("ssssi", $name, $email, $dept, $roll, $id);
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
<div class="vertical-menu"><?php include('includes/sidebar.php'); ?></div>

<div class="main-content p-5">
    <div class="container-fluid">
        <h2 class="text-2xl font-bold mb-4">Edit Student</h2>

        <?php if ($error): ?>
            <div class="bg-red-100 text-red-800 p-3 rounded"><?= $error ?></div>
        <?php endif; ?>

        <form method="POST" action=""class="bg-white p-6 rounded shadow-md max-w-lg">
            <div class="mb-4">
                <label class="block">Student Name</label>
                <input type="text" name="first_name" value="<?= htmlspecialchars($student['first_name']) ?>" class="w-full border px-3 py-2 rounded" required>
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
                <input type="text" name="roll_number" value="<?= htmlspecialchars($student['roll_number']) ?>" class="w-full border px-3 py-2 rounded" required>
            </div>
            <button type="submit" class="bg-green-600 text-white px-4 py-2 rounded">Update Student</button>
            <a href="student_management.php" class="ml-3 text-gray-600 hover:underline">Cancel</a>
        </form>
    </div>
</div>
</body>
