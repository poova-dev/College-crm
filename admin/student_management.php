<?php
/**
 * College CRM - Student Management (Full CRUD)
 */
$page_title = "Student Management | " . APP_NAME;
$page_heading = "Student Management";

require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/sidebar.php';

$pdo = get_db();

// Handle Actions (Create / Update / Delete)
$action = $_POST['action'] ?? $_GET['action'] ?? '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && validate_csrf()) {
    if ($action === 'create') {
        $first_name      = trim($_POST['first_name'] ?? '');
        $last_name       = trim($_POST['last_name'] ?? '');
        $register_number = strtoupper(trim($_POST['register_number'] ?? ''));
        $roll_number     = trim($_POST['roll_number'] ?? $register_number);
        $dob             = trim($_POST['dob'] ?? '');
        $gender          = trim($_POST['gender'] ?? 'Male');
        $email           = strtolower(trim($_POST['email'] ?? ''));
        $phone           = trim($_POST['phone'] ?? '');
        $address         = trim($_POST['address'] ?? '');
        $department_id   = (int)($_POST['department_id'] ?? 0);
        $year_of_study   = trim($_POST['year_of_study'] ?? '1st Year');
        $semester        = trim($_POST['semester'] ?? 'Semester 1');
        $password_plain  = trim($_POST['password'] ?? 'Student@123');

        if (empty($first_name) || empty($register_number) || empty($email) || empty($department_id)) {
            set_flash('error', 'Please fill all required fields.');
        } else {
            // Check duplicate
            $check = $pdo->prepare("SELECT id FROM students WHERE register_number = ? OR email = ?");
            $check->execute([$register_number, $email]);
            if ($check->fetch()) {
                set_flash('error', 'Student with this Register Number or Email already exists.');
            } else {
                $hash = password_hash($password_plain, PASSWORD_BCRYPT);
                $ins = $pdo->prepare("INSERT INTO students (department_id, register_number, roll_number, first_name, last_name, email, phone, dob, gender, year_of_study, semester, address, admission_date, password) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, CURDATE(), ?)");
                $ins->execute([$department_id, $register_number, $roll_number, $first_name, $last_name, $email, $phone, $dob ?: '2004-01-01', $gender, $year_of_study, $semester, $address, $hash]);
                set_flash('success', "Student {$first_name} ({$register_number}) added successfully!");
                header('Location: student_management.php');
                exit;
            }
        }
    } elseif ($action === 'update') {
        $id              = (int)($_POST['student_id'] ?? 0);
        $first_name      = trim($_POST['first_name'] ?? '');
        $last_name       = trim($_POST['last_name'] ?? '');
        $register_number = strtoupper(trim($_POST['register_number'] ?? ''));
        $roll_number     = trim($_POST['roll_number'] ?? $register_number);
        $dob             = trim($_POST['dob'] ?? '');
        $gender          = trim($_POST['gender'] ?? 'Male');
        $email           = strtolower(trim($_POST['email'] ?? ''));
        $phone           = trim($_POST['phone'] ?? '');
        $address         = trim($_POST['address'] ?? '');
        $department_id   = (int)($_POST['department_id'] ?? 0);
        $year_of_study   = trim($_POST['year_of_study'] ?? '1st Year');
        $semester        = trim($_POST['semester'] ?? 'Semester 1');
        $password_plain  = trim($_POST['password'] ?? '');

        if ($id > 0 && !empty($first_name) && !empty($register_number)) {
            if (!empty($password_plain)) {
                $hash = password_hash($password_plain, PASSWORD_BCRYPT);
                $upd = $pdo->prepare("UPDATE students SET department_id = ?, register_number = ?, roll_number = ?, first_name = ?, last_name = ?, email = ?, phone = ?, dob = ?, gender = ?, year_of_study = ?, semester = ?, address = ?, password = ? WHERE id = ?");
                $upd->execute([$department_id, $register_number, $roll_number, $first_name, $last_name, $email, $phone, $dob, $gender, $year_of_study, $semester, $address, $hash, $id]);
            } else {
                $upd = $pdo->prepare("UPDATE students SET department_id = ?, register_number = ?, roll_number = ?, first_name = ?, last_name = ?, email = ?, phone = ?, dob = ?, gender = ?, year_of_study = ?, semester = ?, address = ? WHERE id = ?");
                $upd->execute([$department_id, $register_number, $roll_number, $first_name, $last_name, $email, $phone, $dob, $gender, $year_of_study, $semester, $address, $id]);
            }
            set_flash('success', "Student record updated successfully!");
            header('Location: student_management.php');
            exit;
        }
    } elseif ($action === 'delete') {
        $id = (int)($_POST['student_id'] ?? 0);
        if ($id > 0) {
            $del = $pdo->prepare("DELETE FROM students WHERE id = ?");
            $del->execute([$id]);
            set_flash('success', "Student record removed successfully.");
            header('Location: student_management.php');
            exit;
        }
    }
}

