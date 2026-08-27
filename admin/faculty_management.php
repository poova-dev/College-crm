<?php
/**
 * College CRM - Faculty (Teacher) Management (Full CRUD)
 */
$page_title = "Faculty Management | " . APP_NAME;
$page_heading = "Faculty & Teacher Management";

require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/sidebar.php';

$pdo = get_db();

// Handle Actions (Create / Update / Delete)
$action = $_POST['action'] ?? $_GET['action'] ?? '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && validate_csrf()) {
    if ($action === 'create') {
        $name             = trim($_POST['name'] ?? '');
        $department_id    = (int)($_POST['department_id'] ?? 0);
        $email            = strtolower(trim($_POST['email'] ?? ''));
        $phone            = trim($_POST['phone'] ?? '');
        $gender           = trim($_POST['gender'] ?? 'Male');
        $designation      = trim($_POST['designation'] ?? 'Assistant Professor');
        $qualification    = trim($_POST['qualification'] ?? 'M.Sc., M.Phil., Ph.D');
        $subject_assigned = trim($_POST['subject_assigned'] ?? '');
        $joining_date     = trim($_POST['joining_date'] ?? date('Y-m-d'));
        $password_plain   = trim($_POST['password'] ?? 'Teacher@123');

        if (empty($name) || empty($email) || empty($phone) || empty($department_id)) {
            set_flash('error', 'All fields marked with * are required.');
        } else {
            $check = $pdo->prepare("SELECT id FROM teachers WHERE email = ?");
            $check->execute([$email]);
            if ($check->fetch()) {
                set_flash('error', 'Faculty with this email already exists.');
            } else {
                $hash = password_hash($password_plain, PASSWORD_BCRYPT);
                $ins = $pdo->prepare("INSERT INTO teachers (department_id, name, email, phone, gender, designation, qualification, subject_assigned, joining_date, password) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
                $ins->execute([$department_id, $name, $email, $phone, $gender, $designation, $qualification, $subject_assigned, $joining_date, $hash]);
                set_flash('success', "Faculty member {$name} added successfully!");
                header('Location: faculty_management.php');
                exit;
            }
        }
    } elseif ($action === 'update') {
        $id               = (int)($_POST['teacher_id'] ?? 0);
        $name             = trim($_POST['name'] ?? '');
        $department_id    = (int)($_POST['department_id'] ?? 0);
        $email            = strtolower(trim($_POST['email'] ?? ''));
        $phone            = trim($_POST['phone'] ?? '');
        $gender           = trim($_POST['gender'] ?? 'Male');
        $designation      = trim($_POST['designation'] ?? 'Assistant Professor');
        $qualification    = trim($_POST['qualification'] ?? 'Ph.D');
        $subject_assigned = trim($_POST['subject_assigned'] ?? '');
        $password_plain   = trim($_POST['password'] ?? '');

        if ($id > 0 && !empty($name) && !empty($email)) {
            if (!empty($password_plain)) {
                $hash = password_hash($password_plain, PASSWORD_BCRYPT);
                $upd = $pdo->prepare("UPDATE teachers SET department_id = ?, name = ?, email = ?, phone = ?, gender = ?, designation = ?, qualification = ?, subject_assigned = ?, password = ? WHERE id = ?");
                $upd->execute([$department_id, $name, $email, $phone, $gender, $designation, $qualification, $subject_assigned, $hash, $id]);
            } else {
                $upd = $pdo->prepare("UPDATE teachers SET department_id = ?, name = ?, email = ?, phone = ?, gender = ?, designation = ?, qualification = ?, subject_assigned = ? WHERE id = ?");
                $upd->execute([$department_id, $name, $email, $phone, $gender, $designation, $qualification, $subject_assigned, $id]);
            }
            set_flash('success', "Faculty profile updated successfully!");
            header('Location: faculty_management.php');
            exit;
        }
    } elseif ($action === 'delete') {
        $id = (int)($_POST['teacher_id'] ?? 0);
        if ($id > 0) {
            $del = $pdo->prepare("DELETE FROM teachers WHERE id = ?");
            $del->execute([$id]);
            set_flash('success', "Faculty member removed successfully.");
            header('Location: faculty_management.php');
            exit;
        }
    }
}

// Fetch Departments
$departments = $pdo->query("SELECT id, name, code FROM departments ORDER BY name ASC")->fetchAll();

