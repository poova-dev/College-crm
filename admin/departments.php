<?php
require '../config/db.php';
$departments = $conn->query("SELECT * FROM departments");
?>

<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Departments</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">

<div class="container mx-auto px-4 py-8">
    <h2 class="text-2xl font-bold text-center mb-8 text-blue-700">Departments</h2>

    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-6">
        <?php while($row = $departments->fetch_assoc()): ?>
        <div class="bg-white shadow-md rounded p-6 hover:shadow-xl transition">
            <h3 class="text-lg font-semibold text-gray-800"><?= htmlspecialchars($row['name']) ?></h3>
            <p class="text-gray-600 mt-2 line-clamp-2"><?= htmlspecialchars(substr($row['description'], 0, 100)) ?>...</p>
            <a href="department_detail.php?id=<?= $row['id'] ?>" class="mt-4 inline-block text-blue-600 hover:underline">View Details</a>
        </div>
        <?php endwhile; ?>
    </div>
</div>

</body>
</html>
