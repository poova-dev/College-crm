<?php
require '../config/db.php';
require '../includes/send_mail.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name       = $_POST['name'];
    $email      = $_POST['email'];
    $phone      = $_POST['phone'];
    $department = $_POST['department'];
    $otp        = rand(100000, 999999);

    $stmt = $conn->prepare("INSERT INTO pending_teachers (name, email, phone, department, otp) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("ssssi", $name, $email, $phone, $department, $otp);
    if ($stmt->execute()) {
        sendOTP($email, $otp);
        header("Location: verify_otp.php?email=" . urlencode($email));
        exit;
    } else {
        echo "Error: " . $stmt->error;
    }
}
?>

<!-- HTML Form (Tailwind CSS) -->
<form method="POST" class="max-w-xl mx-auto bg-white p-6 rounded">
    <!-- Name, Email, Phone, Department inputs -->
    <button type="submit" class="w-full bg-blue-600 text-white py-2 rounded mt-4">Register</button>
</form>
