<?php
require 'config/db.php';
session_start();

// Insert schedule
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_schedule'])) {
    $subject = trim($_POST['subject']);
    $exam_date = $_POST['exam_date'];
    $department = $_POST['department'];
    $semester = $_POST['semester'];

    if ($subject && $exam_date && $department && $semester) {
        $stmt = $conn->prepare("INSERT INTO exam_schedule (subject, exam_date, department, semester) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssss", $subject, $exam_date, $department, $semester);
        $stmt->execute();
        $_SESSION['msg'] = "Exam schedule added successfully!";
    }
}

// Delete schedule
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $conn->query("DELETE FROM exam_schedule WHERE id = $id");
    $_SESSION['msg'] = "Schedule deleted successfully!";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Exam Schedule</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 p-6">
    <div class="max-w-5xl mx-auto bg-white p-6 rounded shadow">
        <h2 class="text-2xl font-bold mb-4">📘 Add Exam Schedule</h2>

        <?php if (isset($_SESSION['msg'])): ?>
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-2 rounded mb-4">
                <?= $_SESSION['msg']; unset($_SESSION['msg']); ?>
            </div>
        <?php endif; ?>

        <form method="POST" class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">
            <input type="text" name="subject" placeholder="Subject Name" required class="border rounded px-3 py-2">
            <input type="date" name="exam_date" required class="border rounded px-3 py-2">
            <input type="text" name="department" placeholder="Department" required class="border rounded px-3 py-2">
            <input type="text" name="semester" placeholder="Semester" required class="border rounded px-3 py-2">
            <button type="submit" name="add_schedule" class="bg-blue-600 text-white py-2 px-4 rounded col-span-full">Add Schedule</button>
        </form>

        <h3 class="text-xl font-semibold mb-3">📋 All Scheduled Exams</h3>
        <div class="overflow-x-auto">
            <table class="min-w-full bg-white border text-sm">
                <thead class="bg-gray-200 text-left">
                    <tr>
                        <th class="py-2 px-4 border">#</th>
                        <th class="py-2 px-4 border">Subject</th>
                        <th class="py-2 px-4 border">Date</th>
                        <th class="py-2 px-4 border">Department</th>
                        <th class="py-2 px-4 border">Semester</th>
                        <th class="py-2 px-4 border">Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $schedules = $conn->query("SELECT * FROM exam_schedule ORDER BY exam_date ASC");
                    $i = 1;
                    while ($row = $schedules->fetch_assoc()):
                    ?>
                    <tr class="hover:bg-gray-50">
                        <td class="py-2 px-4 border"><?= $i++ ?></td>
                        <td class="py-2 px-4 border"><?= htmlspecialchars($row['subject']) ?></td>
                        <td class="py-2 px-4 border"><?= date("d-m-Y", strtotime($row['exam_date'])) ?></td>
                        <td class="py-2 px-4 border"><?= htmlspecialchars($row['department']) ?></td>
                        <td class="py-2 px-4 border"><?= htmlspecialchars($row['semester']) ?></td>
                        <td class="py-2 px-4 border">
                            <a href="?delete=<?= $row['id'] ?>" onclick="return confirm('Delete this schedule?')" class="text-red-600 hover:underline">Delete</a>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>
