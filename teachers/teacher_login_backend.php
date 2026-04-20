<?php
require '../config/db.php';
session_start();

$email = $_POST['email'];
$phone = $_POST['phone'];

$stmt = $conn->prepare("SELECT * FROM teachers WHERE email = ? AND phone = ?");
$stmt->bind_param("ss", $email, $phone);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 1) {
    $_SESSION['teacher'] = $email;
    header("Location: dashboard.php");
    exit;
} else {
    echo "<p style='color: red; text-align:center;'>Invalid login. Try again.</p>";
}
?>
