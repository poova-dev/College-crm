<?php
require '../config/db.php';
session_start();

// Handle deletion
if (isset($_GET['delete'])) {
    $deleteId = intval($_GET['delete']);
    $conn->query("DELETE FROM notices WHERE id = $deleteId");
    $_SESSION['message'] = "Notice deleted successfully!";
    header("Location: notices.php");
    exit;
}

// Handle insert
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $heading = trim($_POST['heading']);
    $content = trim($_POST['content']);

    if (!empty($heading) && !empty($content)) {
        $stmt = $conn->prepare("INSERT INTO notices (heading, content) VALUES (?, ?)");
        $stmt->bind_param("ss", $heading, $content);
        $stmt->execute();
        $_SESSION['message'] = "Notice added successfully!";
        header("Location: notices.php");
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Notice Management</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">
<div class="max-w-4xl mx-auto p-6">
    <h1 class="text-2xl font-bold mb-4">📢 Add New Notice</h1>

    <?php if (isset($_SESSION['message'])): ?>
        <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-4">
            <?= $_SESSION['message']; unset($_SESSION['message']); ?>
        </div>
    <?php endif; ?>

    <!-- Notice Form -->
    <form method="POST" class="bg-white shadow rounded p-6 mb-8">
        <div class="mb-4">
            <label class="block font-medium">Heading</label>
            <input type="text" name="heading" class="w-full border rounded px-3 py-2" required>
        </div>
        <div class="mb-4">
            <label class="block font-medium">Content</label>
            <textarea name="content" class="w-full border rounded px-3 py-2" rows="4" required></textarea>
        </div>
        <div class="flex items-center gap-3">
            <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded">Submit</button>
            <a href="admin_dashboard.php" class="bg-gray-600 text-white px-4 py-2 rounded">← Back to Home</a>
        </div>
    </form>

    <!-- Notice List -->
    <h2 class="text-xl font-bold mb-2">📄 All Notices</h2>
    <div class="bg-white p-4 rounded shadow space-y-4">
        <?php
        $notices = $conn->query("SELECT * FROM notices ORDER BY created_at DESC");
        if ($notices->num_rows > 0):
            while ($row = $notices->fetch_assoc()):
        ?>
            <div class="border-b pb-2 flex justify-between items-start">
                <div>
                    <h3 class="text-lg font-semibold text-gray-800"><?= htmlspecialchars($row['heading']) ?></h3>
                    <p class="text-gray-600"><?= nl2br(htmlspecialchars($row['content'])) ?></p>
                    <span class="text-xs text-gray-400">Posted on <?= date("d M Y, h:i A", strtotime($row['created_at'])) ?></span>
                </div>
                <div>
                    <a href="?delete=<?= $row['id'] ?>" 
                       onclick="return confirm('Are you sure you want to delete this notice?');"
                       class="text-red-600 hover:underline text-sm">Delete</a>
                </div>
            </div>
        <?php endwhile; else: ?>
            <p class="text-gray-500">No notices found.</p>
        <?php endif; ?>
    </div>
</div>
</body>
</html>
