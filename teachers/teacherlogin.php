<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Teacher Login</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 flex items-center justify-center h-screen">
    <form method="POST" action="teacher_login_backend.php" class="bg-white p-6 rounded shadow max-w-sm w-full">
        <h2 class="text-xl font-semibold mb-4 text-center">Teacher Login</h2>

        <label class="block mb-2 text-gray-700">Email</label>
        <input type="email" name="email" required class="w-full mb-4 border px-3 py-2 rounded">

        <label class="block mb-2 text-gray-700">Phone (for verification)</label>
        <input type="text" name="phone" required class="w-full mb-4 border px-3 py-2 rounded">

        <button type="submit" class="w-full bg-blue-600 text-white py-2 rounded hover:bg-blue-700">Login</button>
    </form>
</body>
</html>
