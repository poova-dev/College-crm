<?php
/**
 * College CRM - Teacher Sidebar Navigation
 */
$current_page = basename($_SERVER['PHP_SELF']);
$current_user = current_user();
?>
<aside class="dash-sidebar" id="dashSidebar">
  <!-- Brand -->
  <a href="dashboard.php" class="sidebar-brand">
    <div class="sidebar-brand-icon" style="background: #38bdf8; color: #0f172a;">
      <i class="fas fa-chalkboard-teacher"></i>
    </div>
    <div>
      <div class="sidebar-brand-title">Faculty Portal</div>
      <div class="sidebar-brand-subtitle"><?= e($current_user['department'] ?: 'Academic Staff') ?></div>
    </div>
  </a>

  <!-- Navigation Links -->
  <div class="sidebar-nav">
    <div class="nav-section-label">Academic Hub</div>
    <a href="dashboard.php" class="sidebar-link <?= $current_page === 'dashboard.php' ? 'active' : '' ?>">
      <i class="fas fa-tachometer-alt"></i>
      <span>Dashboard</span>
    </a>
    <a href="attendance.php" class="sidebar-link <?= $current_page === 'attendance.php' ? 'active' : '' ?>">
      <i class="fas fa-calendar-check"></i>
      <span>Mark Attendance</span>
    </a>
    <a href="students.php" class="sidebar-link <?= $current_page === 'students.php' ? 'active' : '' ?>">
      <i class="fas fa-user-graduate"></i>
      <span>My Students</span>
    </a>

    <div class="nav-section-label">Communications</div>
    <a href="notices.php" class="sidebar-link <?= $current_page === 'notices.php' ? 'active' : '' ?>">
      <i class="fas fa-bullhorn"></i>
      <span>Post & View Notices</span>
    </a>
    <a href="exam_schedule.php" class="sidebar-link <?= $current_page === 'exam_schedule.php' ? 'active' : '' ?>">
      <i class="fas fa-clock"></i>
      <span>Exam Timetable</span>
    </a>

    <div class="nav-section-label">My Account</div>
    <a href="profile.php" class="sidebar-link <?= $current_page === 'profile.php' ? 'active' : '' ?>">
      <i class="fas fa-user-circle"></i>
      <span>My Profile</span>
    </a>
    <a href="../index.php" target="_blank" class="sidebar-link">
      <i class="fas fa-external-link-alt"></i>
      <span>Public Website</span>
    </a>
    <a href="logout.php" class="sidebar-link text-danger">
      <i class="fas fa-sign-out-alt text-danger"></i>
      <span>Sign Out</span>
    </a>
  </div>

  <!-- User Footer -->
  <div class="sidebar-user-footer">
    <div class="user-mini-profile">
      <div class="user-avatar-circle" style="background: #38bdf8; color: #0f172a;">
        <?= strtoupper(substr($current_user['name'] ?? 'T', 0, 1)) ?>
      </div>
      <div class="user-info-text">
        <h6><?= e($current_user['name'] ?? 'Teacher') ?></h6>
        <span>Faculty</span>
      </div>
    </div>
    <a href="logout.php" class="text-white-50 hover-text-white" title="Logout">
      <i class="fas fa-power-off"></i>
    </a>
  </div>
</aside>
