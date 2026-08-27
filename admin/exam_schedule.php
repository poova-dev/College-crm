<?php
/**
 * College CRM - Exam Schedule Management (Admin Full CRUD)
 */
$page_title = "Exam Schedule Management | " . APP_NAME;
$page_heading = "Examinations Schedule";

require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/sidebar.php';

$pdo = get_db();

// Handle Actions (Create / Update / Delete)
$action = $_POST['action'] ?? $_GET['action'] ?? '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && validate_csrf()) {
    if ($action === 'create') {
        $department_id = (int)($_POST['department_id'] ?? 0);
        $subject_name  = trim($_POST['subject_name'] ?? '');
        $subject_code  = strtoupper(trim($_POST['subject_code'] ?? ''));
        $semester      = trim($_POST['semester'] ?? 'Semester 1');
        $exam_date     = trim($_POST['exam_date'] ?? '');
        $start_time    = trim($_POST['start_time'] ?? '09:30:00');
        $end_time      = trim($_POST['end_time'] ?? '12:30:00');
        $room_number   = trim($_POST['room_number'] ?? 'Exam Hall A-1');

        if (empty($department_id) || empty($subject_name) || empty($exam_date)) {
            set_flash('error', 'Department, Subject, and Exam Date are required.');
        } else {
            $ins = $pdo->prepare("INSERT INTO exam_schedules (department_id, subject_name, subject_code, semester, exam_date, start_time, end_time, room_number) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
            $ins->execute([$department_id, $subject_name, $subject_code, $semester, $exam_date, $start_time, $end_time, $room_number]);
            set_flash('success', "Exam schedule for {$subject_name} added successfully!");
            header('Location: exam_schedule.php');
            exit;
        }
    } elseif ($action === 'delete') {
        $id = (int)($_POST['exam_id'] ?? 0);
        if ($id > 0) {
            $pdo->prepare("DELETE FROM exam_schedules WHERE id = ?")->execute([$id]);
            set_flash('success', "Exam schedule removed.");
            header('Location: exam_schedule.php');
            exit;
        }
    }
}

// Fetch Departments
$departments = $pdo->query("SELECT id, name, code FROM departments ORDER BY name ASC")->fetchAll();

// Filter & Fetch Exam Schedules
$dept_filter = (int)($_GET['dept'] ?? 0);
$sem_filter  = trim($_GET['sem'] ?? '');

$sql = "SELECT e.*, d.name as dept_name, d.code as dept_code FROM exam_schedules e JOIN departments d ON e.department_id = d.id WHERE 1=1";
$params = [];

if ($dept_filter > 0) {
    $sql .= " AND e.department_id = :dept";
    $params[':dept'] = $dept_filter;
}
if (!empty($sem_filter)) {
    $sql .= " AND e.semester = :sem";
    $params[':sem'] = $sem_filter;
}

$sql .= " ORDER BY e.exam_date ASC, e.start_time ASC";
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$exams = $stmt->fetchAll();
?>

