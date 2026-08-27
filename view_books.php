<?php
/**
 * College CRM - Central Library Book Catalog
 */
$page_title = "Central Library Book Catalog | " . COLLEGE_NAME;
require_once __DIR__ . '/includes/header.php';

$pdo = get_db();

$search   = trim($_GET['search'] ?? '');
$category = trim($_GET['category'] ?? '');

$sql = "SELECT b.*, d.name as dept_name FROM books b LEFT JOIN departments d ON b.department_id = d.id WHERE 1=1";
$params = [];

if (!empty($search)) {
    $sql .= " AND (b.title LIKE :s1 OR b.author LIKE :s2 OR b.isbn LIKE :s3 OR b.category LIKE :s4)";
    $params[':s1'] = "%{$search}%";
    $params[':s2'] = "%{$search}%";
    $params[':s3'] = "%{$search}%";
    $params[':s4'] = "%{$search}%";
}

if (!empty($category)) {
    $sql .= " AND b.category = :category";
    $params[':category'] = $category;
}

$sql .= " ORDER BY b.title ASC";
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$books = $stmt->fetchAll();

// Get unique categories for filter
$cat_stmt = $pdo->query("SELECT DISTINCT category FROM books ORDER BY category ASC");
$categories = $cat_stmt->fetchAll(PDO::FETCH_COLUMN);
?>

<div class="py-5 bg-light min-vh-100">
  <div class="container">
    
    <!-- Page Header -->
    <div class="text-center mb-5">
      <span class="section-subtitle">Academic Resources</span>
      <h1 class="fw-bold" style="color: var(--primary);">Central Library Book Catalog</h1>
      <p class="text-muted max-w-600 mx-auto" style="max-width: 600px;">
        Browse through our comprehensive collection of textbooks, reference works, research monographs, and literary classics.
      </p>
    </div>

    <!-- Search & Filter Card -->
    <div class="card border-0 shadow-sm rounded-4 p-4 mb-4">
      <form method="GET" action="view_books.php" class="row g-3 align-items-center">
        <div class="col-md-6 col-lg-5">
          <div class="input-group">
            <span class="input-group-text bg-white border-end-0 text-muted"><i class="fas fa-search"></i></span>
            <input type="text" name="search" value="<?= e($search) ?>" class="form-control border-start-0" placeholder="Search by Book Title, Author, ISBN...">
          </div>
        </div>
        <div class="col-md-4 col-lg-4">
          <select name="category" class="form-select" onchange="this.form.submit()">
            <option value="">-- All Categories --</option>
            <?php foreach ($categories as $cat): ?>
              <option value="<?= e($cat) ?>" <?= $category === $cat ? 'selected' : '' ?>><?= e($cat) ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="col-md-2 col-lg-3 d-flex gap-2">
          <button type="submit" class="btn btn-primary fw-semibold flex-grow-1" style="background: var(--primary); border: none;">
            Search
          </button>
          <?php if (!empty($search) || !empty($category)): ?>
            <a href="view_books.php" class="btn btn-outline-secondary" title="Reset Search">
              <i class="fas fa-undo"></i>
            </a>
          <?php endif; ?>
        </div>
      </form>
    </div>

    <!-- Books Table / Grid -->
    <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
      <div class="card-header bg-white border-bottom p-3 d-flex justify-content-between align-items-center">
        <h5 class="fw-bold mb-0 text-primary"><i class="fas fa-book me-2"></i>Available Books (<?= count($books) ?>)</h5>
        <span class="small text-muted">Central Reference & Circulation Section</span>
      </div>

      <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
          <thead class="table-light">
            <tr>
              <th class="ps-4">#</th>
              <th>Book Details</th>
              <th>Author(s)</th>
              <th>Category</th>
              <th>ISBN</th>
              <th>Shelf Location</th>
              <th class="text-center pe-4">Availability</th>
            </tr>
          </thead>
          <tbody>
            <?php if (count($books) > 0): ?>
              <?php $i = 1; foreach ($books as $b): ?>
                <tr>
                  <td class="ps-4 text-muted fw-bold"><?= $i++ ?></td>
                  <td>
                    <div class="fw-bold text-dark"><?= e($b['title']) ?></div>
                    <?php if (!empty($b['dept_name'])): ?>
                      <span class="badge bg-primary-subtle text-primary small"><?= e($b['dept_name']) ?></span>
                    <?php endif; ?>
                  </td>
                  <td><i class="fas fa-feather-alt text-muted me-1"></i> <?= e($b['author']) ?></td>
                  <td><span class="badge bg-secondary-subtle text-secondary fw-semibold"><?= e($b['category']) ?></span></td>
                  <td><code><?= e($b['isbn'] ?? 'N/A') ?></code></td>
                  <td><span class="badge bg-light text-dark border"><?= e($b['shelf_location'] ?? 'General') ?></span></td>
                  <td class="text-center pe-4">
                    <?php if ($b['available_copies'] > 0): ?>
                      <span class="badge-soft-success d-inline-block">
                        <i class="fas fa-check-circle me-1"></i> <?= $b['available_copies'] ?> / <?= $b['total_copies'] ?> Copies
                      </span>
                    <?php else: ?>
                      <span class="badge-soft-danger d-inline-block">
                        <i class="fas fa-times-circle me-1"></i> Issued Out
                      </span>
                    <?php endif; ?>
                  </td>
                </tr>
              <?php endforeach; ?>
            <?php else: ?>
              <tr>
                <td colspan="7" class="text-center py-5 text-muted">
                  <div class="fs-1 mb-2"><i class="fas fa-book-open"></i></div>
                  <p class="mb-0 fw-semibold">No library books matched your search criteria.</p>
                </td>
              </tr>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>

  </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
