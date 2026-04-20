<?php
session_start();
if (!isset($_SESSION['parent'])) {
    header("Location: parentlogin.php");
    exit;
}
$parent = $_SESSION['parent'];
?>

<!doctype html>
<html lang="en">
<head>
    <title>Parent Dashboard</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">
    <div class="max-w-2xl mx-auto mt-10 bg-white p-6 rounded shadow">
        <h2 class="text-2xl font-bold mb-4">Welcome, <?= htmlspecialchars($parent['name']) ?></h2>
        <p><strong>Phone:</strong> <?= htmlspecialchars($parent['phone']) ?></p>
        <p><strong>Student Roll No:</strong> <?= htmlspecialchars($parent['student_roll_number']) ?></p>
    </div>
</body>
</html>
