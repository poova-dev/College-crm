<?php
/**
 * College CRM - Student Sidebar Navigation
 */
$current_page = basename($_SERVER['PHP_SELF']);
$current_user = current_user();
?>
<aside class="dash-sidebar" id="dashSidebar">
  <!-- Brand -->
  <a href="dashboard.php" class="sidebar-brand">
    <div class="sidebar-brand-icon" style="background: #10b981; color: #ffffff;">
      <i class="fas fa-user-graduate"></i>
    </div>
    <div>
      <div class="sidebar-brand-title">Student Portal</div>
      <div class="sidebar-brand-subtitle"><?= e($current_user['register_no'] ?: 'Enrolled') ?></div>
    </div>
  </a>

  <!-- Navigation Links -->
  <div class="sidebar-nav">
    <div class="nav-section-label">Academic Portal</div>
    <a href="dashboard.php" class="sidebar-link <?= $current_page === 'dashboard.php' ? 'active' : '' ?>">
      <i class="fas fa-id-card"></i>
      <span>My Dashboard</span>
    </a>
    <a href="attendance.php" class="sidebar-link <?= $current_page === 'attendance.php' ? 'active' : '' ?>">
      <i class="fas fa-user-check"></i>
      <span>My Attendance</span>
    </a>
    <a href="exam_schedule.php" class="sidebar-link <?= $current_page === 'exam_schedule.php' ? 'active' : '' ?>">
      <i class="fas fa-calendar-alt"></i>
      <span>Exam Timetable</span>
    </a>

    <div class="nav-section-label">Campus Resources</div>
    <a href="library.php" class="sidebar-link <?= $current_page === 'library.php' ? 'active' : '' ?>">
      <i class="fas fa-book-reader"></i>
      <span>Library Catalog</span>
    </a>
    <a href="notices.php" class="sidebar-link <?= $current_page === 'notices.php' ? 'active' : '' ?>">
      <i class="fas fa-bullhorn"></i>
      <span>Notices & Circulars</span>
    </a>

    <div class="nav-section-label">General</div>
    <a href="../index.php" target="_blank" class="sidebar-link">
      <i class="fas fa-external-link-alt"></i>
      <span>College Home</span>
    </a>
    <a href="logout.php" class="sidebar-link text-danger">
      <i class="fas fa-sign-out-alt text-danger"></i>
      <span>Sign Out</span>
    </a>
  </div>

  <!-- User Footer -->
  <div class="sidebar-user-footer">
    <div class="user-mini-profile">
      <div class="user-avatar-circle" style="background: #10b981; color: #ffffff;">
        <?= strtoupper(substr($current_user['name'] ?? 'S', 0, 1)) ?>
      </div>
      <div class="user-info-text">
        <h6><?= e($current_user['name'] ?? 'Student') ?></h6>
        <span><?= e($current_user['register_no'] ?? '24CS001') ?></span>
      </div>
    </div>
    <a href="logout.php" class="text-white-50 hover-text-white" title="Logout">
      <i class="fas fa-power-off"></i>
    </a>
  </div>
</aside>
