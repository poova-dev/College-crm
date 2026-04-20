<?php
require 'config/db.php';
session_start();

// Add Book
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_book'])) {
    $title = trim($_POST['title']);
    $author = trim($_POST['author']);
    $category = trim($_POST['category']);
    $isbn = trim($_POST['isbn']);

    if ($title) {
        $stmt = $conn->prepare("INSERT INTO books (title, author, category, isbn) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssss", $title, $author, $category, $isbn);
        $stmt->execute();
        $_SESSION['msg'] = "Book added successfully!";
    }
}

// Delete Book
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $conn->query("DELETE FROM books WHERE id = $id");
    $_SESSION['msg'] = "Book deleted successfully!";
}

// Search
$search = $_GET['search'] ?? '';
$searchSql = $search ? "WHERE title LIKE '%$search%' OR author LIKE '%$search%' OR category LIKE '%$search%'" : '';

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Library Management</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 p-6">
<div class="max-w-5xl mx-auto bg-white p-6 rounded shadow">

    <h2 class="text-2xl font-bold mb-4">📚 Library Book Management</h2>

    <?php if (isset($_SESSION['msg'])): ?>
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-2 rounded mb-4">
            <?= $_SESSION['msg']; unset($_SESSION['msg']); ?>
        </div>
    <?php endif; ?>

    <!-- Add Book Form -->
    <form method="POST" class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">
        <input type="text" name="title" placeholder="Book Title" required class="border px-3 py-2 rounded">
        <input type="text" name="author" placeholder="Author" class="border px-3 py-2 rounded">
        <input type="text" name="category" placeholder="Category" class="border px-3 py-2 rounded">
        <input type="text" name="isbn" placeholder="ISBN" class="border px-3 py-2 rounded">
        <button type="submit" name="add_book" class="bg-blue-600 text-white py-2 px-4 rounded col-span-full">Add Book</button>
    </form>

    <!-- Search -->
    <form method="GET" class="mb-4">
        <input type="text" name="search" value="<?= htmlspecialchars($search) ?>" placeholder="Search by title, author, category..." class="border px-3 py-2 w-full md:w-1/2 rounded">
    </form>

    <!-- Count -->
    <p class="mb-3 font-medium text-gray-700">
        Total Books:
        <?php
        $count = $conn->query("SELECT COUNT(*) as total FROM books")->fetch_assoc();
        echo $count['total'];
        ?>
    </p>

    <!-- Book List -->
    <div class="overflow-x-auto">
        <table class="min-w-full border text-sm bg-white">
            <thead class="bg-gray-200">
                <tr>
                    <th class="py-2 px-4 border">#</th>
                    <th class="py-2 px-4 border">Title</th>
                    <th class="py-2 px-4 border">Author</th>
                    <th class="py-2 px-4 border">Category</th>
                    <th class="py-2 px-4 border">ISBN</th>
                    <th class="py-2 px-4 border">Added On</th>
                    <th class="py-2 px-4 border">Action</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $books = $conn->query("SELECT * FROM books $searchSql ORDER BY added_on DESC");
                $i = 1;
                while ($row = $books->fetch_assoc()):
                ?>
                <tr class="hover:bg-gray-50">
                    <td class="py-2 px-4 border"><?= $i++ ?></td>
                    <td class="py-2 px-4 border"><?= htmlspecialchars($row['title']) ?></td>
                    <td class="py-2 px-4 border"><?= htmlspecialchars($row['author']) ?></td>
                    <td class="py-2 px-4 border"><?= htmlspecialchars($row['category']) ?></td>
                    <td class="py-2 px-4 border"><?= htmlspecialchars($row['isbn']) ?></td>
                    <td class="py-2 px-4 border"><?= date('d-m-Y', strtotime($row['added_on'])) ?></td>
                    <td class="py-2 px-4 border">
                        <a href="?delete=<?= $row['id'] ?>" onclick="return confirm('Delete this book?')" class="text-red-600 hover:underline">Delete</a>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>
</body>
</html>
