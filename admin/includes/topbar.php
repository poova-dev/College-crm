<?php
/**
 * College CRM - Admin Topbar Include
 */
$page_heading = $page_heading ?? 'Admin Dashboard';
$current_user = current_user();
?>
<!-- Topbar -->
<header class="dash-topbar">
  <div class="topbar-left">
    <button class="sidebar-toggle-btn" id="sidebarToggleBtn" title="Toggle Navigation">
      <i class="fas fa-bars"></i>
    </button>
    <h4 class="dash-page-title"><?= e($page_heading) ?></h4>
  </div>

  <div class="topbar-right">
    <a href="../index.php" target="_blank" class="btn-view-site">
      <i class="fas fa-globe"></i> View Website
    </a>

    <div class="dropdown">
      <button class="btn btn-light d-flex align-items-center gap-2 border-0 bg-transparent" type="button" data-bs-toggle="dropdown" aria-expanded="false">
        <div class="user-avatar-circle" style="width: 34px; height: 34px; font-size: 0.85rem; background: var(--primary);">
          <?= strtoupper(substr($current_user['name'] ?? 'A', 0, 1)) ?>
        </div>
        <span class="d-none d-md-inline fw-semibold small text-dark"><?= e($current_user['name'] ?? 'Admin') ?></span>
        <i class="fas fa-chevron-down text-muted" style="font-size: 0.7rem;"></i>
      </button>
      <ul class="dropdown-menu dropdown-menu-end shadow border-0 rounded-3 mt-2">
        <li><h6 class="dropdown-header small text-muted">Signed in as <strong><?= e($current_user['username'] ?? 'admin') ?></strong></h6></li>
        <li><hr class="dropdown-divider"></li>
        <li><a class="dropdown-item small" href="admin_management.php"><i class="fas fa-user-cog me-2 text-primary"></i> Account Settings</a></li>
        <li><a class="dropdown-item small" href="../index.php" target="_blank"><i class="fas fa-home me-2 text-info"></i> College Home</a></li>
        <li><hr class="dropdown-divider"></li>
        <li><a class="dropdown-item small text-danger" href="logout.php"><i class="fas fa-sign-out-alt me-2"></i> Log Out</a></li>
      </ul>
    </div>
  </div>
</header>