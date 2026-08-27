<?php
/**
 * College CRM - Faculty Notices Board & Circular Publisher
 */
$page_title = "Post & View Notices | " . APP_NAME;
$page_heading = "Faculty Notices & Circulars";

require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/sidebar.php';

$pdo = get_db();
$dept_id = (int)$current_user['department_id'];

// Handle Posting Notice
if ($_SERVER['REQUEST_METHOD'] === 'POST' && validate_csrf()) {
    $title           = trim($_POST['title'] ?? '');
    $content         = trim($_POST['content'] ?? '');
    $category        = trim($_POST['category'] ?? 'Academic');
    $target_audience = trim($_POST['target_audience'] ?? 'students');
    $posted_by       = $current_user['name'] . ' (' . $current_user['department'] . ')';

    if (empty($title) || empty($content)) {
        set_flash('error', 'Notice title and content are required.');
    } else {
        $ins = $pdo->prepare("INSERT INTO notices (department_id, title, content, category, target_audience, is_pinned, posted_by) VALUES (?, ?, ?, ?, ?, 0, ?)");
        $ins->execute([$dept_id, $title, $content, $category, $target_audience, $posted_by]);
        set_flash('success', 'Your department notice has been successfully published!');
        header('Location: notices.php');
        exit;
    }
}

// Fetch Notices (Department-specific + General College notices)
$stmt = $pdo->prepare("
    SELECT * FROM notices 
    WHERE department_id IS NULL OR department_id = ? OR target_audience IN ('all', 'teachers')
    ORDER BY is_pinned DESC, created_at DESC
");
$stmt->execute([$dept_id]);
$notices = $stmt->fetchAll();
?>

<main class="dash-main">
  <?php require_once __DIR__ . '/includes/topbar.php'; ?>

  <div class="dash-container">
    <?= render_flash() ?>

    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
      <div>
        <h4 class="fw-bold mb-1" style="color: var(--primary);">Faculty Circulars & Notices</h4>
        <p class="text-muted small mb-0">Publish announcements for your students or review institutional circulars</p>
      </div>
      <div>
        <button type="button" class="btn btn-primary fw-bold" data-bs-toggle="modal" data-bs-target="#postNoticeModal" style="background: var(--primary); border: none;">
          <i class="fas fa-bullhorn me-1"></i> Post Department Circular
        </button>
      </div>
    </div>

    <!-- Notices Grid -->
    <div class="row g-4">
      <?php if (count($notices) > 0): ?>
        <?php foreach ($notices as $n): ?>
          <?php
            $cat_class = match(strtolower($n['category'])) {
              'exam' => 'exam',
              'event' => 'event',
              'academic' => 'academic',
              default => 'general'
            };
          ?>
          <div class="col-lg-6">
            <div class="card-custom h-100 p-4 d-flex flex-column" style="border-left: 4px solid <?= $n['department_id'] == $dept_id ? '#0284c7' : '#f59e0b' ?> !important;">
              <div class="d-flex justify-content-between align-items-center mb-2">
                <span class="notice-tag <?= $cat_class ?>"><?= e($n['category']) ?></span>
                <span class="badge bg-light text-dark border">
                  <i class="fas fa-users me-1"></i> Audience: <?= ucfirst(e($n['target_audience'])) ?>
                </span>
              </div>
              <h5 class="fw-bold text-dark mb-2"><?= e($n['title']) ?></h5>
              <p class="text-muted small flex-grow-1" style="line-height: 1.6;"><?= nl2br(e($n['content'])) ?></p>
              
              <div class="border-top pt-3 mt-3 d-flex justify-content-between align-items-center text-muted small">
                <div><i class="fas fa-user-edit text-primary me-1"></i> <?= e($n['posted_by']) ?></div>
                <div><i class="far fa-calendar-alt text-warning me-1"></i> <?= date('d M Y, h:i A', strtotime($n['created_at'])) ?></div>
              </div>
            </div>
          </div>
        <?php endforeach; ?>
      <?php else: ?>
        <div class="col-12 text-center py-5 text-muted">
          <i class="fas fa-bullhorn fs-2 mb-2 d-block"></i>
          No circulars currently posted.
        </div>
      <?php endif; ?>
    </div>

  </div>
</main>

<!-- Post Notice Modal -->
<div class="modal fade" id="postNoticeModal" tabindex="-1" aria-labelledby="postNoticeModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content border-0 shadow">
      <form method="POST" action="notices.php">
        <?= csrf_field() ?>
        <div class="modal-header bg-primary text-white">
          <h5 class="modal-title fw-bold" id="postNoticeModalLabel"><i class="fas fa-bullhorn me-2"></i>Post Circular for Students</h5>
          <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body p-4">
          <div class="mb-3">
            <label class="form-label fw-semibold small">Circular Title *</label>
            <input type="text" name="title" class="form-control" placeholder="e.g. Special Practical Class & Lab Submission" required>
          </div>
          <div class="row g-3 mb-3">
            <div class="col-md-6">
              <label class="form-label fw-semibold small">Category *</label>
              <select name="category" class="form-select" required>
                <option value="Academic">Academic Notice</option>
                <option value="Exam">Internal / Exam Notice</option>
                <option value="Event">Department Event / Seminar</option>
                <option value="General">General Announcement</option>
              </select>
            </div>
            <div class="col-md-6">
              <label class="form-label fw-semibold small">Target Audience *</label>
              <select name="target_audience" class="form-select" required>
                <option value="students">Department Students</option>
                <option value="all">Everyone</option>
              </select>
            </div>
          </div>
          <div class="mb-3">
            <label class="form-label fw-semibold small">Notice Content / Instructions *</label>
            <textarea name="content" class="form-control" rows="5" placeholder="Detailed circular text for students..." required></textarea>
          </div>
        </div>
        <div class="modal-footer bg-light">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
          <button type="submit" class="btn btn-primary fw-bold" style="background: var(--primary); border: none;">Publish Circular</button>
        </div>
      </form>
    </div>
  </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
