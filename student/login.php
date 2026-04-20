<?php
session_start();

$rollNumber = $_POST['rollNumber'];
$dob = $_POST['dob'];

$conn = new mysqli("localhost", "root", "", "KGASC");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$stmt = $conn->prepare("SELECT * FROM students WHERE roll_number = ? AND dob = ?");
$stmt->bind_param("ss", $rollNumber, $dob);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 1) {
    $student = $result->fetch_assoc();
    $_SESSION['rollNumber'] = $student['roll_number'];
    $_SESSION['studentName'] = $student['first_name'] . " " . $student['last_name'];
    header("Location: dashboard.php");
} else {
    echo "<script>alert('Invalid Roll Number or DOB'); window.location.href='studentlogin.php';</script>";
}

$stmt->close();
$conn->close();
?>
