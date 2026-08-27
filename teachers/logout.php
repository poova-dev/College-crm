<?php
/**
 * College CRM - Faculty Logout Handler
 */
require_once __DIR__ . '/../includes/auth.php';

session_unset();
session_destroy();
session_start();
$_SESSION['flash_success'] = 'You have successfully signed out of the Faculty portal.';
header('Location: ../login.php?role=teacher');
exit;
