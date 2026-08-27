<?php
/**
 * College CRM - Student Notices & Circulars
 */
$page_title = "Student Notices | " . APP_NAME;
$page_heading = "Notices & Announcements";

require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/sidebar.php';

$pdo = get_db();
$dept_id = (int)$current_user['department_id'];

$category = trim($_GET['category'] ?? '');
$search   = trim($_GET['search'] ?? '');

$sql = "SELECT * FROM notices WHERE target_audience IN ('all', 'students') AND (department_id IS NULL OR department_id = :dept)";
$params = [':dept' => $dept_id];

if (!empty($category)) {
    $sql .= " AND category = :category";
    $params[':category'] = $category;
}
if (!empty($search)) {
    $sql .= " AND (title LIKE :s1 OR content LIKE :s2 OR posted_by LIKE :s3)";
    $params[':s1'] = "%{$search}%";
    $params[':s2'] = "%{$search}%";
    $params[':s3'] = "%{$search}%";
}

$sql .= " ORDER BY is_pinned DESC, created_at DESC";
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$notices = $stmt->fetchAll();
?>

<main class="dash-main">
  <?php require_once __DIR__ . '/includes/topbar.php'; ?>

  <div class="dash-container">
    <?= render_flash() ?>

    <div class="mb-4">
      <h4 class="fw-bold mb-1" style="color: var(--primary);">Campus Notices & Circulars</h4>
      <p class="text-muted small mb-0">Official institutional, examination, fee, and academic announcements</p>
    </div>

    <!-- Filter Card -->
    <div class="card-custom mb-4 p-3">
      <form method="GET" action="notices.php" class="row g-2 align-items-center">
        <div class="col-md-6">
          <div class="input-group">
            <span class="input-group-text bg-white border-end-0 text-muted"><i class="fas fa-search"></i></span>
            <input type="text" name="search" value="<?= e($search) ?>" class="form-control border-start-0" placeholder="Search notices by keyword...">
          </div>
        </div>
        <div class="col-md-4">
          <select name="category" class="form-select" onchange="this.form.submit()">
            <option value="">-- All Categories --</option>
            <option value="General" <?= $category === 'General' ? 'selected' : '' ?>>General</option>
            <option value="Academic" <?= $category === 'Academic' ? 'selected' : '' ?>>Academic</option>
            <option value="Exam" <?= $category === 'Exam' ? 'selected' : '' ?>>Examinations</option>
            <option value="Event" <?= $category === 'Event' ? 'selected' : '' ?>>Events & Fests</option>
            <option value="Holiday" <?= $category === 'Holiday' ? 'selected' : '' ?>>Holidays</option>
            <option value="Fee" <?= $category === 'Fee' ? 'selected' : '' ?>>Fee & Dues</option>
          </select>
        </div>
        <div class="col-md-2 d-flex gap-2">
          <button type="submit" class="btn btn-primary flex-grow-1" style="background: var(--primary); border: none;">Filter</button>
          <?php if (!empty($search) || !empty($category)): ?>
            <a href="notices.php" class="btn btn-outline-secondary" title="Reset Filters"><i class="fas fa-undo"></i></a>
          <?php endif; ?>
        </div>
      </form>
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
            <div class="card-custom h-100 p-4 d-flex flex-column" style="border-left: 4px solid <?= $n['is_pinned'] ? 'var(--accent)' : 'var(--primary)' ?> !important;">
              <div class="d-flex justify-content-between align-items-center mb-2">
                <span class="notice-tag <?= $cat_class ?>"><?= e($n['category']) ?></span>
                <?php if ($n['is_pinned']): ?>
                  <span class="badge bg-warning text-dark"><i class="fas fa-thumbtack me-1"></i> Pinned</span>
                <?php endif; ?>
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
          No notices found.
        </div>
      <?php endif; ?>
    </div>

  </div>
</main>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
