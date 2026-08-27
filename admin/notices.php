<?php
/**
 * College CRM - Notice Board Management (Admin Full CRUD)
 */
$page_title = "Notice Board Management | " . APP_NAME;
$page_heading = "Official Notice Board";

require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/sidebar.php';

$pdo = get_db();

// Handle Actions (Create / Update / Toggle Pin / Delete)
$action = $_POST['action'] ?? $_GET['action'] ?? '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && validate_csrf()) {
    if ($action === 'create') {
        $title           = trim($_POST['title'] ?? '');
        $content         = trim($_POST['content'] ?? '');
        $category        = trim($_POST['category'] ?? 'General');
        $target_audience = trim($_POST['target_audience'] ?? 'all');
        $is_pinned       = isset($_POST['is_pinned']) ? 1 : 0;
        $posted_by       = trim($_POST['posted_by'] ?? $current_user['name']);

        if (empty($title) || empty($content)) {
            set_flash('error', 'Notice Title and Content are required.');
        } else {
            $ins = $pdo->prepare("INSERT INTO notices (title, content, category, target_audience, is_pinned, posted_by) VALUES (?, ?, ?, ?, ?, ?)");
            $ins->execute([$title, $content, $category, $target_audience, $is_pinned, $posted_by]);
            set_flash('success', "Notice published successfully!");
            header('Location: notices.php');
            exit;
        }
    } elseif ($action === 'update') {
        $id              = (int)($_POST['notice_id'] ?? 0);
        $title           = trim($_POST['title'] ?? '');
        $content         = trim($_POST['content'] ?? '');
        $category        = trim($_POST['category'] ?? 'General');
        $target_audience = trim($_POST['target_audience'] ?? 'all');
        $is_pinned       = isset($_POST['is_pinned']) ? 1 : 0;

        if ($id > 0 && !empty($title) && !empty($content)) {
            $upd = $pdo->prepare("UPDATE notices SET title = ?, content = ?, category = ?, target_audience = ?, is_pinned = ? WHERE id = ?");
            $upd->execute([$title, $content, $category, $target_audience, $is_pinned, $id]);
            set_flash('success', "Notice updated successfully!");
            header('Location: notices.php');
            exit;
        }
    } elseif ($action === 'toggle_pin') {
        $id = (int)($_POST['notice_id'] ?? 0);
        if ($id > 0) {
            $pdo->prepare("UPDATE notices SET is_pinned = NOT is_pinned WHERE id = ?")->execute([$id]);
            set_flash('success', "Notice pin status updated.");
            header('Location: notices.php');
            exit;
        }
    } elseif ($action === 'delete') {
        $id = (int)($_POST['notice_id'] ?? 0);
        if ($id > 0) {
            $pdo->prepare("DELETE FROM notices WHERE id = ?")->execute([$id]);
            set_flash('success', "Notice removed.");
            header('Location: notices.php');
            exit;
        }
    }
}

// Fetch all notices
$notices = $pdo->query("SELECT * FROM notices ORDER BY is_pinned DESC, created_at DESC")->fetchAll();

// Edit Modal Preload
$edit_id = (int)($_GET['edit'] ?? 0);
$edit_notice = null;
if ($edit_id > 0) {
    $en = $pdo->prepare("SELECT * FROM notices WHERE id = ?");
    $en->execute([$edit_id]);
    $edit_notice = $en->fetch();
}
?>

