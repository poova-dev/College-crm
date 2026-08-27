<?php
/**
 * College CRM - Academic Department Management (Full CRUD)
 */
$page_title = "Department Management | " . APP_NAME;
$page_heading = "Academic Departments";

require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/sidebar.php';

$pdo = get_db();

// Handle Actions (Create / Update / Delete)
$action = $_POST['action'] ?? $_GET['action'] ?? '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && validate_csrf()) {
    if ($action === 'create') {
        $name        = trim($_POST['name'] ?? '');
        $code        = strtoupper(trim($_POST['code'] ?? ''));
        $hod         = trim($_POST['head_of_department'] ?? '');
        $description = trim($_POST['description'] ?? '');

        if (empty($name) || empty($code)) {
            set_flash('error', 'Department Name and Code are required.');
        } else {
            $check = $pdo->prepare("SELECT id FROM departments WHERE name = ? OR code = ?");
            $check->execute([$name, $code]);
            if ($check->fetch()) {
                set_flash('error', 'A department with this name or code already exists.');
            } else {
                $ins = $pdo->prepare("INSERT INTO departments (name, code, head_of_department, description) VALUES (?, ?, ?, ?)");
                $ins->execute([$name, $code, $hod, $description]);
                set_flash('success', "Department {$name} added successfully!");
                header('Location: departments.php');
                exit;
            }
        }
    } elseif ($action === 'update') {
        $id          = (int)($_POST['dept_id'] ?? 0);
        $name        = trim($_POST['name'] ?? '');
        $code        = strtoupper(trim($_POST['code'] ?? ''));
        $hod         = trim($_POST['head_of_department'] ?? '');
        $description = trim($_POST['description'] ?? '');

        if ($id > 0 && !empty($name) && !empty($code)) {
            $upd = $pdo->prepare("UPDATE departments SET name = ?, code = ?, head_of_department = ?, description = ? WHERE id = ?");
            $upd->execute([$name, $code, $hod, $description, $id]);
            set_flash('success', "Department {$name} updated successfully!");
            header('Location: departments.php');
            exit;
        }
    } elseif ($action === 'delete') {
        $id = (int)($_POST['dept_id'] ?? 0);
        if ($id > 0) {
            $del = $pdo->prepare("DELETE FROM departments WHERE id = ?");
            $del->execute([$id]);
            set_flash('success', "Department and associated records deleted.");
            header('Location: departments.php');
            exit;
        }
    }
}

