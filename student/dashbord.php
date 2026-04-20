<?php
session_start();
if (!isset($_SESSION['rollNumber'])) {
    header("Location: studentlogin.php");
    exit();
}

// Dummy data (you can fetch from DB if needed)
$student = [
    'name' => 'Poovaragavan',
    'roll' => 'KGASC2023CS001',
    'dob' => '2003-08-14',
    'email' => 'poova@example.com',
    'phone' => '9042115140',
    'address' => '123, South Street, Karur, Tamil Nadu',
    'department' => 'Computer Science',
    'year' => 'Third Year',
    'gender' => 'Male'
];
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>KGASC - Student Dashboard</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 font-sans">
  <div class="max-w-3xl mx-auto mt-10 bg-white p-6 rounded shadow">
    <h2 class="text-2xl font-bold text-blue-800 mb-4 text-center">Welcome, <?php echo $student['name']; ?> 👋</h2>
    
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-gray-800">
      <div><strong>Roll Number:</strong> <?php echo $student['roll']; ?></div>
      <div><strong>DOB:</strong> <?php echo $student['dob']; ?></div>
      <div><strong>Email:</strong> <?php echo $student['email']; ?></div>
      <div><strong>Phone:</strong> <?php echo $student['phone']; ?></div>
      <div><strong>Department:</strong> <?php echo $student['department']; ?></div>
      <div><strong>Year of Study:</strong> <?php echo $student['year']; ?></div>
      <div><strong>Gender:</strong> <?php echo $student['gender']; ?></div>
      <div class="md:col-span-2"><strong>Address:</strong> <?php echo $student['address']; ?></div>
    </div>

    <div class="text-center mt-6">
      <a href="logout.php" class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded">
        Logout
      </a>
    </div>
  </div>
</body>
</html>
