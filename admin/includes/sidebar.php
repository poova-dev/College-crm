<?php
/**
 * College CRM - Admin Sidebar Navigation
 */
$current_page = basename($_SERVER['PHP_SELF']);
$current_user = current_user();
?>
<!-- Admin Sidebar -->
<aside class="dash-sidebar" id="dashSidebar">
  <!-- Brand -->
  <a href="admin_dashboard.php" class="sidebar-brand">
    <div class="sidebar-brand-icon">
      <i class="fas fa-university"></i>
    </div>
    <div>
      <div class="sidebar-brand-title">College Admin</div>
      <div class="sidebar-brand-subtitle">Control Center</div>
    </div>
  </a>

  <!-- Navigation Links -->
  <div class="sidebar-nav">
    <div class="nav-section-label">Main</div>
    <a href="admin_dashboard.php" class="sidebar-link <?= $current_page === 'admin_dashboard.php' ? 'active' : '' ?>">
      <i class="fas fa-chart-pie"></i>
      <span>Dashboard</span>
    </a>

    <div class="nav-section-label">User Management</div>
    <a href="student_management.php" class="sidebar-link <?= $current_page === 'student_management.php' ? 'active' : '' ?>">
      <i class="fas fa-user-graduate"></i>
      <span>Students</span>
    </a>
    <a href="faculty_management.php" class="sidebar-link <?= $current_page === 'faculty_management.php' ? 'active' : '' ?>">
      <i class="fas fa-chalkboard-teacher"></i>
      <span>Faculty (Teachers)</span>
    </a>
    <a href="admin_management.php" class="sidebar-link <?= $current_page === 'admin_management.php' ? 'active' : '' ?>">
      <i class="fas fa-user-shield"></i>
      <span>Administrators</span>
    </a>

    <div class="nav-section-label">Academic & Operations</div>
    <a href="departments.php" class="sidebar-link <?= $current_page === 'departments.php' ? 'active' : '' ?>">
      <i class="fas fa-layer-group"></i>
      <span>Departments</span>
    </a>
    <a href="exam_schedule.php" class="sidebar-link <?= $current_page === 'exam_schedule.php' ? 'active' : '' ?>">
      <i class="fas fa-calendar-check"></i>
      <span>Exam Schedules</span>
    </a>
    <a href="library.php" class="sidebar-link <?= $current_page === 'library.php' ? 'active' : '' ?>">
      <i class="fas fa-book"></i>
      <span>Library Catalog</span>
    </a>
    <a href="notices.php" class="sidebar-link <?= $current_page === 'notices.php' ? 'active' : '' ?>">
      <i class="fas fa-bullhorn"></i>
      <span>Notice Board</span>
    </a>

    <div class="nav-section-label">System</div>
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
      <div class="user-avatar-circle" style="background: var(--accent); color: var(--primary-dark);">
        <?= strtoupper(substr($current_user['name'] ?? 'A', 0, 1)) ?>
      </div>
      <div class="user-info-text">
        <h6><?= e($current_user['name'] ?? 'Admin') ?></h6>
        <span><?= ucfirst(e($current_user['role'] ?? 'Admin')) ?></span>
      </div>
    </div>
    <a href="logout.php" class="text-white-50 hover-text-white" title="Logout">
      <i class="fas fa-power-off"></i>
    </a>
  </div>
</aside>