// Filters & Search
$dept_filter = (int)($_GET['dept'] ?? 0);
$search      = trim($_GET['search'] ?? '');

$sql = "SELECT t.*, d.name as dept_name, d.code as dept_code FROM teachers t JOIN departments d ON t.department_id = d.id WHERE 1=1";
$params = [];

if ($dept_filter > 0) {
    $sql .= " AND t.department_id = :dept";
    $params[':dept'] = $dept_filter;
}
if (!empty($search)) {
    $sql .= " AND (t.name LIKE :s1 OR t.email LIKE :s2 OR t.phone LIKE :s3 OR t.subject_assigned LIKE :s4)";
    $params[':s1'] = "%{$search}%";
    $params[':s2'] = "%{$search}%";
    $params[':s3'] = "%{$search}%";
    $params[':s4'] = "%{$search}%";
}

$sql .= " ORDER BY t.id ASC";
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$faculty = $stmt->fetchAll();

// Edit Modal Preload
$edit_id = (int)($_GET['edit'] ?? 0);
$edit_teacher = null;
if ($edit_id > 0) {
    $et = $pdo->prepare("SELECT * FROM teachers WHERE id = ?");
    $et->execute([$edit_id]);
    $edit_teacher = $et->fetch();
}
?>

<main class="dash-main">
  <?php require_once __DIR__ . '/includes/topbar.php'; ?>

  <div class="dash-container">
    <?= render_flash() ?>

    <!-- Header Actions -->
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
      <div>
        <h4 class="fw-bold mb-1" style="color: var(--primary);">Faculty & Teaching Staff</h4>
        <p class="text-muted small mb-0">Total Appointed Faculty: <strong><?= count($faculty) ?></strong></p>
      </div>
      <div>
        <button type="button" class="btn btn-primary fw-bold" data-bs-toggle="modal" data-bs-target="#addFacultyModal" style="background: var(--primary); border: none;">
          <i class="fas fa-plus me-1"></i> Add New Faculty
        </button>
      </div>
    </div>

    <!-- Filter Bar -->
    <div class="card-custom mb-4 p-3">
      <form method="GET" action="faculty_management.php" class="row g-2 align-items-center">
        <div class="col-md-5">
          <div class="input-group">
            <span class="input-group-text bg-white border-end-0 text-muted"><i class="fas fa-search"></i></span>
            <input type="text" name="search" value="<?= e($search) ?>" class="form-control border-start-0" placeholder="Search by name, email, subject...">
          </div>
        </div>
        <div class="col-md-4">
          <select name="dept" class="form-select" onchange="this.form.submit()">
            <option value="0">-- All Departments --</option>
            <?php foreach ($departments as $d): ?>
              <option value="<?= $d['id'] ?>" <?= $dept_filter === (int)$d['id'] ? 'selected' : '' ?>><?= e($d['name']) ?> (<?= e($d['code']) ?>)</option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="col-md-3 d-flex gap-2">
          <button type="submit" class="btn btn-primary flex-grow-1" style="background: var(--primary); border: none;">Filter</button>
          <?php if (!empty($search) || $dept_filter > 0): ?>
            <a href="faculty_management.php" class="btn btn-outline-secondary" title="Reset Filters"><i class="fas fa-undo"></i></a>
          <?php endif; ?>
        </div>
      </form>
    </div>

    <!-- Faculty Table -->
    <div class="card-custom">
      <div class="table-responsive">
        <table class="table-custom">
          <thead>
            <tr>
              <th>#</th>
              <th>Faculty Name</th>
              <th>Department</th>
              <th>Designation & Qualification</th>
              <th>Subject Specialization</th>
              <th>Contact Details</th>
              <th>Joining Date</th>
              <th class="text-end">Actions</th>
            </tr>
          </thead>
          <tbody>
            <?php if (count($faculty) > 0): ?>
              <?php $i = 1; foreach ($faculty as $fac): ?>
                <tr>
                  <td class="text-muted fw-bold"><?= $i++ ?></td>
                  <td>
                    <div class="fw-bold text-dark"><?= e($fac['name']) ?></div>
                    <span class="small text-muted"><i class="fas fa-venus-mars me-1"></i><?= e($fac['gender']) ?></span>
                  </td>
                  <td>
                    <span class="badge bg-primary-subtle text-primary fw-bold"><?= e($fac['dept_code']) ?></span>
                    <div class="small text-muted"><?= e($fac['dept_name']) ?></div>
                  </td>
                  <td>
                    <div class="fw-semibold"><?= e($fac['designation']) ?></div>
                    <span class="small text-muted"><?= e($fac['qualification']) ?></span>
                  </td>
                  <td>
                    <span class="badge bg-light text-dark border"><?= e($fac['subject_assigned'] ?? 'General') ?></span>
                  </td>
                  <td>
                    <div class="small"><i class="fas fa-envelope text-muted me-1"></i> <?= e($fac['email']) ?></div>
                    <div class="small"><i class="fas fa-phone text-muted me-1"></i> <?= e($fac['phone']) ?></div>
                  </td>
                  <td class="small text-muted"><?= date('d M Y', strtotime($fac['joining_date'])) ?></td>
                  <td class="text-end">
                    <div class="d-inline-flex gap-1">
                      <a href="faculty_management.php?edit=<?= $fac['id'] ?>" class="btn btn-sm btn-light border" title="Edit Profile">
                        <i class="fas fa-edit text-primary"></i>
                      </a>
                      <form method="POST" action="faculty_management.php" class="d-inline" onsubmit="return confirm('Are you sure you want to remove <?= e($fac['name']) ?> from faculty roster?');">
                        <?= csrf_field() ?>
                        <input type="hidden" name="action" value="delete">
                        <input type="hidden" name="teacher_id" value="<?= $fac['id'] ?>">
                        <button type="submit" class="btn btn-sm btn-light border text-danger" title="Delete Faculty">
                          <i class="fas fa-trash-alt"></i>
                        </button>
                      </form>
                    </div>
                  </td>
                </tr>
              <?php endforeach; ?>
            <?php else: ?>
              <tr>
                <td colspan="8" class="text-center py-5 text-muted">No faculty records found.</td>
              </tr>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>

  </div>