// Fetch Departments with Live Counts of Students and Teachers
$departments = $pdo->query("
    SELECT d.*, 
           COUNT(DISTINCT s.id) as student_count, 
           COUNT(DISTINCT t.id) as teacher_count 
    FROM departments d 
    LEFT JOIN students s ON s.department_id = d.id 
    LEFT JOIN teachers t ON t.department_id = d.id 
    GROUP BY d.id 
    ORDER BY d.id ASC
")->fetchAll();

// Edit department preload
$edit_id = (int)($_GET['edit'] ?? 0);
$edit_dept = null;
if ($edit_id > 0) {
    $ed = $pdo->prepare("SELECT * FROM departments WHERE id = ?");
    $ed->execute([$edit_id]);
    $edit_dept = $ed->fetch();
}
?>

<main class="dash-main">
  <?php require_once __DIR__ . '/includes/topbar.php'; ?>

  <div class="dash-container">
    <?= render_flash() ?>

    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
      <div>
        <h4 class="fw-bold mb-1" style="color: var(--primary);">Academic Departments</h4>
        <p class="text-muted small mb-0">Active Academic Wings: <strong><?= count($departments) ?></strong></p>
      </div>
      <div>
        <button type="button" class="btn btn-primary fw-bold" data-bs-toggle="modal" data-bs-target="#addDeptModal" style="background: var(--primary); border: none;">
          <i class="fas fa-plus me-1"></i> Add Department
        </button>
      </div>
    </div>

    <!-- Departments Grid / Table -->
    <div class="row g-4 mb-4">
      <?php foreach ($departments as $d): ?>
        <div class="col-md-6 col-xl-4">
          <div class="card-custom h-100 d-flex flex-column p-4">
            <div class="d-flex justify-content-between align-items-center mb-3">
              <span class="badge bg-primary fs-6 px-3 py-1"><?= e($d['code']) ?></span>
              <div class="dropdown">
                <button class="btn btn-light btn-sm border-0" type="button" data-bs-toggle="dropdown">
                  <i class="fas fa-ellipsis-v text-muted"></i>
                </button>
                <ul class="dropdown-menu dropdown-menu-end shadow-sm">
                  <li><a class="dropdown-item small" href="departments.php?edit=<?= $d['id'] ?>"><i class="fas fa-edit me-2 text-primary"></i> Edit</a></li>
                  <li>
                    <form method="POST" action="departments.php" onsubmit="return confirm('Deleting this department will also remove enrolled students. Are you sure?');">
                      <?= csrf_field() ?>
                      <input type="hidden" name="action" value="delete">
                      <input type="hidden" name="dept_id" value="<?= $d['id'] ?>">
                      <button type="submit" class="dropdown-item small text-danger"><i class="fas fa-trash-alt me-2"></i> Delete</button>
                    </form>
                  </li>
                </ul>
              </div>
            </div>

            <h5 class="fw-bold text-dark mb-1"><?= e($d['name']) ?></h5>
            <div class="small text-muted mb-3"><i class="fas fa-user-tie text-primary me-1"></i> HOD: <?= e($d['head_of_department'] ?? 'To be appointed') ?></div>
            <p class="text-muted small flex-grow-1" style="line-height: 1.6;"><?= e($d['description']) ?></p>

            <div class="border-top pt-3 mt-3 d-flex justify-content-between text-muted small">
              <div><i class="fas fa-user-graduate text-primary me-1"></i> <strong><?= $d['student_count'] ?></strong> Students</div>
              <div><i class="fas fa-chalkboard-teacher text-success me-1"></i> <strong><?= $d['teacher_count'] ?></strong> Faculty</div>
            </div>
          </div>
        </div>
      <?php endforeach; ?>
    </div>

  </div>
</main>

<!-- Add Department Modal -->
<div class="modal fade" id="addDeptModal" tabindex="-1" aria-labelledby="addDeptModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content border-0 shadow">
      <form method="POST" action="departments.php">
        <?= csrf_field() ?>
        <input type="hidden" name="action" value="create">
        <div class="modal-header bg-primary text-white">
          <h5 class="modal-title fw-bold" id="addDeptModalLabel"><i class="fas fa-plus me-2"></i>Add Academic Department</h5>
          <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body p-4">
          <div class="mb-3">
            <label class="form-label fw-semibold small">Department Name *</label>
            <input type="text" name="name" class="form-control" placeholder="e.g. Computer Science" required>
          </div>
          <div class="mb-3">
            <label class="form-label fw-semibold small">Department Code *</label>
            <input type="text" name="code" class="form-control" placeholder="e.g. CS" required>
          </div>
          <div class="mb-3">
            <label class="form-label fw-semibold small">Head of Department (HOD)</label>
            <input type="text" name="head_of_department" class="form-control" placeholder="e.g. Dr. Ramesh Kumar">
          </div>
          <div class="mb-3">
            <label class="form-label fw-semibold small">Description</label>
            <textarea name="description" class="form-control" rows="3" placeholder="Brief outline of courses and research focus"></textarea>
          </div>
        </div>
        <div class="modal-footer bg-light">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
          <button type="submit" class="btn btn-primary fw-bold" style="background: var(--primary); border: none;">Save Department</button>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- Edit Department Modal -->
<?php if ($edit_dept): ?>
<div class="modal fade show d-block" id="editDeptModal" tabindex="-1" style="background: rgba(0,0,0,0.5);">
  <div class="modal-dialog">
    <div class="modal-content border-0 shadow">
      <form method="POST" action="departments.php">
        <?= csrf_field() ?>
        <input type="hidden" name="action" value="update">
        <input type="hidden" name="dept_id" value="<?= $edit_dept['id'] ?>">
        <div class="modal-header bg-primary text-white">
          <h5 class="modal-title fw-bold"><i class="fas fa-edit me-2"></i>Edit Department: <?= e($edit_dept['name']) ?></h5>
          <a href="departments.php" class="btn-close btn-close-white"></a>
        </div>
        <div class="modal-body p-4">
          <div class="mb-3">
            <label class="form-label fw-semibold small">Department Name *</label>
            <input type="text" name="name" value="<?= e($edit_dept['name']) ?>" class="form-control" required>
          </div>
          <div class="mb-3">
            <label class="form-label fw-semibold small">Department Code *</label>
            <input type="text" name="code" value="<?= e($edit_dept['code']) ?>" class="form-control" required>
          </div>
          <div class="mb-3">
            <label class="form-label fw-semibold small">Head of Department (HOD)</label>
            <input type="text" name="head_of_department" value="<?= e($edit_dept['head_of_department']) ?>" class="form-control">
          </div>
          <div class="mb-3">
            <label class="form-label fw-semibold small">Description</label>
            <textarea name="description" class="form-control" rows="3"><?= e($edit_dept['description']) ?></textarea>
          </div>
        </div>
        <div class="modal-footer bg-light">
          <a href="departments.php" class="btn btn-secondary">Cancel</a>
          <button type="submit" class="btn btn-primary fw-bold" style="background: var(--primary); border: none;">Update Department</button>
        </div>
      </form>
    </div>
  </div>
</div>
<?php endif; ?>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