// Fetch Departments for filter & dropdowns
$departments = $pdo->query("SELECT id, name, code FROM departments ORDER BY name ASC")->fetchAll();

// Filters & Search
$dept_filter = (int)($_GET['dept'] ?? 0);
$year_filter = trim($_GET['year'] ?? '');
$search      = trim($_GET['search'] ?? '');

$sql = "SELECT s.*, d.name as dept_name, d.code as dept_code FROM students s JOIN departments d ON s.department_id = d.id WHERE 1=1";
$params = [];

if ($dept_filter > 0) {
    $sql .= " AND s.department_id = :dept";
    $params[':dept'] = $dept_filter;
}
if (!empty($year_filter)) {
    $sql .= " AND s.year_of_study = :year";
    $params[':year'] = $year_filter;
}
if (!empty($search)) {
    $sql .= " AND (s.first_name LIKE :s1 OR s.last_name LIKE :s2 OR s.register_number LIKE :s3 OR s.roll_number LIKE :s4 OR s.email LIKE :s5)";
    $params[':s1'] = "%{$search}%";
    $params[':s2'] = "%{$search}%";
    $params[':s3'] = "%{$search}%";
    $params[':s4'] = "%{$search}%";
    $params[':s5'] = "%{$search}%";
}

$sql .= " ORDER BY s.id DESC";
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$students = $stmt->fetchAll();

// Edit Modal Preload
$edit_id = (int)($_GET['edit'] ?? 0);
$edit_student = null;
if ($edit_id > 0) {
    $es = $pdo->prepare("SELECT * FROM students WHERE id = ?");
    $es->execute([$edit_id]);
    $edit_student = $es->fetch();
}
?>

