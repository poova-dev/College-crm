<?php
require '../config/db.php';

$email = $_GET['email'] ?? '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $otp_input = $_POST['otp'];
    $email = $_POST['email'];

    $stmt = $conn->prepare("SELECT * FROM pending_teachers WHERE email = ? AND otp = ?");
    $stmt->bind_param("si", $email, $otp_input);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows === 1) {
        $data = $result->fetch_assoc();
        
        // Insert into main teacher table
        $insert = $conn->prepare("INSERT INTO teachers (name, email, phone, department) VALUES (?, ?, ?, ?)");
        $insert->bind_param("ssss", $data['name'], $data['email'], $data['phone'], $data['department']);
        $insert->execute();

        // Clean up
        $conn->query("DELETE FROM pending_teachers WHERE email = '$email'");
        header("Location: success.php");
        exit;
    } else {
        $error = "Invalid OTP. Please try again.";
    }
}
?>

<!-- HTML OTP Form -->
<form method="POST" class="max-w-md mx-auto bg-white p-6 rounded">
    <input type="hidden" name="email" value="<?= htmlspecialchars($email) ?>">
    <label>Enter OTP:</label>
    <input type="text" name="otp" required class="w-full border rounded px-3 py-2">
    <button type="submit" class="w-full bg-green-600 text-white py-2 rounded mt-4">Verify</button>
    <?php if (!empty($error)) echo "<p class='text-red-600 mt-2'>$error</p>"; ?>
</form>
