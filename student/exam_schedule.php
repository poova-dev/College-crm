<?php
/**
 * College CRM - Student Examination Timetable
 */
$page_title = "My Exam Timetable | " . APP_NAME;
$page_heading = "Examinations Timetable";

require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/sidebar.php';

$pdo = get_db();
$dept_id = (int)$current_user['department_id'];

// Fetch Student's Department Exams
$stmt = $pdo->prepare("
    SELECT e.*, d.name as dept_name, d.code as dept_code 
    FROM exam_schedules e 
    JOIN departments d ON e.department_id = d.id 
    WHERE e.department_id = ? 
    ORDER BY e.exam_date ASC, e.start_time ASC
");
$stmt->execute([$dept_id]);
$my_exams = $stmt->fetchAll();
?>

<main class="dash-main">
  <?php require_once __DIR__ . '/includes/topbar.php'; ?>

  <div class="dash-container">
    <?= render_flash() ?>

    <div class="mb-4">
      <h4 class="fw-bold mb-1" style="color: var(--primary);">Semester Examination Timetable</h4>
      <p class="text-muted small mb-0">Official Examination Schedule for <strong><?= e($current_user['department']) ?></strong></p>
    </div>

    <!-- Exam Schedule Table -->
    <div class="card-custom">
      <div class="card-header-custom">
        <h5 class="m-0 text-danger"><i class="fas fa-calendar-alt me-2"></i>Scheduled Papers</h5>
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
              <th>Exam Timing</th>
              <th>Assigned Hall</th>
            </tr>
          </thead>
          <tbody>
            <?php if (count($my_exams) > 0): ?>
              <?php $i = 1; foreach ($my_exams as $ex): ?>
                <tr>
                  <td class="text-muted fw-bold"><?= $i++ ?></td>
                  <td class="fw-bold text-dark"><?= e($ex['subject_name']) ?></td>
                  <td><span class="badge bg-secondary-subtle text-secondary fw-semibold"><?= e($ex['subject_code']) ?></span></td>
                  <td><span class="badge bg-light text-dark border"><?= e($ex['semester']) ?></span></td>
                  <td><strong><?= date('d M Y (D)', strtotime($ex['exam_date'])) ?></strong></td>
                  <td class="small text-muted">
                    <i class="far fa-clock text-warning me-1"></i>
                    <?= date('h:i A', strtotime($ex['start_time'])) ?> – <?= date('h:i A', strtotime($ex['end_time'])) ?>
                  </td>
                  <td>
                    <span class="badge bg-info-subtle text-dark border"><i class="fas fa-door-open me-1"></i> <?= e($ex['room_number']) ?></span>
                  </td>
                </tr>
              <?php endforeach; ?>
            <?php else: ?>
              <tr>
                <td colspan="7" class="text-center py-5 text-muted">
                  <i class="fas fa-calendar-check fs-2 mb-2 d-block"></i>
                  No examination papers scheduled for your department at this time.
                </td>
              </tr>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>

    <!-- Instructions Card -->
    <div class="card-custom p-4 bg-light border-start border-4 border-warning">
      <h6 class="fw-bold text-dark mb-2"><i class="fas fa-exclamation-triangle text-warning me-2"></i>Important Exam Hall Instructions:</h6>
      <ul class="mb-0 small text-muted">
        <li class="mb-1">Candidates must carry their valid College Identity Card & Hall Ticket into the examination hall.</li>
        <li class="mb-1">Entry into the examination hall is permitted up to 15 minutes before the commencement of the exam.</li>
        <li>Electronic gadgets, smartwatches, and programmable calculators are strictly prohibited.</li>
      </ul>
    </div>

  </div>
</main>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
