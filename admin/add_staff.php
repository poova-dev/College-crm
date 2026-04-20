<?php
require '../config/db.php';

$errors = [];
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name     = trim($_POST['name']);
    $email    = trim($_POST['email']);
    $phone    = trim($_POST['phone']);
    $dob      = $_POST['dob'];
    $gender   = $_POST['gender'] ?? '';
    $category = $_POST['category'] ?? '';
    $address  = trim($_POST['address']);

    if (empty($name) || empty($email) || empty($phone) || empty($dob)) {
        $errors[] = "Please fill in all required fields.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Invalid email format.";
    }

    if (empty($errors)) {
        $stmt = $conn->prepare("INSERT INTO staff (name, email, phone, dob, gender, category, address) VALUES (?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("sssssss", $name, $email, $phone, $dob, $gender, $category, $address);

        if ($stmt->execute()) {
            $success = "Staff member added successfully.";
        } else {
            $errors[] = "Failed to add staff. Email may already be in use.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add Staff</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen py-10">
    <div class="max-w-2xl mx-auto bg-white shadow-md rounded p-8">
        <h2 class="text-2xl font-semibold text-blue-700 mb-6">Add Staff Member</h2>

        <?php if (!empty($errors)): ?>
            <div class="bg-red-100 text-red-700 p-3 rounded mb-4">
                <?= implode('<br>', $errors) ?>
            </div>
        <?php elseif ($success): ?>
            <div class="bg-green-100 text-green-700 p-3 rounded mb-4"><?= $success ?></div>
        <?php endif; ?>

        <form method="POST">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block mb-1 font-medium">Full Name *</label>
                    <input type="text" name="name" class="w-full border px-3 py-2 rounded" required>
                </div>

                <div>
                    <label class="block mb-1 font-medium">Email ID *</label>
                    <input type="email" name="email" class="w-full border px-3 py-2 rounded" required>
                </div>

                <div>
                    <label class="block mb-1 font-medium">Phone Number *</label>
                    <input type="text" name="phone" class="w-full border px-3 py-2 rounded" required>
                </div>

                <div>
                    <label class="block mb-1 font-medium">Date of Birth *</label>
                    <input type="date" name="dob" class="w-full border px-3 py-2 rounded" required>
                </div>

                <div>
                    <label class="block mb-1 font-medium">Gender *</label>
                    <select name="gender" class="w-full border px-3 py-2 rounded" required>
                        <option value="">Select Gender</option>
                        <option value="Male">Male</option>
                        <option value="Female">Female</option>
                        <option value="Other">Other</option>
                    </select>
                </div>

                <div>
                    <label class="block mb-1 font-medium">Category</label>
                    <select name="category" class="w-full border px-3 py-2 rounded">
                        <option value="">Select Category</option>
                        <option value="Government">Government Staff</option>
                        <option value="Aided">Aided Staff</option>
                    </select>
                </div>

                <div class="md:col-span-2">
                    <label class="block mb-1 font-medium">Address</label>
                    <textarea name="address" rows="3" class="w-full border px-3 py-2 rounded"></textarea>
                </div>
            </div>

            <div class="mt-6">
                <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded hover:bg-blue-700">Submit</button>
            </div>
        </form>
    </div>
</body>
</html>