</main>

<!-- Add Faculty Modal -->
<div class="modal fade" id="addFacultyModal" tabindex="-1" aria-labelledby="addFacultyModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content border-0 shadow">
      <form method="POST" action="faculty_management.php">
        <?= csrf_field() ?>
        <input type="hidden" name="action" value="create">
        <div class="modal-header bg-primary text-white">
          <h5 class="modal-title fw-bold" id="addFacultyModalLabel"><i class="fas fa-chalkboard-teacher me-2"></i>Add Faculty Record</h5>
          <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body p-4">
          <div class="row g-3">
            <div class="col-md-6">
              <label class="form-label fw-semibold small">Full Name (with Prefix) *</label>
              <input type="text" name="name" class="form-control" placeholder="e.g. Dr. Rajesh Kannan" required>
            </div>
            <div class="col-md-6">
              <label class="form-label fw-semibold small">Department *</label>
              <select name="department_id" class="form-select" required>
                <?php foreach ($departments as $d): ?>
                  <option value="<?= $d['id'] ?>"><?= e($d['name']) ?> (<?= e($d['code']) ?>)</option>
                <?php endforeach; ?>
              </select>
            </div>
            <div class="col-md-6">
              <label class="form-label fw-semibold small">Designation *</label>
              <input type="text" name="designation" class="form-control" value="Assistant Professor" required>
            </div>
            <div class="col-md-6">
              <label class="form-label fw-semibold small">Academic Qualification *</label>
              <input type="text" name="qualification" class="form-control" value="Ph.D in Subject" required>
            </div>
            <div class="col-md-6">
              <label class="form-label fw-semibold small">Email Address *</label>
              <input type="email" name="email" class="form-control" required>
            </div>
            <div class="col-md-6">
              <label class="form-label fw-semibold small">Mobile Phone *</label>
              <input type="tel" name="phone" class="form-control" required>
            </div>
            <div class="col-md-4">
              <label class="form-label fw-semibold small">Gender *</label>
              <select name="gender" class="form-select" required>
                <option value="Male">Male</option>
                <option value="Female">Female</option>
                <option value="Other">Other</option>
              </select>
            </div>
            <div class="col-md-4">
              <label class="form-label fw-semibold small">Subject Assigned</label>
              <input type="text" name="subject_assigned" class="form-control" placeholder="e.g. Data Structures">
            </div>
            <div class="col-md-4">
              <label class="form-label fw-semibold small">Date of Joining</label>
              <input type="date" name="joining_date" value="<?= date('Y-m-d') ?>" class="form-control">
            </div>
            <div class="col-md-12">
              <label class="form-label fw-semibold small">Login Password (Default: Teacher@123)</label>
              <input type="password" name="password" class="form-control" value="Teacher@123">
            </div>
          </div>
        </div>
        <div class="modal-footer bg-light">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
          <button type="submit" class="btn btn-primary fw-bold" style="background: var(--primary); border: none;">Save Faculty</button>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- Edit Faculty Modal -->