<main class="dash-main">
  <?php require_once __DIR__ . '/includes/topbar.php'; ?>

  <div class="dash-container">
    <?= render_flash() ?>

    <!-- Header Actions -->
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
      <div>
        <h4 class="fw-bold mb-1" style="color: var(--primary);">Student Roster</h4>
        <p class="text-muted small mb-0">Total Enrolled: <strong><?= count($students) ?></strong> Students</p>
      </div>
      <div>
        <button type="button" class="btn btn-primary fw-bold" data-bs-toggle="modal" data-bs-target="#addStudentModal" style="background: var(--primary); border: none;">
          <i class="fas fa-plus me-1"></i> Add New Student
        </button>
      </div>
    </div>

    <!-- Filters Bar -->
    <div class="card-custom mb-4 p-3">
      <form method="GET" action="student_management.php" class="row g-2 align-items-center">
        <div class="col-md-4">
          <div class="input-group">
            <span class="input-group-text bg-white border-end-0 text-muted"><i class="fas fa-search"></i></span>
            <input type="text" name="search" value="<?= e($search) ?>" class="form-control border-start-0" placeholder="Search by name, reg no, email...">
          </div>
        </div>
        <div class="col-md-3">
          <select name="dept" class="form-select" onchange="this.form.submit()">
            <option value="0">-- All Departments --</option>
            <?php foreach ($departments as $d): ?>
              <option value="<?= $d['id'] ?>" <?= $dept_filter === (int)$d['id'] ? 'selected' : '' ?>><?= e($d['name']) ?> (<?= e($d['code']) ?>)</option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="col-md-3">
          <select name="year" class="form-select" onchange="this.form.submit()">
            <option value="">-- All Study Years --</option>
            <option value="1st Year" <?= $year_filter === '1st Year' ? 'selected' : '' ?>>1st Year</option>
            <option value="2nd Year" <?= $year_filter === '2nd Year' ? 'selected' : '' ?>>2nd Year</option>
            <option value="3rd Year" <?= $year_filter === '3rd Year' ? 'selected' : '' ?>>3rd Year</option>
          </select>
        </div>
        <div class="col-md-2 d-flex gap-2">
          <button type="submit" class="btn btn-primary flex-grow-1" style="background: var(--primary); border: none;">Filter</button>
          <?php if (!empty($search) || $dept_filter > 0 || !empty($year_filter)): ?>
            <a href="student_management.php" class="btn btn-outline-secondary" title="Reset Filters"><i class="fas fa-undo"></i></a>
          <?php endif; ?>
        </div>
      </form>
    </div>

    <!-- Students Table -->
    <div class="card-custom">
      <div class="table-responsive">
        <table class="table-custom">
          <thead>
            <tr>
              <th>#</th>
              <th>Reg / Roll No</th>
              <th>Student Name</th>
              <th>Department</th>
              <th>Year / Sem</th>
              <th>Contact Info</th>
              <th>Admission Date</th>
              <th class="text-end">Actions</th>
            </tr>
          </thead>
          <tbody>
            <?php if (count($students) > 0): ?>
              <?php $i = 1; foreach ($students as $st): ?>
                <tr>
                  <td class="text-muted fw-bold"><?= $i++ ?></td>
                  <td>
                    <span class="badge bg-primary-subtle text-primary fw-bold"><?= e($st['register_number']) ?></span>
                    <div class="small text-muted"><?= e($st['roll_number']) ?></div>
                  </td>
                  <td>
                    <div class="fw-bold text-dark"><?= e($st['first_name'] . ' ' . $st['last_name']) ?></div>
                    <span class="small text-muted"><i class="fas fa-venus-mars me-1"></i><?= e($st['gender']) ?> • DOB: <?= date('d M Y', strtotime($st['dob'])) ?></span>
                  </td>
                  <td>
                    <span class="badge bg-light text-dark border"><?= e($st['dept_code']) ?></span>
                    <div class="small text-muted"><?= e($st['dept_name']) ?></div>
                  </td>
                  <td>
                    <div><strong><?= e($st['year_of_study']) ?></strong></div>
                    <span class="small text-muted"><?= e($st['semester']) ?></span>
                  </td>
                  <td>
                    <div class="small"><i class="fas fa-envelope text-muted me-1"></i> <?= e($st['email']) ?></div>
                    <div class="small"><i class="fas fa-phone text-muted me-1"></i> <?= e($st['phone']) ?></div>
                  </td>
                  <td class="small text-muted"><?= date('d M Y', strtotime($st['admission_date'])) ?></td>
                  <td class="text-end">
                    <div class="d-inline-flex gap-1">
                      <a href="student_management.php?edit=<?= $st['id'] ?>" class="btn btn-sm btn-light border" title="Edit Student">
                        <i class="fas fa-edit text-primary"></i>
                      </a>
                      <form method="POST" action="student_management.php" class="d-inline" onsubmit="return confirm('Are you sure you want to delete student <?= e($st['first_name']) ?> (<?= e($st['register_number']) ?>)? This cannot be undone.');">
                        <?= csrf_field() ?>
                        <input type="hidden" name="action" value="delete">
                        <input type="hidden" name="student_id" value="<?= $st['id'] ?>">
                        <button type="submit" class="btn btn-sm btn-light border text-danger" title="Delete Student">
                          <i class="fas fa-trash-alt"></i>
                        </button>
                      </form>
                    </div>
                  </td>
                </tr>
              <?php endforeach; ?>
            <?php else: ?>
              <tr>
                <td colspan="8" class="text-center py-5 text-muted">
                  <i class="fas fa-user-graduate fs-2 mb-2 d-block"></i>
                  No students found matching your search criteria.
                </td>
              </tr>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>

  </div>
</main>

