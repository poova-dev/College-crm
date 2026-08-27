<?php
/**
 * College CRM - Faculty Student Attendance Management
 */
$page_title = "Student Attendance Management | " . APP_NAME;
$page_heading = "Student Attendance System";

require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/sidebar.php';

$pdo = get_db();
$dept_id = (int)$current_user['department_id'];
$teacher_id = (int)$current_user['id'];

// Selected filters
$selected_date = trim($_GET['date'] ?? date('Y-m-d'));
$selected_year = trim($_GET['year'] ?? '1st Year');

// Handle Attendance Save Submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && validate_csrf()) {
    $att_date   = trim($_POST['attendance_date'] ?? date('Y-m-d'));
    $statuses   = $_POST['status'] ?? []; // student_id => status
    $remarks    = $_POST['remarks'] ?? []; // student_id => remark

    if (!empty($statuses)) {
        $pdo->beginTransaction();
        try {
            $stmt = $pdo->prepare("
                INSERT INTO attendance (student_id, teacher_id, attendance_date, status, remarks)
                VALUES (:student_id, :teacher_id, :att_date, :status, :remark)
                ON DUPLICATE KEY UPDATE 
                    teacher_id = VALUES(teacher_id),
                    status = VALUES(status),
                    remarks = VALUES(remarks),
                    updated_at = NOW()
            ");

            foreach ($statuses as $student_id => $status) {
                $student_id = (int)$student_id;
                $remark = trim($remarks[$student_id] ?? '');
                $stmt->execute([
                    ':student_id' => $student_id,
                    ':teacher_id' => $teacher_id,
                    ':att_date'   => $att_date,
                    ':status'     => $status,
                    ':remark'     => $remark
                ]);
            }

            $pdo->commit();
            set_flash('success', "Attendance successfully recorded for {$att_date} (" . count($statuses) . " students).");
            header("Location: attendance.php?date={$att_date}&year=" . urlencode($selected_year));
            exit;
        } catch (Exception $e) {
            $pdo->rollBack();
            error_log("Attendance error: " . $e->getMessage());
            set_flash('error', "Failed to save attendance: " . $e->getMessage());
        }
    }
}

// Fetch Students in Teacher's Department & Selected Year
$st_stmt = $pdo->prepare("SELECT * FROM students WHERE department_id = ? AND year_of_study = ? ORDER BY register_number ASC");
$st_stmt->execute([$dept_id, $selected_year]);
$students = $st_stmt->fetchAll();

// Fetch Existing Attendance for Selected Date & Students
$existing_attendance = [];
if (count($students) > 0) {
    $student_ids = array_column($students, 'id');
    $in_clause = implode(',', array_map('intval', $student_ids));
    $att_fetch = $pdo->prepare("SELECT * FROM attendance WHERE attendance_date = ? AND student_id IN ($in_clause)");
    $att_fetch->execute([$selected_date]);
    while ($row = $att_fetch->fetch()) {
        $existing_attendance[$row['student_id']] = $row;
    }
}

