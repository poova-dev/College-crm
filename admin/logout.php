<?php
/**
 * College CRM - Admin Logout Handler
 */
require_once __DIR__ . '/../includes/auth.php';

session_unset();
session_destroy();
session_start();
$_SESSION['flash_success'] = 'You have successfully signed out of the Admin panel.';
header('Location: ../login.php?role=admin');
exit;