<main class="dash-main">
  <?php require_once __DIR__ . '/includes/topbar.php'; ?>

  <div class="dash-container">
    <?= render_flash() ?>

    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
      <div>
        <h4 class="fw-bold mb-1" style="color: var(--primary);">Examination Schedules</h4>
        <p class="text-muted small mb-0">Total Scheduled Papers: <strong><?= count($exams) ?></strong></p>
      </div>
      <div>
        <button type="button" class="btn btn-primary fw-bold" data-bs-toggle="modal" data-bs-target="#addExamModal" style="background: var(--primary); border: none;">
          <i class="fas fa-plus me-1"></i> Add Exam Schedule
        </button>
      </div>
    </div>

    <!-- Filter Bar -->
    <div class="card-custom mb-4 p-3">
      <form method="GET" action="exam_schedule.php" class="row g-2 align-items-center">
        <div class="col-md-5">
          <select name="dept" class="form-select" onchange="this.form.submit()">
            <option value="0">-- All Departments --</option>
            <?php foreach ($departments as $d): ?>
              <option value="<?= $d['id'] ?>" <?= $dept_filter === (int)$d['id'] ? 'selected' : '' ?>><?= e($d['name']) ?> (<?= e($d['code']) ?>)</option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="col-md-4">
          <select name="sem" class="form-select" onchange="this.form.submit()">
            <option value="">-- All Semesters --</option>
            <option value="Semester 1" <?= $sem_filter === 'Semester 1' ? 'selected' : '' ?>>Semester 1</option>
            <option value="Semester 2" <?= $sem_filter === 'Semester 2' ? 'selected' : '' ?>>Semester 2</option>
            <option value="Semester 3" <?= $sem_filter === 'Semester 3' ? 'selected' : '' ?>>Semester 3</option>
            <option value="Semester 4" <?= $sem_filter === 'Semester 4' ? 'selected' : '' ?>>Semester 4</option>
            <option value="Semester 5" <?= $sem_filter === 'Semester 5' ? 'selected' : '' ?>>Semester 5</option>
            <option value="Semester 6" <?= $sem_filter === 'Semester 6' ? 'selected' : '' ?>>Semester 6</option>
          </select>
        </div>
        <div class="col-md-3 d-flex gap-2">
          <button type="submit" class="btn btn-primary flex-grow-1" style="background: var(--primary); border: none;">Filter</button>
          <?php if ($dept_filter > 0 || !empty($sem_filter)): ?>
            <a href="exam_schedule.php" class="btn btn-outline-secondary" title="Reset Filters"><i class="fas fa-undo"></i></a>
          <?php endif; ?>
        </div>
      </form>
    </div>

    <!-- Exam Table -->
    <div class="card-custom">
      <div class="table-responsive">
        <table class="table-custom">
          <thead>
            <tr>
              <th>#</th>
              <th>Subject & Code</th>
              <th>Department</th>
              <th>Semester</th>
              <th>Exam Date</th>
              <th>Timing</th>
              <th>Venue / Hall</th>
              <th class="text-end">Actions</th>
            </tr>
          </thead>
          <tbody>
            <?php if (count($exams) > 0): ?>
              <?php $i = 1; foreach ($exams as $ex): ?>
                <tr>
                  <td class="text-muted fw-bold"><?= $i++ ?></td>
                  <td>
                    <div class="fw-bold text-dark"><?= e($ex['subject_name']) ?></div>
                    <span class="badge bg-secondary-subtle text-secondary small"><?= e($ex['subject_code']) ?></span>
                  </td>
                  <td>
                    <span class="badge bg-primary-subtle text-primary fw-bold"><?= e($ex['dept_code']) ?></span>
                    <div class="small text-muted"><?= e($ex['dept_name']) ?></div>
                  </td>
                  <td><span class="badge bg-light text-dark border"><?= e($ex['semester']) ?></span></td>
                  <td>
                    <strong><?= date('d M Y (D)', strtotime($ex['exam_date'])) ?></strong>
                  </td>
                  <td class="small text-muted">
                    <i class="far fa-clock text-warning me-1"></i>
                    <?= date('h:i A', strtotime($ex['start_time'])) ?> – <?= date('h:i A', strtotime($ex['end_time'])) ?>
                  </td>
                  <td>
                    <span class="badge bg-info-subtle text-dark border"><i class="fas fa-door-open me-1"></i> <?= e($ex['room_number']) ?></span>
                  </td>
                  <td class="text-end">
                    <form method="POST" action="exam_schedule.php" class="d-inline" onsubmit="return confirm('Remove this examination schedule?');">
                      <?= csrf_field() ?>
                      <input type="hidden" name="action" value="delete">
                      <input type="hidden" name="exam_id" value="<?= $ex['id'] ?>">
                      <button type="submit" class="btn btn-sm btn-light border text-danger" title="Delete Schedule">
                        <i class="fas fa-trash-alt"></i>
                      </button>
                    </form>
                  </td>
                </tr>
              <?php endforeach; ?>
            <?php else: ?>
              <tr>
                <td colspan="8" class="text-center py-5 text-muted">No examination timetable records found.</td>
              </tr>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>

  </div>
</main>

<!-- Add Exam Modal -->
<div class="modal fade" id="addExamModal" tabindex="-1" aria-labelledby="addExamModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content border-0 shadow">
      <form method="POST" action="exam_schedule.php">
        <?= csrf_field() ?>
        <input type="hidden" name="action" value="create">
        <div class="modal-header bg-primary text-white">
          <h5 class="modal-title fw-bold" id="addExamModalLabel"><i class="fas fa-calendar-plus me-2"></i>Schedule Examination Paper</h5>
          <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body p-4">
          <div class="mb-3">
            <label class="form-label fw-semibold small">Department *</label>
            <select name="department_id" class="form-select" required>
              <?php foreach ($departments as $d): ?>
                <option value="<?= $d['id'] ?>"><?= e($d['name']) ?></option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="mb-3">
            <label class="form-label fw-semibold small">Subject Name *</label>
            <input type="text" name="subject_name" class="form-control" placeholder="e.g. Design & Analysis of Algorithms" required>
          </div>
          <div class="row g-2 mb-3">
            <div class="col-md-6">
              <label class="form-label fw-semibold small">Subject Code *</label>
              <input type="text" name="subject_code" class="form-control" placeholder="e.g. CS501" required>
            </div>
            <div class="col-md-6">
              <label class="form-label fw-semibold small">Semester *</label>
              <select name="semester" class="form-select" required>
                <option value="Semester 1">Semester 1</option>
                <option value="Semester 2">Semester 2</option>
                <option value="Semester 3">Semester 3</option>
                <option value="Semester 4">Semester 4</option>
                <option value="Semester 5">Semester 5</option>
                <option value="Semester 6">Semester 6</option>
              </select>
            </div>
          </div>
          <div class="mb-3">
            <label class="form-label fw-semibold small">Exam Date *</label>
            <input type="date" name="exam_date" class="form-control" required>
          </div>
          <div class="row g-2 mb-3">
            <div class="col-md-6">
              <label class="form-label fw-semibold small">Start Time *</label>
              <input type="time" name="start_time" value="09:30" class="form-control" required>
            </div>
            <div class="col-md-6">
              <label class="form-label fw-semibold small">End Time *</label>
              <input type="time" name="end_time" value="12:30" class="form-control" required>
            </div>
          </div>
          <div class="mb-3">
            <label class="form-label fw-semibold small">Exam Room / Hall Number *</label>
            <input type="text" name="room_number" value="Exam Hall A-101" class="form-control" required>
          </div>
        </div>
        <div class="modal-footer bg-light">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
          <button type="submit" class="btn btn-primary fw-bold" style="background: var(--primary); border: none;">Save Schedule</button>
        </div>
      </form>
    </div>
  </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
