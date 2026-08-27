<?php
/**
 * College CRM - Student Library Catalog Search
 */
$page_title = "Library Catalog | " . APP_NAME;
$page_heading = "Central Library Catalog";

require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/sidebar.php';

$pdo = get_db();

$search   = trim($_GET['search'] ?? '');
$category = trim($_GET['category'] ?? '');

$sql = "SELECT b.*, d.name as dept_name FROM books b LEFT JOIN departments d ON b.department_id = d.id WHERE 1=1";
$params = [];

if (!empty($search)) {
    $sql .= " AND (b.title LIKE :s1 OR b.author LIKE :s2 OR b.isbn LIKE :s3)";
    $params[':s1'] = "%{$search}%";
    $params[':s2'] = "%{$search}%";
    $params[':s3'] = "%{$search}%";
}
if (!empty($category)) {
    $sql .= " AND b.category = :category";
    $params[':category'] = $category;
}

$sql .= " ORDER BY b.title ASC";
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$books = $stmt->fetchAll();

$categories = $pdo->query("SELECT DISTINCT category FROM books ORDER BY category ASC")->fetchAll(PDO::FETCH_COLUMN);
?>

<main class="dash-main">
  <?php require_once __DIR__ . '/includes/topbar.php'; ?>

  <div class="dash-container">
    <?= render_flash() ?>

    <div class="mb-4">
      <h4 class="fw-bold mb-1" style="color: var(--primary);">Search Library Books & Availability</h4>
      <p class="text-muted small mb-0">Check available copies and shelf locations across the central library collection</p>
    </div>

    <!-- Search & Filter Card -->
    <div class="card-custom mb-4 p-3">
      <form method="GET" action="library.php" class="row g-2 align-items-center">
        <div class="col-md-6">
          <div class="input-group">
            <span class="input-group-text bg-white border-end-0 text-muted"><i class="fas fa-search"></i></span>
            <input type="text" name="search" value="<?= e($search) ?>" class="form-control border-start-0" placeholder="Search book title, author, or ISBN...">
          </div>
        </div>
        <div class="col-md-4">
          <select name="category" class="form-select" onchange="this.form.submit()">
            <option value="">-- All Categories --</option>
            <?php foreach ($categories as $cat): ?>
              <option value="<?= e($cat) ?>" <?= $category === $cat ? 'selected' : '' ?>><?= e($cat) ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="col-md-2 d-flex gap-2">
          <button type="submit" class="btn btn-primary flex-grow-1" style="background: var(--primary); border: none;">Search</button>
          <?php if (!empty($search) || !empty($category)): ?>
            <a href="library.php" class="btn btn-outline-secondary" title="Reset Filters"><i class="fas fa-undo"></i></a>
          <?php endif; ?>
        </div>
      </form>
    </div>

    <!-- Books Table -->
    <div class="card-custom">
      <div class="table-responsive">
        <table class="table-custom">
          <thead>
            <tr>
              <th>#</th>
              <th>Book Title & Subject</th>
              <th>Author(s)</th>
              <th>Category</th>
              <th>ISBN</th>
              <th>Shelf Location</th>
              <th>Availability</th>
            </tr>
          </thead>
          <tbody>
            <?php if (count($books) > 0): ?>
              <?php $i = 1; foreach ($books as $b): ?>
                <tr>
                  <td class="text-muted fw-bold"><?= $i++ ?></td>
                  <td>
                    <div class="fw-bold text-dark"><?= e($b['title']) ?></div>
                    <?php if (!empty($b['dept_name'])): ?>
                      <span class="badge bg-primary-subtle text-primary small"><?= e($b['dept_name']) ?></span>
                    <?php endif; ?>
                  </td>
                  <td><i class="fas fa-feather-alt text-muted me-1"></i><?= e($b['author']) ?></td>
                  <td><span class="badge bg-secondary-subtle text-secondary"><?= e($b['category']) ?></span></td>
                  <td><code><?= e($b['isbn'] ?? 'N/A') ?></code></td>
                  <td><span class="badge bg-light text-dark border"><?= e($b['shelf_location']) ?></span></td>
                  <td>
                    <?php if ($b['available_copies'] > 0): ?>
                      <span class="badge-soft-success">
                        <i class="fas fa-check-circle me-1"></i> <?= $b['available_copies'] ?> / <?= $b['total_copies'] ?> Available
                      </span>
                    <?php else: ?>
                      <span class="badge-soft-danger">
                        <i class="fas fa-times-circle me-1"></i> Issued Out
                      </span>
                    <?php endif; ?>
                  </td>
                </tr>
              <?php endforeach; ?>
            <?php else: ?>
              <tr>
                <td colspan="7" class="text-center py-5 text-muted">No books found matching your query.</td>
              </tr>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>

  </div>
</main>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
