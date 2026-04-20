<?php
$host = "localhost";
$user = "root";
$password = "";
$dbname = "kgasc";

// Create connection
$conn = new mysqli($host, $user, $password, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Get POST data
$name = $_POST['name'];
$email = $_POST['email'];
$phone = $_POST['phone'];
$department = $_POST['department'];

// Prepare statement to prevent SQL injection
$stmt = $conn->prepare("INSERT INTO teachers (name, email, phone, department) VALUES (?, ?, ?, ?)");
$stmt->bind_param("ssss", $name, $email, $phone, $department);

if ($stmt->execute()) {
    echo "<h2>Registration Successful</h2><p><a href='teacher_register.php'>Register another</a></p>";
} else {
    echo "Error: " . $stmt->error;
}

$stmt->close();
$conn->close();
?>