<main class="dash-main">
  <?php require_once __DIR__ . '/includes/topbar.php'; ?>

  <div class="dash-container">
    <?= render_flash() ?>

    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
      <div>
        <h4 class="fw-bold mb-1" style="color: var(--primary);">Notice Board & Circulars</h4>
        <p class="text-muted small mb-0">Total Active Circulars: <strong><?= count($notices) ?></strong></p>
      </div>
      <div>
        <button type="button" class="btn btn-primary fw-bold" data-bs-toggle="modal" data-bs-target="#addNoticeModal" style="background: var(--primary); border: none;">
          <i class="fas fa-bullhorn me-1"></i> Publish New Notice
        </button>
      </div>
    </div>

    <!-- Notices Table -->
    <div class="card-custom">
      <div class="table-responsive">
        <table class="table-custom">
          <thead>
            <tr>
              <th>Status</th>
              <th>Notice Title & Content Preview</th>
              <th>Category</th>
              <th>Audience</th>
              <th>Posted By</th>
              <th>Date Posted</th>
              <th class="text-end">Actions</th>
            </tr>
          </thead>
          <tbody>
            <?php if (count($notices) > 0): ?>
              <?php foreach ($notices as $n): ?>
                <tr>
                  <td>
                    <?php if ($n['is_pinned']): ?>
                      <span class="badge bg-warning text-dark"><i class="fas fa-thumbtack me-1"></i> Pinned</span>
                    <?php else: ?>
                      <span class="badge bg-light text-muted border">Normal</span>
                    <?php endif; ?>
                  </td>
                  <td>
                    <div class="fw-bold text-dark mb-1"><?= e($n['title']) ?></div>
                    <div class="text-muted small" style="max-width: 400px;"><?= e(mb_strimwidth($n['content'], 0, 95, '...')) ?></div>
                  </td>
                  <td><span class="badge bg-secondary-subtle text-secondary fw-bold"><?= e($n['category']) ?></span></td>
                  <td><span class="badge bg-primary-subtle text-primary text-uppercase"><?= e($n['target_audience']) ?></span></td>
                  <td class="small text-muted"><i class="fas fa-user-edit me-1"></i><?= e($n['posted_by']) ?></td>
                  <td class="small text-muted"><?= date('d M Y, h:i A', strtotime($n['created_at'])) ?></td>
                  <td class="text-end">
                    <div class="d-inline-flex gap-1">
                      <form method="POST" action="notices.php" class="d-inline">
                        <?= csrf_field() ?>
                        <input type="hidden" name="action" value="toggle_pin">
                        <input type="hidden" name="notice_id" value="<?= $n['id'] ?>">
                        <button type="submit" class="btn btn-sm btn-light border" title="<?= $n['is_pinned'] ? 'Unpin' : 'Pin to Top' ?>">
                          <i class="fas fa-thumbtack <?= $n['is_pinned'] ? 'text-warning' : 'text-muted' ?>"></i>
                        </button>
                      </form>
                      <a href="notices.php?edit=<?= $n['id'] ?>" class="btn btn-sm btn-light border" title="Edit Notice">
                        <i class="fas fa-edit text-primary"></i>
                      </a>
                      <form method="POST" action="notices.php" class="d-inline" onsubmit="return confirm('Delete this notice circular?');">
                        <?= csrf_field() ?>
                        <input type="hidden" name="action" value="delete">
                        <input type="hidden" name="notice_id" value="<?= $n['id'] ?>">
                        <button type="submit" class="btn btn-sm btn-light border text-danger" title="Delete Notice">
                          <i class="fas fa-trash-alt"></i>
                        </button>
                      </form>
                    </div>
                  </td>
                </tr>
              <?php endforeach; ?>
            <?php else: ?>
              <tr>
                <td colspan="7" class="text-center py-5 text-muted">No notices posted yet.</td>
              </tr>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>

  </div>
</main>

<!-- Add Notice Modal -->
<div class="modal fade" id="addNoticeModal" tabindex="-1" aria-labelledby="addNoticeModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content border-0 shadow">
      <form method="POST" action="notices.php">
        <?= csrf_field() ?>
        <input type="hidden" name="action" value="create">
        <div class="modal-header bg-primary text-white">
          <h5 class="modal-title fw-bold" id="addNoticeModalLabel"><i class="fas fa-bullhorn me-2"></i>Publish Notice Circular</h5>
          <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body p-4">
          <div class="mb-3">
            <label class="form-label fw-semibold small">Notice Heading / Title *</label>
            <input type="text" name="title" class="form-control" placeholder="e.g. End Semester Exam Schedule Released" required>
          </div>
          <div class="row g-3 mb-3">
            <div class="col-md-6">
              <label class="form-label fw-semibold small">Category *</label>
              <select name="category" class="form-select" required>
                <option value="General">General Notice</option>
                <option value="Academic">Academic / Lecture</option>
                <option value="Exam">Examinations</option>
                <option value="Event">Cultural / Fest / Events</option>
                <option value="Holiday">Holiday Notification</option>
                <option value="Fee">Fee & Due Dates</option>
              </select>
            </div>
            <div class="col-md-6">
              <label class="form-label fw-semibold small">Target Audience *</label>
              <select name="target_audience" class="form-select" required>
                <option value="all">Everyone (Public & All Portals)</option>
                <option value="students">Students Only</option>
                <option value="teachers">Faculty / Staff Only</option>
              </select>
            </div>
          </div>
          <div class="mb-3">
            <label class="form-label fw-semibold small">Notice Content *</label>
            <textarea name="content" class="form-control" rows="5" placeholder="Detailed notification description..." required></textarea>
          </div>
          <div class="form-check">
            <input class="form-check-input" type="checkbox" name="is_pinned" id="is_pinned">
            <label class="form-check-label fw-semibold small" for="is_pinned">
              <i class="fas fa-thumbtack text-warning me-1"></i> Pin this notice to the top of notice boards
            </label>
          </div>
        </div>
        <div class="modal-footer bg-light">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
          <button type="submit" class="btn btn-primary fw-bold" style="background: var(--primary); border: none;">Publish Notice</button>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- Edit Notice Modal -->
