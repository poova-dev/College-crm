<?php
/**
 * College CRM - Library Management (Admin Full CRUD)
 */
$page_title = "Library Catalog Management | " . APP_NAME;
$page_heading = "Library Book Inventory";

require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/sidebar.php';

$pdo = get_db();

// Handle Actions (Create / Update / Delete)
$action = $_POST['action'] ?? $_GET['action'] ?? '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && validate_csrf()) {
    if ($action === 'create') {
        $title            = trim($_POST['title'] ?? '');
        $author           = trim($_POST['author'] ?? '');
        $category         = trim($_POST['category'] ?? 'General');
        $isbn             = trim($_POST['isbn'] ?? '');
        $total_copies     = (int)($_POST['total_copies'] ?? 5);
        $available_copies = (int)($_POST['available_copies'] ?? $total_copies);
        $shelf_location   = trim($_POST['shelf_location'] ?? 'Rack A-1');

        if (empty($title) || empty($author)) {
            set_flash('error', 'Book Title and Author are required.');
        } else {
            $ins = $pdo->prepare("INSERT INTO books (title, author, category, isbn, total_copies, available_copies, shelf_location) VALUES (?, ?, ?, ?, ?, ?, ?)");
            $ins->execute([$title, $author, $category, $isbn, $total_copies, $available_copies, $shelf_location]);
            set_flash('success', "Book '{$title}' added to library catalog!");
            header('Location: library.php');
            exit;
        }
    } elseif ($action === 'update') {
        $id               = (int)($_POST['book_id'] ?? 0);
        $title            = trim($_POST['title'] ?? '');
        $author           = trim($_POST['author'] ?? '');
        $category         = trim($_POST['category'] ?? 'General');
        $isbn             = trim($_POST['isbn'] ?? '');
        $total_copies     = (int)($_POST['total_copies'] ?? 5);
        $available_copies = (int)($_POST['available_copies'] ?? 5);
        $shelf_location   = trim($_POST['shelf_location'] ?? 'Rack A-1');

        if ($id > 0 && !empty($title) && !empty($author)) {
            $upd = $pdo->prepare("UPDATE books SET title = ?, author = ?, category = ?, isbn = ?, total_copies = ?, available_copies = ?, shelf_location = ? WHERE id = ?");
            $upd->execute([$title, $author, $category, $isbn, $total_copies, $available_copies, $shelf_location, $id]);
            set_flash('success', "Book '{$title}' updated successfully!");
            header('Location: library.php');
            exit;
        }
    } elseif ($action === 'delete') {
        $id = (int)($_POST['book_id'] ?? 0);
        if ($id > 0) {
            $pdo->prepare("DELETE FROM books WHERE id = ?")->execute([$id]);
            set_flash('success', "Book removed from library catalog.");
            header('Location: library.php');
            exit;
        }
    }
}

// Search & Filter
$search   = trim($_GET['search'] ?? '');
$category = trim($_GET['category'] ?? '');

$sql = "SELECT * FROM books WHERE 1=1";
$params = [];

if (!empty($search)) {
    $sql .= " AND (title LIKE :s1 OR author LIKE :s2 OR isbn LIKE :s3)";
    $params[':s1'] = "%{$search}%";
    $params[':s2'] = "%{$search}%";
    $params[':s3'] = "%{$search}%";
}
if (!empty($category)) {
    $sql .= " AND category = :category";
    $params[':category'] = $category;
}

$sql .= " ORDER BY title ASC";
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$books = $stmt->fetchAll();

// Categories for filter
$categories = $pdo->query("SELECT DISTINCT category FROM books ORDER BY category ASC")->fetchAll(PDO::FETCH_COLUMN);

// Edit Modal Preload
$edit_id = (int)($_GET['edit'] ?? 0);
$edit_book = null;
if ($edit_id > 0) {
    $eb = $pdo->prepare("SELECT * FROM books WHERE id = ?");
    $eb->execute([$edit_id]);
    $edit_book = $eb->fetch();
}
?>