// Fetch Past 5 Days Attendance Overview for Department
$history_stmt = $pdo->prepare("
    SELECT 
        a.attendance_date,
        COUNT(CASE WHEN a.status = 'present' THEN 1 END) as present_count,
        COUNT(CASE WHEN a.status = 'absent' THEN 1 END) as absent_count,
        COUNT(CASE WHEN a.status = 'late' THEN 1 END) as late_count,
        COUNT(a.id) as total_marked
    FROM attendance a
    JOIN students s ON a.student_id = s.id
    WHERE s.department_id = ?
    GROUP BY a.attendance_date
    ORDER BY a.attendance_date DESC
    LIMIT 7
");
$history_stmt->execute([$dept_id]);
$attendance_history = $history_stmt->fetchAll();
?>

<main class="dash-main">
  <?php require_once __DIR__ . '/includes/topbar.php'; ?>

  <div class="dash-container">
    <?= render_flash() ?>

    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
      <div>
        <h4 class="fw-bold mb-1" style="color: var(--primary);">Student Attendance Register</h4>
        <p class="text-muted small mb-0">Department of <strong><?= e($current_user['department']) ?></strong> • Live Roll Call</p>
      </div>
      <div>
        <span class="badge bg-primary fs-6 px-3 py-2">
          <i class="far fa-calendar-alt me-1"></i> <?= date('d M Y (l)', strtotime($selected_date)) ?>
        </span>
      </div>
    </div>

    <!-- Date & Year Filter Card -->
    <div class="card-custom mb-4 p-3">
      <form method="GET" action="attendance.php" class="row g-3 align-items-center">
        <div class="col-md-5">
          <label class="form-label small fw-bold text-muted mb-1">Attendance Date</label>
          <input type="date" name="date" value="<?= e($selected_date) ?>" max="<?= date('Y-m-d') ?>" class="form-control" onchange="this.form.submit()">
        </div>
        <div class="col-md-5">
          <label class="form-label small fw-bold text-muted mb-1">Year of Study / Class</label>
          <select name="year" class="form-select" onchange="this.form.submit()">
            <option value="1st Year" <?= $selected_year === '1st Year' ? 'selected' : '' ?>>1st Year (Semester 1 / 2)</option>
            <option value="2nd Year" <?= $selected_year === '2nd Year' ? 'selected' : '' ?>>2nd Year (Semester 3 / 4)</option>
            <option value="3rd Year" <?= $selected_year === '3rd Year' ? 'selected' : '' ?>>3rd Year (Semester 5 / 6)</option>
          </select>
        </div>
        <div class="col-md-2 mt-md-auto">
          <button type="submit" class="btn btn-primary w-100 fw-semibold" style="background: var(--primary); border: none;">Load Roster</button>
        </div>
      </form>
    </div>

    <!-- Attendance Form -->
    <form method="POST" action="attendance.php?date=<?= e($selected_date) ?>&year=<?= urlencode($selected_year) ?>">
      <?= csrf_field() ?>
      <input type="hidden" name="attendance_date" value="<?= e($selected_date) ?>">

      <div class="card-custom mb-4">
        <div class="card-header-custom flex-wrap gap-2">
          <h5 class="m-0 text-primary">
            <i class="fas fa-clipboard-list me-2"></i>Class Roster: <?= e($selected_year) ?> (<?= count($students) ?> Students)
          </h5>
          <div class="d-flex gap-2">
            <button type="button" class="btn btn-sm btn-outline-success fw-bold" onclick="markAllStatus('present')">
              <i class="fas fa-check-double me-1"></i> Mark All Present
            </button>
            <button type="button" class="btn btn-sm btn-outline-danger fw-bold" onclick="markAllStatus('absent')">
              <i class="fas fa-times me-1"></i> Mark All Absent
            </button>
          </div>
        </div>

        <div class="table-responsive">
          <table class="table-custom">
            <thead>
              <tr>
                <th>Reg No</th>
                <th>Student Name</th>
                <th class="text-center">Attendance Status</th>
                <th>Remarks (Optional)</th>
              </tr>
            </thead>
            <tbody>
              <?php if (count($students) > 0): ?>
                <?php foreach ($students as $st): ?>
                  <?php
                    $cur_status = $existing_attendance[$st['id']]['status'] ?? 'present';
                    $cur_remark = $existing_attendance[$st['id']]['remarks'] ?? '';
                  ?>
                  <tr>
                    <td>
                      <span class="badge bg-primary-subtle text-primary fw-bold"><?= e($st['register_number']) ?></span>
                      <div class="small text-muted"><?= e($st['roll_number']) ?></div>
                    </td>
                    <td>
                      <div class="fw-bold text-dark"><?= e($st['first_name'] . ' ' . $st['last_name']) ?></div>
                      <span class="small text-muted"><?= e($st['email']) ?></span>
                    </td>
                    <td class="text-center">
                      <div class="btn-group" role="group" aria-label="Status for <?= $st['id'] ?>">
                        <input type="radio" class="btn-check att-radio-present" name="status[<?= $st['id'] ?>]" id="pres_<?= $st['id'] ?>" value="present" <?= $cur_status === 'present' ? 'checked' : '' ?>>
                        <label class="btn btn-outline-success btn-sm px-3" for="pres_<?= $st['id'] ?>"><i class="fas fa-check me-1"></i>Present</label>

                        <input type="radio" class="btn-check att-radio-absent" name="status[<?= $st['id'] ?>]" id="abs_<?= $st['id'] ?>" value="absent" <?= $cur_status === 'absent' ? 'checked' : '' ?>>
                        <label class="btn btn-outline-danger btn-sm px-3" for="abs_<?= $st['id'] ?>"><i class="fas fa-times me-1"></i>Absent</label>

                        <input type="radio" class="btn-check" name="status[<?= $st['id'] ?>]" id="late_<?= $st['id'] ?>" value="late" <?= $cur_status === 'late' ? 'checked' : '' ?>>
                        <label class="btn btn-outline-warning btn-sm px-3 text-dark" for="late_<?= $st['id'] ?>">Late</label>

                        <input type="radio" class="btn-check" name="status[<?= $st['id'] ?>]" id="leave_<?= $st['id'] ?>" value="on_leave" <?= $cur_status === 'on_leave' ? 'checked' : '' ?>>
                        <label class="btn btn-outline-info btn-sm px-3 text-dark" for="leave_<?= $st['id'] ?>">Leave</label>
                      </div>
                    </td>
                    <td>
                      <input type="text" name="remarks[<?= $st['id'] ?>]" value="<?= e($cur_remark) ?>" class="form-control form-control-sm" placeholder="Optional remark (e.g. medical leave)">
                    </td>
                  </tr>
                <?php endforeach; ?>
              <?php else: ?>
                <tr>
                  <td colspan="4" class="text-center py-5 text-muted">
                    <i class="fas fa-users-slash fs-2 mb-2 d-block"></i>
                    No enrolled students found in <?= e($current_user['department']) ?> for <strong><?= e($selected_year) ?></strong>.
                  </td>
                </tr>
              <?php endif; ?>
            </tbody>
          </table>
        </div>

        <?php if (count($students) > 0): ?>
          <div class="card-footer bg-light p-3 text-end">
            <button type="submit" class="btn btn-primary fw-bold px-4 py-2" style="background: var(--primary); border: none;">
              <i class="fas fa-save me-1"></i> Save Attendance Records
            </button>
          </div>
        <?php endif; ?>
      </div>
    </form>

    <!-- Past Attendance Logs -->
    <div class="card-custom">
      <div class="card-header-custom">
        <h5 class="m-0"><i class="fas fa-history me-2 text-primary"></i>Recent Department Attendance History</h5>
      </div>
      <div class="table-responsive">
        <table class="table-custom">
          <thead>
            <tr>
              <th>Date</th>
              <th>Present Count</th>
              <th>Absent Count</th>
              <th>Late Count</th>
              <th>Total Students Marked</th>
              <th>Overall Attendance %</th>
            </tr>
          </thead>
          <tbody>
            <?php if (count($attendance_history) > 0): ?>
              <?php foreach ($attendance_history as $ah): ?>
                <?php
                  $pct = $ah['total_marked'] > 0 ? round(($ah['present_count'] / $ah['total_marked']) * 100, 1) : 0;
                ?>
                <tr>
                  <td><strong><?= date('d M Y (D)', strtotime($ah['attendance_date'])) ?></strong></td>
                  <td><span class="badge-soft-success"><?= $ah['present_count'] ?> Present</span></td>
                  <td><span class="badge-soft-danger"><?= $ah['absent_count'] ?> Absent</span></td>
                  <td><span class="badge-soft-warning"><?= $ah['late_count'] ?> Late</span></td>
                  <td><?= $ah['total_marked'] ?> Students</td>
                  <td>
                    <div class="d-flex align-items-center gap-2">
                      <div class="progress flex-grow-1" style="height: 6px;">
                        <div class="progress-bar <?= $pct >= 75 ? 'bg-success' : 'bg-danger' ?>" style="width: <?= $pct ?>%"></div>
                      </div>
                      <strong class="small"><?= $pct ?>%</strong>
                    </div>
                  </td>
                </tr>
              <?php endforeach; ?>
            <?php else: ?>
              <tr>
                <td colspan="6" class="text-center py-3 text-muted">No past attendance logs available.</td>
              </tr>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>

  </div>
</main>

<script>
function markAllStatus(status) {
  if (status === 'present') {
    document.querySelectorAll('.att-radio-present').forEach(r => r.checked = true);
  } else if (status === 'absent') {
    document.querySelectorAll('.att-radio-absent').forEach(r => r.checked = true);
  }
}
</script>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
