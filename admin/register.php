<?php
$host = "localhost";
$user = "root";
$pass = "";
$db = "KGASC";

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}

$firstName = $_POST['firstName'];
$lastName = $_POST['lastName'];
$rollNumber = $_POST['rollNumber'];
$dob = $_POST['dob'];
$email = $_POST['email'];
$phone = $_POST['phone'];
$address = $_POST['address'];
$department = $_POST['department'];
$year = $_POST['year'];
$gender = $_POST['gender'];

$check = $conn->prepare("SELECT * FROM students WHERE roll_number = ?");
$check->bind_param("s", $rollNumber);
$check->execute();
$result = $check->get_result();

if ($result->num_rows > 0) {
  echo "<script>alert('Roll number already exists!'); window.history.back();</script>";
} else {
  $stmt = $conn->prepare("INSERT INTO students (first_name, last_name, roll_number, dob, email, phone, address, department, year, gender) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
  $stmt->bind_param("ssssssssss", $firstName, $lastName, $rollNumber, $dob, $email, $phone, $address, $department, $year, $gender);

  if ($stmt->execute()) {
    echo "<script>alert('Registration successful!'); window.location.href='student_management.php';</script>";
  } else {
    echo "<script>alert('Error occurred!'); window.history.back();</script>";
  }
  $stmt->close();
}

$conn->close();
?>
