<?php
/**
 * College CRM - Student Logout Handler
 */
require_once __DIR__ . '/../includes/auth.php';

session_unset();
session_destroy();
session_start();
$_SESSION['flash_success'] = 'You have successfully signed out of the Student portal.';
header('Location: ../login.php?role=student');
exit;
