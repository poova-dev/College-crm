<?php
/**
 * College CRM - Official Public Circulars & Notice Board
 */
$page_title = "Official Notices & Circulars | " . COLLEGE_NAME;
require_once __DIR__ . '/includes/header.php';

$pdo = get_db();

$category = trim($_GET['category'] ?? '');
$search   = trim($_GET['search'] ?? '');

$sql = "SELECT n.*, d.name as dept_name FROM notices n LEFT JOIN departments d ON n.department_id = d.id WHERE n.target_audience IN ('all', 'students')";
$params = [];

if (!empty($category) && in_array($category, ['General', 'Academic', 'Exam', 'Event', 'Holiday', 'Fee'])) {
    $sql .= " AND n.category = :category";
    $params[':category'] = $category;
}

if (!empty($search)) {
    $sql .= " AND (n.title LIKE :s1 OR n.content LIKE :s2 OR n.posted_by LIKE :s3)";
    $params[':s1'] = "%{$search}%";
    $params[':s2'] = "%{$search}%";
    $params[':s3'] = "%{$search}%";
}

$sql .= " ORDER BY n.is_pinned DESC, n.created_at DESC";
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$notices = $stmt->fetchAll();
?>

<div class="py-5 bg-light min-vh-100">
  <div class="container">
    
    <!-- Page Header -->
    <div class="text-center mb-5">
      <span class="section-subtitle">Information & Notifications</span>
      <h1 class="fw-bold" style="color: var(--primary);">Official College Notices</h1>
      <p class="text-muted max-w-600 mx-auto" style="max-width: 600px;">
        Stay updated with the latest circulars, semester exam timetables, event announcements, and administrative news.
      </p>
    </div>

    <!-- Filter & Search Bar -->
    <div class="card border-0 shadow-sm rounded-4 p-3 mb-4">
      <form method="GET" action="notices.php" class="row g-3 align-items-center">
        <div class="col-md-6 col-lg-5">
          <div class="input-group">
            <span class="input-group-text bg-white border-end-0 text-muted"><i class="fas fa-search"></i></span>
            <input type="text" name="search" value="<?= e($search) ?>" class="form-control border-start-0" placeholder="Search notices by keyword or author...">
          </div>
        </div>
        <div class="col-md-4 col-lg-4">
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
        <div class="col-md-2 col-lg-3 d-flex gap-2">
          <button type="submit" class="btn btn-primary fw-semibold flex-grow-1" style="background: var(--primary); border: none;">
            Filter
          </button>
          <?php if (!empty($search) || !empty($category)): ?>
            <a href="notices.php" class="btn btn-outline-secondary" title="Reset Filters">
              <i class="fas fa-undo"></i>
            </a>
          <?php endif; ?>
        </div>
      </form>
    </div>

    <!-- Notices Listing -->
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
            $date_obj = new DateTime($n['created_at']);
          ?>
          <div class="col-lg-6">
            <div class="card h-100 border-0 shadow-sm rounded-4 p-4 d-flex flex-column" style="border-left: 5px solid <?= $n['is_pinned'] ? 'var(--accent)' : 'var(--primary-light)' ?> !important;">
              <div class="d-flex justify-content-between align-items-center mb-2">
                <span class="notice-tag <?= $cat_class ?>"><?= e($n['category']) ?></span>
                <?php if ($n['is_pinned']): ?>
                  <span class="badge bg-warning text-dark"><i class="fas fa-thumbtack me-1"></i> Pinned</span>
                <?php endif; ?>
              </div>
              
              <h5 class="fw-bold mb-2" style="color: var(--primary);"><?= e($n['title']) ?></h5>
              <p class="text-muted flex-grow-1" style="font-size: 0.92rem; line-height: 1.6;">
                <?= nl2br(e($n['content'])) ?>
              </p>

              <div class="border-top pt-3 mt-3 d-flex justify-content-between align-items-center text-muted small">
                <div><i class="fas fa-user-shield me-1"></i> <?= e($n['posted_by']) ?></div>
                <div><i class="far fa-calendar-alt me-1"></i> <?= $date_obj->format('d M Y, h:i A') ?></div>
              </div>
            </div>
          </div>
        <?php endforeach; ?>
      <?php else: ?>
        <div class="col-12">
          <div class="card border-0 shadow-sm rounded-4 p-5 text-center">
            <div class="fs-1 text-muted mb-3"><i class="fas fa-bullhorn"></i></div>
            <h5 class="fw-bold text-secondary">No Notices Found</h5>
            <p class="text-muted">No circulars matched your current filter criteria.</p>
            <div class="mt-2">
              <a href="notices.php" class="btn btn-outline-primary btn-sm">Clear Search Filter</a>
            </div>
          </div>
        </div>
      <?php endif; ?>
    </div>

  </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
