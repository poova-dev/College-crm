<?php
/**
 * College CRM - Admin Account Management
 */
$page_title = "Admin Account Management | " . APP_NAME;
$page_heading = "System Administrators";

require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/sidebar.php';

$pdo = get_db();

// Handle Actions (Create / Update / Delete)
$action = $_POST['action'] ?? $_GET['action'] ?? '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && validate_csrf()) {
    if ($action === 'create') {
        $username       = trim($_POST['username'] ?? '');
        $full_name      = trim($_POST['full_name'] ?? '');
        $email          = strtolower(trim($_POST['email'] ?? ''));
        $role           = trim($_POST['role'] ?? 'admin');
        $password_plain = trim($_POST['password'] ?? '');

        if (empty($username) || empty($full_name) || empty($email) || empty($password_plain)) {
            set_flash('error', 'All fields are required to create an administrator account.');
        } else {
            $check = $pdo->prepare("SELECT id FROM admins WHERE username = ? OR email = ?");
            $check->execute([$username, $email]);
            if ($check->fetch()) {
                set_flash('error', 'An admin account with this username or email already exists.');
            } else {
                $hash = password_hash($password_plain, PASSWORD_BCRYPT);
                $ins = $pdo->prepare("INSERT INTO admins (username, full_name, email, password, role, is_active) VALUES (?, ?, ?, ?, ?, 1)");
                $ins->execute([$username, $full_name, $email, $hash, $role]);
                set_flash('success', "Admin account {$username} created successfully!");
                header('Location: admin_management.php');
                exit;
            }
        }
    } elseif ($action === 'delete') {
        $id = (int)($_POST['admin_id'] ?? 0);
        // Prevent deleting self or ID 1
        if ($id === (int)$current_user['id'] || $id === 1) {
            set_flash('error', 'You cannot delete your own active administrator account or the primary superadmin.');
        } elseif ($id > 0) {
            $pdo->prepare("DELETE FROM admins WHERE id = ?")->execute([$id]);
            set_flash('success', "Administrator account removed.");
        }
        header('Location: admin_management.php');
        exit;
    }
}

// Fetch all admins
$admins = $pdo->query("SELECT * FROM admins ORDER BY id ASC")->fetchAll();
?>

<main class="dash-main">
  <?php require_once __DIR__ . '/includes/topbar.php'; ?>

  <div class="dash-container">
    <?= render_flash() ?>

    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
      <div>
        <h4 class="fw-bold mb-1" style="color: var(--primary);">System Administrators</h4>
        <p class="text-muted small mb-0">Authorized CRM administrative personnel</p>
      </div>
      <div>
        <button type="button" class="btn btn-primary fw-bold" data-bs-toggle="modal" data-bs-target="#addAdminModal" style="background: var(--primary); border: none;">
          <i class="fas fa-user-shield me-1"></i> Add Administrator
        </button>
      </div>
    </div>

    <!-- Admins Table -->
    <div class="card-custom">
      <div class="table-responsive">
        <table class="table-custom">
          <thead>
            <tr>
              <th>ID</th>
              <th>Administrator</th>
              <th>Email Address</th>
              <th>Assigned Role</th>
              <th>Account Status</th>
              <th>Last Active Login</th>
              <th class="text-end">Actions</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($admins as $adm): ?>
              <tr>
                <td class="text-muted fw-bold">#<?= $adm['id'] ?></td>
                <td>
                  <div class="fw-bold text-dark"><?= e($adm['full_name']) ?></div>
                  <span class="small text-muted">@<?= e($adm['username']) ?></span>
                </td>
                <td class="small text-muted"><?= e($adm['email']) ?></td>
                <td>
                  <span class="badge bg-<?= $adm['role'] === 'superadmin' ? 'warning text-dark' : 'primary-subtle text-primary' ?> text-uppercase">
                    <?= e($adm['role']) ?>
                  </span>
                </td>
                <td>
                  <span class="badge-soft-success"><i class="fas fa-check-circle me-1"></i> Active</span>
                </td>
                <td class="small text-muted">
                  <?= $adm['last_login'] ? date('d M Y, h:i A', strtotime($adm['last_login'])) : 'Never logged in' ?>
                </td>
                <td class="text-end">
                  <?php if ($adm['id'] != $current_user['id'] && $adm['id'] != 1): ?>
                    <form method="POST" action="admin_management.php" class="d-inline" onsubmit="return confirm('Revoke and delete admin account for <?= e($adm['username']) ?>?');">
                      <?= csrf_field() ?>
                      <input type="hidden" name="action" value="delete">
                      <input type="hidden" name="admin_id" value="<?= $adm['id'] ?>">
                      <button type="submit" class="btn btn-sm btn-light border text-danger" title="Delete Admin">
                        <i class="fas fa-trash-alt"></i>
                      </button>
                    </form>
                  <?php else: ?>
                    <span class="badge bg-light text-muted border">Current User</span>
                  <?php endif; ?>
                </td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </div>

  </div>
</main>

<!-- Add Admin Modal -->
<div class="modal fade" id="addAdminModal" tabindex="-1" aria-labelledby="addAdminModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content border-0 shadow">
      <form method="POST" action="admin_management.php">
        <?= csrf_field() ?>
        <input type="hidden" name="action" value="create">
        <div class="modal-header bg-primary text-white">
          <h5 class="modal-title fw-bold" id="addAdminModalLabel"><i class="fas fa-user-shield me-2"></i>Create Administrator Account</h5>
          <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body p-4">
          <div class="mb-3">
            <label class="form-label fw-semibold small">Full Name *</label>
            <input type="text" name="full_name" class="form-control" placeholder="e.g. Administrative Officer" required>
          </div>
          <div class="mb-3">
            <label class="form-label fw-semibold small">Login Username *</label>
            <input type="text" name="username" class="form-control" placeholder="e.g. admin_cs" required>
          </div>
          <div class="mb-3">
            <label class="form-label fw-semibold small">Official Email Address *</label>
            <input type="email" name="email" class="form-control" placeholder="admin@collegecrm.edu" required>
          </div>
          <div class="mb-3">
            <label class="form-label fw-semibold small">Admin Role *</label>
            <select name="role" class="form-select" required>
              <option value="admin">Admin</option>
              <option value="moderator">Moderator</option>
              <option value="superadmin">Superadmin</option>
            </select>
          </div>
          <div class="mb-3">
            <label class="form-label fw-semibold small">Password *</label>
            <input type="password" name="password" class="form-control" placeholder="Minimum 6 characters" minlength="6" required>
          </div>
        </div>
        <div class="modal-footer bg-light">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
          <button type="submit" class="btn btn-primary fw-bold" style="background: var(--primary); border: none;">Create Admin</button>
        </div>
      </form>
    </div>
  </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>