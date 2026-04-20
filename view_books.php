<?php
require 'config/db.php';

// Search feature
$search = $_GET['search'] ?? '';
$searchSql = $search ? "WHERE title LIKE '%$search%' OR author LIKE '%$search%' OR category LIKE '%$search%'" : '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>View Library Books</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen p-6">
    <div class="max-w-6xl mx-auto bg-white shadow-md rounded p-6">
        <h1 class="text-2xl font-bold mb-6 text-center text-blue-800">📘 Library Book List</h1>

        <!-- Search Bar -->
        <form method="GET" class="mb-6 flex flex-col md:flex-row gap-4 items-center">
            <input type="text" name="search" value="<?= htmlspecialchars($search) ?>" placeholder="Search books..."
                   class="border px-4 py-2 rounded w-full md:w-1/2 shadow-sm">
            <button type="submit"
                    class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded shadow-sm transition">
                Search
            </button>
        </form>

        <!-- Book Table -->
        <div class="overflow-x-auto">
            <table class="min-w-full text-sm text-left border">
                <thead class="bg-gray-200">
                    <tr>
                        <th class="px-4 py-2 border">#</th>
                        <th class="px-4 py-2 border">Title</th>
                        <th class="px-4 py-2 border">Author</th>
                        <th class="px-4 py-2 border">Category</th>
                        <th class="px-4 py-2 border">ISBN</th>
                        <th class="px-4 py-2 border">Added On</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $books = $conn->query("SELECT * FROM books $searchSql ORDER BY added_on DESC");
                    if ($books->num_rows > 0):
                        $i = 1;
                        while ($row = $books->fetch_assoc()):
                    ?>
                        <tr class="hover:bg-gray-50">
                            <td class="px-4 py-2 border"><?= $i++ ?></td>
                            <td class="px-4 py-2 border"><?= htmlspecialchars($row['title']) ?></td>
                            <td class="px-4 py-2 border"><?= htmlspecialchars($row['author']) ?></td>
                            <td class="px-4 py-2 border"><?= htmlspecialchars($row['category']) ?></td>
                            <td class="px-4 py-2 border"><?= htmlspecialchars($row['isbn']) ?></td>
                            <td class="px-4 py-2 border"><?= date('d M Y', strtotime($row['added_on'])) ?></td>
                        </tr>
                    <?php endwhile; else: ?>
                        <tr>
                            <td colspan="6" class="text-center px-4 py-4 text-gray-500">No books found.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>