<?php if ($edit_notice): ?>
<div class="modal fade show d-block" id="editNoticeModal" tabindex="-1" style="background: rgba(0,0,0,0.5);">
  <div class="modal-dialog modal-lg">
    <div class="modal-content border-0 shadow">
      <form method="POST" action="notices.php">
        <?= csrf_field() ?>
        <input type="hidden" name="action" value="update">
        <input type="hidden" name="notice_id" value="<?= $edit_notice['id'] ?>">
        <div class="modal-header bg-primary text-white">
          <h5 class="modal-title fw-bold"><i class="fas fa-edit me-2"></i>Edit Notice Circular</h5>
          <a href="notices.php" class="btn-close btn-close-white"></a>
        </div>
        <div class="modal-body p-4">
          <div class="mb-3">
            <label class="form-label fw-semibold small">Notice Heading / Title *</label>
            <input type="text" name="title" value="<?= e($edit_notice['title']) ?>" class="form-control" required>
          </div>
          <div class="row g-3 mb-3">
            <div class="col-md-6">
              <label class="form-label fw-semibold small">Category *</label>
              <select name="category" class="form-select" required>
                <option value="General" <?= $edit_notice['category'] === 'General' ? 'selected' : '' ?>>General Notice</option>
                <option value="Academic" <?= $edit_notice['category'] === 'Academic' ? 'selected' : '' ?>>Academic / Lecture</option>
                <option value="Exam" <?= $edit_notice['category'] === 'Exam' ? 'selected' : '' ?>>Examinations</option>
                <option value="Event" <?= $edit_notice['category'] === 'Event' ? 'selected' : '' ?>>Cultural / Fest / Events</option>
                <option value="Holiday" <?= $edit_notice['category'] === 'Holiday' ? 'selected' : '' ?>>Holiday Notification</option>
                <option value="Fee" <?= $edit_notice['category'] === 'Fee' ? 'selected' : '' ?>>Fee & Due Dates</option>
              </select>
            </div>
            <div class="col-md-6">
              <label class="form-label fw-semibold small">Target Audience *</label>
              <select name="target_audience" class="form-select" required>
                <option value="all" <?= $edit_notice['target_audience'] === 'all' ? 'selected' : '' ?>>Everyone (Public & All Portals)</option>
                <option value="students" <?= $edit_notice['target_audience'] === 'students' ? 'selected' : '' ?>>Students Only</option>
                <option value="teachers" <?= $edit_notice['target_audience'] === 'teachers' ? 'selected' : '' ?>>Faculty / Staff Only</option>
              </select>
            </div>
          </div>
          <div class="mb-3">
            <label class="form-label fw-semibold small">Notice Content *</label>
            <textarea name="content" class="form-control" rows="5" required><?= e($edit_notice['content']) ?></textarea>
          </div>
          <div class="form-check">
            <input class="form-check-input" type="checkbox" name="is_pinned" id="edit_is_pinned" <?= $edit_notice['is_pinned'] ? 'checked' : '' ?>>
            <label class="form-check-label fw-semibold small" for="edit_is_pinned">
              <i class="fas fa-thumbtack text-warning me-1"></i> Pin this notice to top
            </label>
          </div>
        </div>
        <div class="modal-footer bg-light">
          <a href="notices.php" class="btn btn-secondary">Cancel</a>
          <button type="submit" class="btn btn-primary fw-bold" style="background: var(--primary); border: none;">Update Notice</button>
        </div>
      </form>
    </div>
  </div>
</div>
<?php endif; ?>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
