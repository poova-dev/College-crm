<?php
require 'config/db.php';
session_start();
$error = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $phone = trim($_POST['phone']);
    $roll = trim($_POST['student_roll_number']);

    $stmt = $conn->prepare("SELECT * FROM parents WHERE phone = ? AND student_roll_number = ?");
    $stmt->bind_param("ss", $phone, $roll);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $_SESSION['parent'] = $result->fetch_assoc();
        header("Location: parent_dashboard.php");
        exit;
    } else {
        $error = "Invalid phone number or roll number.";
    }
}
?>

<!doctype html>
<html lang="en">
<head>
    <title>Parent Login</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">
    <div class="max-w-md mx-auto mt-10 bg-white p-6 rounded shadow">
        <h2 class="text-xl font-bold text-center mb-4">Parent Login</h2>
        <?php if ($error): ?>
            <div class="bg-red-100 text-red-700 p-2 rounded mb-3"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>
        <form method="POST">
            <div class="mb-4">
                <label class="block mb-1">Phone Number</label>
                <input type="text" name="phone" required class="w-full px-3 py-2 border rounded" />
            </div>
            <div class="mb-4">
                <label class="block mb-1">Student Roll Number</label>
                <input type="text" name="student_roll_number" required class="w-full px-3 py-2 border rounded" />
            </div>
            <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded w-full">Login</button>
        </form>
    </div>
</body>
</html>