<!-- Add Student Modal -->
<div class="modal fade" id="addStudentModal" tabindex="-1" aria-labelledby="addStudentModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content border-0 shadow">
      <form method="POST" action="student_management.php">
        <?= csrf_field() ?>
        <input type="hidden" name="action" value="create">
        <div class="modal-header bg-primary text-white">
          <h5 class="modal-title fw-bold" id="addStudentModalLabel"><i class="fas fa-user-plus me-2"></i>Add New Student Record</h5>
          <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body p-4">
          <div class="row g-3">
            <div class="col-md-6">
              <label class="form-label fw-semibold small">First Name *</label>
              <input type="text" name="first_name" class="form-control" required>
            </div>
            <div class="col-md-6">
              <label class="form-label fw-semibold small">Last Name *</label>
              <input type="text" name="last_name" class="form-control" required>
            </div>
            <div class="col-md-6">
              <label class="form-label fw-semibold small">Register Number *</label>
              <input type="text" name="register_number" class="form-control" placeholder="e.g. 24CS015" required>
            </div>
            <div class="col-md-6">
              <label class="form-label fw-semibold small">Roll Number</label>
              <input type="text" name="roll_number" class="form-control" placeholder="e.g. CS2415">
            </div>
            <div class="col-md-6">
              <label class="form-label fw-semibold small">Date of Birth *</label>
              <input type="date" name="dob" class="form-control" required>
            </div>
            <div class="col-md-6">
              <label class="form-label fw-semibold small">Gender *</label>
              <select name="gender" class="form-select" required>
                <option value="Male">Male</option>
                <option value="Female">Female</option>
                <option value="Other">Other</option>
              </select>
            </div>
            <div class="col-md-6">
              <label class="form-label fw-semibold small">Email Address *</label>
              <input type="email" name="email" class="form-control" required>
            </div>
            <div class="col-md-6">
              <label class="form-label fw-semibold small">Phone Number *</label>
              <input type="tel" name="phone" class="form-control" required>
            </div>
            <div class="col-md-6">
              <label class="form-label fw-semibold small">Department *</label>
              <select name="department_id" class="form-select" required>
                <?php foreach ($departments as $d): ?>
                  <option value="<?= $d['id'] ?>"><?= e($d['name']) ?></option>
                <?php endforeach; ?>
              </select>
            </div>
            <div class="col-md-3">
              <label class="form-label fw-semibold small">Year of Study *</label>
              <select name="year_of_study" class="form-select" required>
                <option value="1st Year">1st Year</option>
                <option value="2nd Year">2nd Year</option>
                <option value="3rd Year">3rd Year</option>
              </select>
            </div>
            <div class="col-md-3">
              <label class="form-label fw-semibold small">Semester</label>
              <select name="semester" class="form-select">
                <option value="Semester 1">Semester 1</option>
                <option value="Semester 2">Semester 2</option>
                <option value="Semester 3">Semester 3</option>
                <option value="Semester 4">Semester 4</option>
                <option value="Semester 5">Semester 5</option>
                <option value="Semester 6">Semester 6</option>
              </select>
            </div>
            <div class="col-md-12">
              <label class="form-label fw-semibold small">Permanent Address</label>
              <textarea name="address" class="form-control" rows="2"></textarea>
            </div>
            <div class="col-md-12">
              <label class="form-label fw-semibold small">Login Password (Default: Student@123)</label>
              <input type="password" name="password" class="form-control" value="Student@123">
            </div>
          </div>
        </div>
        <div class="modal-footer bg-light">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
          <button type="submit" class="btn btn-primary fw-bold" style="background: var(--primary); border: none;">Save Student</button>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- Edit Student Modal (if edit triggered) -->
