<?php
session_start();
if (!isset($_SESSION['teacher'])) {
    header("Location: teacherlogin.php");
    exit;
}
echo "<h1 style='text-align:center;'>Welcome, " . $_SESSION['teacher'] . "</h1>";
echo "<p style='text-align:center;'><a href='logout.php'>Logout</a></p>";
?>
