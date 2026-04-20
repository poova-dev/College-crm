<?php
require '../config/db.php'; // Adjust path as needed

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    die("Invalid student ID.");
}

$studentId = (int)$_GET['id'];

// Optional: Check if student exists before deleting
$check = $conn->prepare("SELECT * FROM students WHERE id = ?");
$check->bind_param("i", $studentId);
$check->execute();
$result = $check->get_result();

if ($result->num_rows === 0) {
    die("Student not found.");
}

// Delete student
$delete = $conn->prepare("DELETE FROM students WHERE id = ?");
$delete->bind_param("i", $studentId);

if ($delete->execute()) {
    header("Location: student_management.php?status=deleted");
    exit;
} else {
    echo "Error deleting student: " . $delete->error;
}
?>