<?php if ($edit_student): ?>
<div class="modal fade show d-block" id="editStudentModal" tabindex="-1" style="background: rgba(0,0,0,0.5);">
  <div class="modal-dialog modal-lg">
    <div class="modal-content border-0 shadow">
      <form method="POST" action="student_management.php">
        <?= csrf_field() ?>
        <input type="hidden" name="action" value="update">
        <input type="hidden" name="student_id" value="<?= $edit_student['id'] ?>">
        <div class="modal-header bg-primary text-white">
          <h5 class="modal-title fw-bold"><i class="fas fa-user-edit me-2"></i>Edit Student: <?= e($edit_student['first_name']) ?> (<?= e($edit_student['register_number']) ?>)</h5>
          <a href="student_management.php" class="btn-close btn-close-white"></a>
        </div>
        <div class="modal-body p-4">
          <div class="row g-3">
            <div class="col-md-6">
              <label class="form-label fw-semibold small">First Name *</label>
              <input type="text" name="first_name" value="<?= e($edit_student['first_name']) ?>" class="form-control" required>
            </div>
            <div class="col-md-6">
              <label class="form-label fw-semibold small">Last Name *</label>
              <input type="text" name="last_name" value="<?= e($edit_student['last_name']) ?>" class="form-control" required>
            </div>
            <div class="col-md-6">
              <label class="form-label fw-semibold small">Register Number *</label>
              <input type="text" name="register_number" value="<?= e($edit_student['register_number']) ?>" class="form-control" required>
            </div>
            <div class="col-md-6">
              <label class="form-label fw-semibold small">Roll Number</label>
              <input type="text" name="roll_number" value="<?= e($edit_student['roll_number']) ?>" class="form-control">
            </div>
            <div class="col-md-6">
              <label class="form-label fw-semibold small">Date of Birth</label>
              <input type="date" name="dob" value="<?= e($edit_student['dob']) ?>" class="form-control">
            </div>
            <div class="col-md-6">
              <label class="form-label fw-semibold small">Gender</label>
              <select name="gender" class="form-select">
                <option value="Male" <?= $edit_student['gender'] === 'Male' ? 'selected' : '' ?>>Male</option>
                <option value="Female" <?= $edit_student['gender'] === 'Female' ? 'selected' : '' ?>>Female</option>
                <option value="Other" <?= $edit_student['gender'] === 'Other' ? 'selected' : '' ?>>Other</option>
              </select>
            </div>
            <div class="col-md-6">
              <label class="form-label fw-semibold small">Email Address *</label>
              <input type="email" name="email" value="<?= e($edit_student['email']) ?>" class="form-control" required>
            </div>
            <div class="col-md-6">
              <label class="form-label fw-semibold small">Phone Number</label>
              <input type="tel" name="phone" value="<?= e($edit_student['phone']) ?>" class="form-control">
            </div>
            <div class="col-md-6">
              <label class="form-label fw-semibold small">Department *</label>
              <select name="department_id" class="form-select" required>
                <?php foreach ($departments as $d): ?>
                  <option value="<?= $d['id'] ?>" <?= (int)$edit_student['department_id'] === (int)$d['id'] ? 'selected' : '' ?>><?= e($d['name']) ?></option>
                <?php endforeach; ?>
              </select>
            </div>
            <div class="col-md-3">
              <label class="form-label fw-semibold small">Year of Study</label>
              <select name="year_of_study" class="form-select">
                <option value="1st Year" <?= $edit_student['year_of_study'] === '1st Year' ? 'selected' : '' ?>>1st Year</option>
                <option value="2nd Year" <?= $edit_student['year_of_study'] === '2nd Year' ? 'selected' : '' ?>>2nd Year</option>
                <option value="3rd Year" <?= $edit_student['year_of_study'] === '3rd Year' ? 'selected' : '' ?>>3rd Year</option>
              </select>
            </div>
            <div class="col-md-3">
              <label class="form-label fw-semibold small">Semester</label>
              <select name="semester" class="form-select">
                <option value="Semester 1" <?= $edit_student['semester'] === 'Semester 1' ? 'selected' : '' ?>>Semester 1</option>
                <option value="Semester 2" <?= $edit_student['semester'] === 'Semester 2' ? 'selected' : '' ?>>Semester 2</option>
                <option value="Semester 3" <?= $edit_student['semester'] === 'Semester 3' ? 'selected' : '' ?>>Semester 3</option>
                <option value="Semester 4" <?= $edit_student['semester'] === 'Semester 4' ? 'selected' : '' ?>>Semester 4</option>
                <option value="Semester 5" <?= $edit_student['semester'] === 'Semester 5' ? 'selected' : '' ?>>Semester 5</option>
                <option value="Semester 6" <?= $edit_student['semester'] === 'Semester 6' ? 'selected' : '' ?>>Semester 6</option>
              </select>
            </div>
            <div class="col-md-12">
              <label class="form-label fw-semibold small">Permanent Address</label>
              <textarea name="address" class="form-control" rows="2"><?= e($edit_student['address']) ?></textarea>
            </div>
            <div class="col-md-12">
              <label class="form-label fw-semibold small">New Password (leave blank to keep existing)</label>
              <input type="password" name="password" class="form-control" placeholder="Enter new password to change">
            </div>
          </div>
        </div>
        <div class="modal-footer bg-light">
          <a href="student_management.php" class="btn btn-secondary">Cancel</a>
          <button type="submit" class="btn btn-primary fw-bold" style="background: var(--primary); border: none;">Update Student</button>
        </div>
      </form>
    </div>
  </div>
</div>
<?php endif; ?>

<?php require_once __DIR__ . '/includes/footer.php'; ?>