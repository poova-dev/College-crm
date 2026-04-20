<?php
require '../config/db.php';
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['image'])) {
    $file = $_FILES['image'];
    $fileName = time() . "_" . basename($file['name']);
    $targetDir = '../uploads/events/';
    $targetFile = $targetDir . $fileName;

    // Check file type
    $fileType = strtolower(pathinfo($targetFile, PATHINFO_EXTENSION));
    $allowedTypes = ['jpg', 'jpeg', 'png', 'gif'];

    if (in_array($fileType, $allowedTypes)) {
        if (!file_exists($targetDir)) {
            mkdir($targetDir, 0777, true);
        }

        if (move_uploaded_file($file['tmp_name'], $targetFile)) {
            $stmt = $conn->prepare("INSERT INTO events (image) VALUES (?)");
            $stmt->bind_param("s", $fileName);
            $stmt->execute();
            $_SESSION['message'] = "Image uploaded successfully!";
        } else {
            $_SESSION['message'] = "Failed to upload image.";
        }
    } else {
        $_SESSION['message'] = "Only JPG, PNG, JPEG, and GIF files are allowed.";
    }

    header("Location: events.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Event Image Upload</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">
<div class="max-w-xl mx-auto p-6 mt-8 bg-white shadow rounded">
    <h1 class="text-xl font-bold mb-4">📸 Upload Event Image</h1>

    <?php if (isset($_SESSION['message'])): ?>
        <div class="bg-blue-100 border-l-4 border-blue-500 text-blue-700 p-4 mb-4">
            <?= $_SESSION['message']; unset($_SESSION['message']); ?>
        </div>
    <?php endif; ?>

    <form method="POST" enctype="multipart/form-data">
        <div class="mb-4">
            <label class="block mb-1 font-medium">Select Image</label>
            <input type="file" name="image" accept="image/*" class="w-full border rounded px-3 py-2" required>
        </div>
        <div class="flex justify-between items-center">
            <button type="submit" class="bg-green-600 text-white px-4 py-2 rounded">Upload</button>
            <a href="admin_dashboard.php" class="bg-gray-600 text-white px-4 py-2 rounded">← Back to Home</a>
        </div>
    </form>

    <h2 class="text-lg font-semibold mt-6 mb-2">Uploaded Events</h2>
    <div class="grid grid-cols-2 gap-4">
        <?php
        $events = $conn->query("SELECT * FROM events ORDER BY created_at DESC");
        while ($row = $events->fetch_assoc()):
        ?>
            <div class="bg-gray-100 p-2 rounded">
                <img src="../uploads/events/<?= htmlspecialchars($row['image']) ?>" class="w-full h-40 object-cover rounded">
                <p class="text-xs text-gray-500 text-center mt-1">Posted on <?= date("d M Y", strtotime($row['created_at'])) ?></p>
            </div>
        <?php endwhile; ?>
    </div>
</div>
</body>
</html>