<main class="dash-main">
  <?php require_once __DIR__ . '/includes/topbar.php'; ?>

  <div class="dash-container">
    <?= render_flash() ?>

    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
      <div>
        <h4 class="fw-bold mb-1" style="color: var(--primary);">Library Book Inventory</h4>
        <p class="text-muted small mb-0">Total Book Titles: <strong><?= count($books) ?></strong></p>
      </div>
      <div>
        <button type="button" class="btn btn-primary fw-bold" data-bs-toggle="modal" data-bs-target="#addBookModal" style="background: var(--primary); border: none;">
          <i class="fas fa-plus me-1"></i> Add New Book Title
        </button>
      </div>
    </div>

    <!-- Filter Bar -->
    <div class="card-custom mb-4 p-3">
      <form method="GET" action="library.php" class="row g-2 align-items-center">
        <div class="col-md-5">
          <div class="input-group">
            <span class="input-group-text bg-white border-end-0 text-muted"><i class="fas fa-search"></i></span>
            <input type="text" name="search" value="<?= e($search) ?>" class="form-control border-start-0" placeholder="Search by title, author, ISBN...">
          </div>
        </div>
        <div class="col-md-4">
          <select name="category" class="form-select" onchange="this.form.submit()">
            <option value="">-- All Book Categories --</option>
            <?php foreach ($categories as $cat): ?>
              <option value="<?= e($cat) ?>" <?= $category === $cat ? 'selected' : '' ?>><?= e($cat) ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="col-md-3 d-flex gap-2">
          <button type="submit" class="btn btn-primary flex-grow-1" style="background: var(--primary); border: none;">Filter</button>
          <?php if (!empty($search) || !empty($category)): ?>
            <a href="library.php" class="btn btn-outline-secondary" title="Reset Filters"><i class="fas fa-undo"></i></a>
          <?php endif; ?>
        </div>
      </form>
    </div>

    <!-- Book Inventory Table -->
    <div class="card-custom">
      <div class="table-responsive">
        <table class="table-custom">
          <thead>
            <tr>
              <th>#</th>
              <th>Book Title</th>
              <th>Author(s)</th>
              <th>Category</th>
              <th>ISBN</th>
              <th>Shelf Location</th>
              <th>Stock Status</th>
              <th class="text-end">Actions</th>
            </tr>
          </thead>
          <tbody>
            <?php if (count($books) > 0): ?>
              <?php $i = 1; foreach ($books as $b): ?>
                <tr>
                  <td class="text-muted fw-bold"><?= $i++ ?></td>
                  <td>
                    <div class="fw-bold text-dark"><?= e($b['title']) ?></div>
                  </td>
                  <td><i class="fas fa-feather-alt text-muted me-1"></i><?= e($b['author']) ?></td>
                  <td><span class="badge bg-secondary-subtle text-secondary fw-semibold"><?= e($b['category']) ?></span></td>
                  <td><code><?= e($b['isbn'] ?? 'N/A') ?></code></td>
                  <td><span class="badge bg-light text-dark border"><?= e($b['shelf_location']) ?></span></td>
                  <td>
                    <?php if ($b['available_copies'] > 0): ?>
                      <span class="badge-soft-success">
                        <i class="fas fa-check-circle me-1"></i> <?= $b['available_copies'] ?> / <?= $b['total_copies'] ?> Available
                      </span>
                    <?php else: ?>
                      <span class="badge-soft-danger">
                        <i class="fas fa-times-circle me-1"></i> 0 Copies Available
                      </span>
                    <?php endif; ?>
                  </td>
                  <td class="text-end">
                    <div class="d-inline-flex gap-1">
                      <a href="library.php?edit=<?= $b['id'] ?>" class="btn btn-sm btn-light border" title="Edit Book">
                        <i class="fas fa-edit text-primary"></i>
                      </a>
                      <form method="POST" action="library.php" class="d-inline" onsubmit="return confirm('Remove this book from library catalog?');">
                        <?= csrf_field() ?>
                        <input type="hidden" name="action" value="delete">
                        <input type="hidden" name="book_id" value="<?= $b['id'] ?>">
                        <button type="submit" class="btn btn-sm btn-light border text-danger" title="Delete Book">
                          <i class="fas fa-trash-alt"></i>
                        </button>
                      </form>
                    </div>
                  </td>
                </tr>
              <?php endforeach; ?>
            <?php else: ?>
              <tr>
                <td colspan="8" class="text-center py-5 text-muted">No library books found matching filter criteria.</td>
              </tr>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>

  </div>
</main>

