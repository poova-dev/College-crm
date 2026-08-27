<?php
/**
 * College CRM - Public Site Header
 */
require_once __DIR__ . '/../config/constants.php';
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/auth.php';

$page_title = $page_title ?? COLLEGE_NAME . ' | ' . APP_NAME;
$current_page = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title><?= e($page_title) ?></title>
  
  <!-- Favicon -->
  <link rel="icon" type="image/svg+xml" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='%23f59e0b'><path d='M12 3L1 9l11 6 9-4.91V17h2V9L12 3z M5 13.18v4L12 21l7-3.82v-4L12 17l-7-3.82z'/></svg>">

  <!-- Bootstrap 5 CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  
  <!-- FontAwesome 6 -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" />
  
  <!-- Custom Modern CSS -->
  <link rel="stylesheet" href="assets/css/style.css?v=<?= APP_VERSION ?>">
</head>
<body>

  <!-- Top Announcement Bar -->
  <div class="top-notice-bar d-none d-md-block">
    <div class="container d-flex justify-content-between align-items-center">
      <div>
        <i class="fas fa-university me-2 text-warning"></i>
        <span><?= e(COLLEGE_AFFILIATION) ?></span>
      </div>
      <div class="d-flex align-items-center gap-3">
        <span><i class="fas fa-phone-alt me-1 text-warning"></i> +91 4371 220 123</span>
        <span><i class="fas fa-envelope me-1 text-warning"></i> contact@collegecrm.edu</span>
        <a href="notices.php" class="text-warning text-decoration-none fw-semibold">
          <i class="fas fa-bullhorn me-1"></i> Latest Circulars
        </a>
      </div>
    </div>
  </div>

  <!-- Main College Navigation -->
  <nav class="navbar navbar-expand-lg college-navbar">
    <div class="container">
      <a class="college-brand" href="index.php">
        <div class="college-logo-icon">
          <i class="fas fa-graduation-cap"></i>
        </div>
        <div class="brand-text">
          <h1><?= e(COLLEGE_NAME) ?></h1>
          <p><?= e(COLLEGE_LOCATION) ?></p>
        </div>
      </a>

      <button class="navbar-toggler text-white border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarMain" aria-controls="navbarMain" aria-expanded="false" aria-label="Toggle navigation">
        <i class="fas fa-bars fs-4"></i>
      </button>

      <div class="collapse navbar-collapse" id="navbarMain">
        <ul class="navbar-nav ms-auto mb-2 mb-lg-0 align-items-lg-center gap-1">
          <li class="nav-item">
            <a class="nav-link <?= $current_page === 'index.php' ? 'active' : '' ?>" href="index.php">Home</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="index.php#departments">Departments</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="index.php#faculty">Faculty</a>
          </li>
          <li class="nav-item">
            <a class="nav-link <?= $current_page === 'notices.php' ? 'active' : '' ?>" href="notices.php">Notices</a>
          </li>
          <li class="nav-item">
            <a class="nav-link <?= $current_page === 'view_books.php' ? 'active' : '' ?>" href="view_books.php">Library</a>
          </li>
          <li class="nav-item">
            <a class="nav-link <?= $current_page === 'lecture.php' ? 'active' : '' ?>" href="lecture.php">Events</a>
          </li>
          <li class="nav-item">
            <a class="nav-link <?= $current_page === 'registration.php' ? 'active' : '' ?>" href="registration.php">Admissions</a>
          </li>
          <li class="nav-item ms-lg-2 mt-2 mt-lg-0">
            <?php if (is_logged_in()): ?>
              <?php
                $user = current_user();
                $dash_link = match($user['role']) {
                    'admin', 'superadmin' => 'admin/admin_dashboard.php',
                    'teacher' => 'teachers/dashboard.php',
                    'student' => 'student/dashboard.php',
                    default => 'login.php'
                };
              ?>
              <a href="<?= $dash_link ?>" class="btn btn-portal-login">
                <i class="fas fa-tachometer-alt"></i> My Dashboard
              </a>
            <?php else: ?>
              <a href="login.php" class="btn btn-portal-login">
                <i class="fas fa-sign-in-alt"></i> Portal Login
              </a>
            <?php endif; ?>
          </li>
        </ul>
      </div>
    </div>
  </nav>