<?php if ($edit_teacher): ?>
<div class="modal fade show d-block" id="editFacultyModal" tabindex="-1" style="background: rgba(0,0,0,0.5);">
  <div class="modal-dialog modal-lg">
    <div class="modal-content border-0 shadow">
      <form method="POST" action="faculty_management.php">
        <?= csrf_field() ?>
        <input type="hidden" name="action" value="update">
        <input type="hidden" name="teacher_id" value="<?= $edit_teacher['id'] ?>">
        <div class="modal-header bg-primary text-white">
          <h5 class="modal-title fw-bold"><i class="fas fa-edit me-2"></i>Edit Faculty Profile: <?= e($edit_teacher['name']) ?></h5>
          <a href="faculty_management.php" class="btn-close btn-close-white"></a>
        </div>
        <div class="modal-body p-4">
          <div class="row g-3">
            <div class="col-md-6">
              <label class="form-label fw-semibold small">Full Name *</label>
              <input type="text" name="name" value="<?= e($edit_teacher['name']) ?>" class="form-control" required>
            </div>
            <div class="col-md-6">
              <label class="form-label fw-semibold small">Department *</label>
              <select name="department_id" class="form-select" required>
                <?php foreach ($departments as $d): ?>
                  <option value="<?= $d['id'] ?>" <?= (int)$edit_teacher['department_id'] === (int)$d['id'] ? 'selected' : '' ?>><?= e($d['name']) ?></option>
                <?php endforeach; ?>
              </select>
            </div>
            <div class="col-md-6">
              <label class="form-label fw-semibold small">Designation</label>
              <input type="text" name="designation" value="<?= e($edit_teacher['designation']) ?>" class="form-control" required>
            </div>
            <div class="col-md-6">
              <label class="form-label fw-semibold small">Qualification</label>
              <input type="text" name="qualification" value="<?= e($edit_teacher['qualification']) ?>" class="form-control" required>
            </div>
            <div class="col-md-6">
              <label class="form-label fw-semibold small">Email Address *</label>
              <input type="email" name="email" value="<?= e($edit_teacher['email']) ?>" class="form-control" required>
            </div>
            <div class="col-md-6">
              <label class="form-label fw-semibold small">Phone Number</label>
              <input type="tel" name="phone" value="<?= e($edit_teacher['phone']) ?>" class="form-control">
            </div>
            <div class="col-md-6">
              <label class="form-label fw-semibold small">Subject Assigned</label>
              <input type="text" name="subject_assigned" value="<?= e($edit_teacher['subject_assigned']) ?>" class="form-control">
            </div>
            <div class="col-md-6">
              <label class="form-label fw-semibold small">Gender</label>
              <select name="gender" class="form-select">
                <option value="Male" <?= $edit_teacher['gender'] === 'Male' ? 'selected' : '' ?>>Male</option>
                <option value="Female" <?= $edit_teacher['gender'] === 'Female' ? 'selected' : '' ?>>Female</option>
                <option value="Other" <?= $edit_teacher['gender'] === 'Other' ? 'selected' : '' ?>>Other</option>
              </select>
            </div>
            <div class="col-md-12">
              <label class="form-label fw-semibold small">New Password (leave blank to retain current)</label>
              <input type="password" name="password" class="form-control" placeholder="Enter new password to reset">
            </div>
          </div>
        </div>
        <div class="modal-footer bg-light">
          <a href="faculty_management.php" class="btn btn-secondary">Cancel</a>
          <button type="submit" class="btn btn-primary fw-bold" style="background: var(--primary); border: none;">Update Profile</button>
        </div>
      </form>
    </div>
  </div>
</div>
<?php endif; ?>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
