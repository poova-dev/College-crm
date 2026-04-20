<?php
require 'config/db.php';

$message = "";
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name']);
    $phone = trim($_POST['phone']);
    $student_roll_number = trim($_POST['student_roll_number']);

    $stmt = $conn->prepare("INSERT INTO parents (name, phone, student_roll_number) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $name, $phone, $student_roll_number);

    if ($stmt->execute()) {
        $message = "Registration successful. You can now login.";
    } else {
        $message = "Registration failed. Phone number might already be used.";
    }
}
?>

<!doctype html>
<html lang="en">
<head>
    <title>Parent Registration</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">
    <div class="max-w-md mx-auto mt-10 bg-white p-6 rounded shadow">
        <h2 class="text-xl font-bold text-center mb-4">Parent Registration</h2>
        <?php if ($message): ?>
            <div class="bg-green-100 text-green-700 p-2 rounded mb-3"><?= htmlspecialchars($message) ?></div>
        <?php endif; ?>
        <form method="POST">
            <div class="mb-4">
                <label class="block mb-1">Parent Name</label>
                <input type="text" name="name" required class="w-full px-3 py-2 border rounded" />
            </div>
            <div class="mb-4">
                <label class="block mb-1">Phone Number</label>
                <input type="text" name="phone" required class="w-full px-3 py-2 border rounded" />
            </div>
            <div class="mb-4">
                <label class="block mb-1">Student Roll Number</label>
                <input type="text" name="student_roll_number" required class="w-full px-3 py-2 border rounded" />
            </div>
            <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded w-full">Register</button>
        </form>
    </div>
</body>
</html>