<!-- Add Book Modal -->
<div class="modal fade" id="addBookModal" tabindex="-1" aria-labelledby="addBookModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content border-0 shadow">
      <form method="POST" action="library.php">
        <?= csrf_field() ?>
        <input type="hidden" name="action" value="create">
        <div class="modal-header bg-primary text-white">
          <h5 class="modal-title fw-bold" id="addBookModalLabel"><i class="fas fa-book me-2"></i>Add Library Book</h5>
          <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body p-4">
          <div class="mb-3">
            <label class="form-label fw-semibold small">Book Title *</label>
            <input type="text" name="title" class="form-control" placeholder="e.g. Introduction to Algorithms" required>
          </div>
          <div class="mb-3">
            <label class="form-label fw-semibold small">Author(s) *</label>
            <input type="text" name="author" class="form-control" placeholder="e.g. Thomas H. Cormen" required>
          </div>
          <div class="row g-2 mb-3">
            <div class="col-md-6">
              <label class="form-label fw-semibold small">Category *</label>
              <input type="text" name="category" class="form-control" placeholder="e.g. Computer Science" required>
            </div>
            <div class="col-md-6">
              <label class="form-label fw-semibold small">ISBN Number</label>
              <input type="text" name="isbn" class="form-control" placeholder="e.g. 9780262033848">
            </div>
          </div>
          <div class="row g-2 mb-3">
            <div class="col-md-6">
              <label class="form-label fw-semibold small">Total Copies *</label>
              <input type="number" name="total_copies" value="5" min="1" class="form-control" required>
            </div>
            <div class="col-md-6">
              <label class="form-label fw-semibold small">Available Copies *</label>
              <input type="number" name="available_copies" value="5" min="0" class="form-control" required>
            </div>
          </div>
          <div class="mb-3">
            <label class="form-label fw-semibold small">Shelf / Rack Location</label>
            <input type="text" name="shelf_location" class="form-control" value="Rack CS-01">
          </div>
        </div>
        <div class="modal-footer bg-light">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
          <button type="submit" class="btn btn-primary fw-bold" style="background: var(--primary); border: none;">Save Book</button>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- Edit Book Modal -->
<?php if ($edit_book): ?>
<div class="modal fade show d-block" id="editBookModal" tabindex="-1" style="background: rgba(0,0,0,0.5);">
  <div class="modal-dialog">
    <div class="modal-content border-0 shadow">
      <form method="POST" action="library.php">
        <?= csrf_field() ?>
        <input type="hidden" name="action" value="update">
        <input type="hidden" name="book_id" value="<?= $edit_book['id'] ?>">
        <div class="modal-header bg-primary text-white">
          <h5 class="modal-title fw-bold"><i class="fas fa-edit me-2"></i>Edit Book: <?= e($edit_book['title']) ?></h5>
          <a href="library.php" class="btn-close btn-close-white"></a>
        </div>
        <div class="modal-body p-4">
          <div class="mb-3">
            <label class="form-label fw-semibold small">Book Title *</label>
            <input type="text" name="title" value="<?= e($edit_book['title']) ?>" class="form-control" required>
          </div>
          <div class="mb-3">
            <label class="form-label fw-semibold small">Author(s) *</label>
            <input type="text" name="author" value="<?= e($edit_book['author']) ?>" class="form-control" required>
          </div>
          <div class="row g-2 mb-3">
            <div class="col-md-6">
              <label class="form-label fw-semibold small">Category *</label>
              <input type="text" name="category" value="<?= e($edit_book['category']) ?>" class="form-control" required>
            </div>
            <div class="col-md-6">
              <label class="form-label fw-semibold small">ISBN Number</label>
              <input type="text" name="isbn" value="<?= e($edit_book['isbn']) ?>" class="form-control">
            </div>
          </div>
          <div class="row g-2 mb-3">
            <div class="col-md-6">
              <label class="form-label fw-semibold small">Total Copies *</label>
              <input type="number" name="total_copies" value="<?= $edit_book['total_copies'] ?>" min="1" class="form-control" required>
            </div>
            <div class="col-md-6">
              <label class="form-label fw-semibold small">Available Copies *</label>
              <input type="number" name="available_copies" value="<?= $edit_book['available_copies'] ?>" min="0" class="form-control" required>
            </div>
          </div>
          <div class="mb-3">
            <label class="form-label fw-semibold small">Shelf / Rack Location</label>
            <input type="text" name="shelf_location" value="<?= e($edit_book['shelf_location']) ?>" class="form-control">
          </div>
        </div>
        <div class="modal-footer bg-light">
          <a href="library.php" class="btn btn-secondary">Cancel</a>
          <button type="submit" class="btn btn-primary fw-bold" style="background: var(--primary); border: none;">Update Book</button>
        </div>
      </form>
    </div>
  </div>
</div>
<?php endif; ?>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
