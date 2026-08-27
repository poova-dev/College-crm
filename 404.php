<?php
/**
 * College CRM - 404 Error Page
 */
$page_title = "Page Not Found | " . COLLEGE_NAME;
require_once __DIR__ . '/includes/header.php';
?>

<div class="py-5 bg-light min-vh-100 d-flex align-items-center">
  <div class="container text-center py-5">
    <div class="display-1 fw-bold text-primary mb-2">404</div>
    <div class="fs-1 text-warning mb-3"><i class="fas fa-compass"></i></div>
    <h2 class="fw-bold text-dark mb-3">Page Not Found</h2>
    <p class="text-muted max-w-500 mx-auto mb-4" style="max-width: 500px;">
      The page you are looking for might have been removed, had its name changed, or is temporarily unavailable.
    </p>
    <div class="d-flex justify-content-center gap-3">
      <a href="index.php" class="btn btn-primary fw-semibold px-4 py-2" style="background: var(--primary); border: none;">
        <i class="fas fa-home me-1"></i> Return Home
      </a>
      <a href="login.php" class="btn btn-outline-secondary px-4 py-2">
        <i class="fas fa-lock me-1"></i> Portal Login
      </a>
    </div>
  </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
