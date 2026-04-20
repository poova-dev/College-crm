<?php
session_start();
if (!isset($_SESSION['staff'])) {
    header("Location: staff_login.php");
    exit;
}
$staff = $_SESSION['staff'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Staff Dashboard</title>
</head>
<body>
    <h2>Welcome, <?= htmlspecialchars($staff['name']) ?></h2>
    <p>Department: <?= htmlspecialchars($staff['department']) ?></p>
    <p>Category: <?= htmlspecialchars($staff['category']) ?></p>
    <a href="staff_logout.php">Logout</a>
</body>
</html>
