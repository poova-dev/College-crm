<?php
/**
 * College CRM - Faculty Profile & Password Update
 */
$page_title = "My Profile | " . APP_NAME;
$page_heading = "Faculty Profile";

require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/sidebar.php';

$pdo = get_db();
$teacher_id = (int)$current_user['id'];

// Handle Profile Updates
if ($_SERVER['REQUEST_METHOD'] === 'POST' && validate_csrf()) {
    $phone         = trim($_POST['phone'] ?? '');
    $qualification = trim($_POST['qualification'] ?? '');
    $subject       = trim($_POST['subject_assigned'] ?? '');
    $new_pass      = trim($_POST['new_password'] ?? '');

    if (empty($phone)) {
        set_flash('error', 'Phone number cannot be empty.');
    } else {
        if (!empty($new_pass)) {
            $hash = password_hash($new_pass, PASSWORD_BCRYPT);
            $upd = $pdo->prepare("UPDATE teachers SET phone = ?, qualification = ?, subject_assigned = ?, password = ? WHERE id = ?");
            $upd->execute([$phone, $qualification, $subject, $hash, $teacher_id]);
        } else {
            $upd = $pdo->prepare("UPDATE teachers SET phone = ?, qualification = ?, subject_assigned = ? WHERE id = ?");
            $upd->execute([$phone, $qualification, $subject, $teacher_id]);
        }
        set_flash('success', 'Your profile details have been successfully updated!');
        header('Location: profile.php');
        exit;
    }
}

// Fetch Full Teacher Profile
$stmt = $pdo->prepare("SELECT t.*, d.name as dept_name, d.code as dept_code FROM teachers t JOIN departments d ON t.department_id = d.id WHERE t.id = ?");
$stmt->execute([$teacher_id]);
$teacher = $stmt->fetch();
?>

<main class="dash-main">
  <?php require_once __DIR__ . '/includes/topbar.php'; ?>

  <div class="dash-container">
    <?= render_flash() ?>

    <div class="mb-4">
      <h4 class="fw-bold mb-1" style="color: var(--primary);">Faculty Account Profile</h4>
      <p class="text-muted small mb-0">View your appointed academic credentials and update contact info</p>
    </div>

    <div class="row g-4">
      <!-- Profile Card -->
      <div class="col-lg-4">
        <div class="card-custom text-center p-4">
          <div class="user-avatar-circle mx-auto mb-3" style="width: 80px; height: 80px; font-size: 2rem; background: #0284c7;">
            <?= strtoupper(substr($teacher['name'], 0, 1)) ?>
          </div>
          <h5 class="fw-bold text-dark mb-1"><?= e($teacher['name']) ?></h5>
          <div class="text-primary fw-semibold small mb-2"><?= e($teacher['designation']) ?></div>
          <span class="badge bg-primary-subtle text-primary mb-3"><?= e($teacher['dept_name']) ?></span>
          
          <div class="border-top pt-3 text-start small text-muted">
            <div class="mb-2"><i class="fas fa-envelope text-primary me-2"></i> <?= e($teacher['email']) ?></div>
            <div class="mb-2"><i class="fas fa-phone text-primary me-2"></i> <?= e($teacher['phone']) ?></div>
            <div class="mb-2"><i class="fas fa-graduation-cap text-primary me-2"></i> <?= e($teacher['qualification']) ?></div>
            <div class="mb-2"><i class="fas fa-book text-primary me-2"></i> Specialization: <?= e($teacher['subject_assigned']) ?></div>
            <div><i class="far fa-calendar-check text-primary me-2"></i> Joined: <?= date('d M Y', strtotime($teacher['joining_date'])) ?></div>
          </div>
        </div>
      </div>

      <!-- Update Form -->
      <div class="col-lg-8">
        <div class="card-custom p-4">
          <h5 class="fw-bold text-primary mb-3 border-bottom pb-2"><i class="fas fa-user-edit me-2"></i>Update Contact & Credentials</h5>
          
          <form method="POST" action="profile.php">
            <?= csrf_field() ?>
            <div class="row g-3 mb-3">
              <div class="col-md-6">
                <label class="form-label small fw-semibold text-muted">Full Name</label>
                <input type="text" class="form-control" value="<?= e($teacher['name']) ?>" disabled>
                <div class="form-text small">Name changes require administrative approval.</div>
              </div>
              <div class="col-md-6">
                <label class="form-label small fw-semibold text-muted">Official Email Address</label>
                <input type="email" class="form-control" value="<?= e($teacher['email']) ?>" disabled>
              </div>
              <div class="col-md-6">
                <label class="form-label small fw-semibold text-muted">Phone Number *</label>
                <input type="tel" name="phone" value="<?= e($teacher['phone']) ?>" class="form-control" required>
              </div>
              <div class="col-md-6">
                <label class="form-label small fw-semibold text-muted">Academic Qualification</label>
                <input type="text" name="qualification" value="<?= e($teacher['qualification']) ?>" class="form-control" required>
              </div>
              <div class="col-md-12">
                <label class="form-label small fw-semibold text-muted">Subject Specialization</label>
                <input type="text" name="subject_assigned" value="<?= e($teacher['subject_assigned']) ?>" class="form-control">
              </div>
              <div class="col-md-12">
                <label class="form-label small fw-semibold text-muted">New Password (leave blank to keep current password)</label>
                <input type="password" name="new_password" class="form-control" placeholder="Enter new password (min 6 chars)" minlength="6">
              </div>
            </div>

            <div class="text-end">
              <button type="submit" class="btn btn-primary fw-bold px-4 py-2" style="background: var(--primary); border: none;">
                <i class="fas fa-save me-1"></i> Save Changes
              </button>
            </div>
          </form>
        </div>
      </div>
    </div>

  </div>
</main>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
