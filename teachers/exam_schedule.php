<?php
/**
 * College CRM - Faculty Exam Timetable Viewer
 */
$page_title = "Exam Timetable | " . APP_NAME;
$page_heading = "Examinations Timetable";

require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/sidebar.php';

$pdo = get_db();
$dept_id = (int)$current_user['department_id'];

// Fetch Exam Schedules for teacher's department and other departments
$stmt = $pdo->prepare("SELECT e.*, d.name as dept_name, d.code as dept_code FROM exam_schedules e JOIN departments d ON e.department_id = d.id WHERE e.department_id = ? ORDER BY e.exam_date ASC, e.start_time ASC");
$stmt->execute([$dept_id]);
$dept_exams = $stmt->fetchAll();

$all_stmt = $pdo->prepare("SELECT e.*, d.name as dept_name, d.code as dept_code FROM exam_schedules e JOIN departments d ON e.department_id = d.id WHERE e.department_id != ? ORDER BY e.exam_date ASC LIMIT 10");
$all_stmt->execute([$dept_id]);
$other_exams = $all_stmt->fetchAll();
?>

<main class="dash-main">
  <?php require_once __DIR__ . '/includes/topbar.php'; ?>

  <div class="dash-container">
    <?= render_flash() ?>

    <div class="mb-4">
      <h4 class="fw-bold mb-1" style="color: var(--primary);">Department Examination Schedule</h4>
      <p class="text-muted small mb-0">Official timetable for <strong>Department of <?= e($current_user['department']) ?></strong></p>
    </div>

    <!-- Department Exams Table -->
    <div class="card-custom mb-4">
      <div class="card-header-custom">
        <h5 class="m-0 text-primary"><i class="fas fa-calendar-alt me-2"></i><?= e($current_user['department']) ?> Exam Papers</h5>
      </div>
      <div class="table-responsive">
        <table class="table-custom">
          <thead>
            <tr>
              <th>#</th>
              <th>Subject Name</th>
              <th>Subject Code</th>
              <th>Semester</th>
              <th>Exam Date</th>
              <th>Timing Slot</th>
              <th>Assigned Hall</th>
            </tr>
          </thead>
          <tbody>
            <?php if (count($dept_exams) > 0): ?>
              <?php $i = 1; foreach ($dept_exams as $ex): ?>
                <tr>
                  <td class="text-muted fw-bold"><?= $i++ ?></td>
                  <td class="fw-bold text-dark"><?= e($ex['subject_name']) ?></td>
                  <td><span class="badge bg-secondary-subtle text-secondary"><?= e($ex['subject_code']) ?></span></td>
                  <td><span class="badge bg-light text-dark border"><?= e($ex['semester']) ?></span></td>
                  <td><strong><?= date('d M Y (D)', strtotime($ex['exam_date'])) ?></strong></td>
                  <td class="small text-muted">
                    <i class="far fa-clock text-warning me-1"></i>
                    <?= date('h:i A', strtotime($ex['start_time'])) ?> – <?= date('h:i A', strtotime($ex['end_time'])) ?>
                  </td>
                  <td><span class="badge bg-info-subtle text-dark border"><?= e($ex['room_number']) ?></span></td>
                </tr>
              <?php endforeach; ?>
            <?php else: ?>
              <tr>
                <td colspan="7" class="text-center py-4 text-muted">No examination papers currently scheduled for your department.</td>
              </tr>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>

    <!-- Other Departments Exam Schedule Reference -->
    <div class="card-custom">
      <div class="card-header-custom">
        <h5 class="m-0 text-secondary"><i class="fas fa-university me-2"></i>Other Departments Examination Reference</h5>
      </div>
      <div class="table-responsive">
        <table class="table-custom">
          <thead>
            <tr>
              <th>Department</th>
              <th>Subject</th>
              <th>Code</th>
              <th>Semester</th>
              <th>Date</th>
              <th>Hall</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($other_exams as $oe): ?>
              <tr>
                <td><span class="badge bg-light text-dark border"><?= e($oe['dept_name']) ?></span></td>
                <td class="fw-semibold"><?= e($oe['subject_name']) ?></td>
                <td><span class="badge bg-secondary-subtle text-secondary"><?= e($oe['subject_code']) ?></span></td>
                <td><?= e($oe['semester']) ?></td>
                <td><?= date('d M Y', strtotime($oe['exam_date'])) ?></td>
                <td><?= e($oe['room_number']) ?></td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </div>

  </div>
</main>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
