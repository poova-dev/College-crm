<?php
/**
 * College CRM - Teacher Dashboard
 */
$page_title = "Faculty Dashboard | " . APP_NAME;
$page_heading = "Faculty Overview";

require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/sidebar.php';

$pdo = get_db();
$dept_id = (int)$current_user['department_id'];

// 1. Department Student Count
$dept_students_stmt = $pdo->prepare("SELECT COUNT(*) FROM students WHERE department_id = ?");
$dept_students_stmt->execute([$dept_id]);
$dept_students_count = $dept_students_stmt->fetchColumn();

// 2. Today's Attendance Count for this department
$today = date('Y-m-d');
$att_today_stmt = $pdo->prepare("
    SELECT 
        COUNT(CASE WHEN a.status = 'present' THEN 1 END) as present_count,
        COUNT(a.id) as total_marked
    FROM attendance a 
    JOIN students s ON a.student_id = s.id 
    WHERE s.department_id = ? AND a.attendance_date = ?
");
$att_today_stmt->execute([$dept_id, $today]);
$att_today = $att_today_stmt->fetch();

// 3. Upcoming Exams for Department
$exams_stmt = $pdo->prepare("SELECT * FROM exam_schedules WHERE department_id = ? AND exam_date >= CURDATE() ORDER BY exam_date ASC LIMIT 4");
$exams_stmt->execute([$dept_id]);
$upcoming_exams = $exams_stmt->fetchAll();

// 4. Latest Notices
$notices_stmt = $pdo->query("SELECT * FROM notices WHERE target_audience IN ('all', 'teachers') ORDER BY is_pinned DESC, created_at DESC LIMIT 5");
$latest_notices = $notices_stmt->fetchAll();

// 5. Department Students Sample List
$students_sample = $pdo->prepare("SELECT * FROM students WHERE department_id = ? ORDER BY id ASC LIMIT 6");
$students_sample->execute([$dept_id]);
$my_students = $students_sample->fetchAll();
?>

<main class="dash-main">
  <?php require_once __DIR__ . '/includes/topbar.php'; ?>

  <div class="dash-container">
    <?= render_flash() ?>

    <!-- Welcome Banner -->
    <div class="card-custom border-0 p-4 mb-4" style="background: linear-gradient(135deg, #0284c7 0%, #0369a1 100%); color: #ffffff;">
      <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
        <div>
          <span class="badge bg-warning text-dark fw-bold mb-2"><i class="fas fa-chalkboard-teacher me-1"></i> Department of <?= e($current_user['department']) ?></span>
          <h3 class="fw-bold text-white mb-1">Hello, <?= e($current_user['name']) ?>!</h3>
          <p class="text-white-50 mb-0 small">Welcome to your academic faculty workspace. Manage attendance, student records, and schedules.</p>
        </div>
        <div class="d-flex gap-2">
          <a href="attendance.php" class="btn btn-warning fw-bold text-dark btn-sm px-3 py-2">
            <i class="fas fa-calendar-check me-1"></i> Mark Attendance
          </a>
          <a href="notices.php" class="btn btn-light fw-bold text-primary btn-sm px-3 py-2">
            <i class="fas fa-bullhorn me-1"></i> Post Circular
          </a>
        </div>
      </div>
    </div>

    <!-- KPI Metric Cards Grid -->
    <div class="row g-3 mb-4">
      <div class="col-sm-6 col-xl-3">
        <div class="kpi-card">
          <div class="kpi-info">
            <h6>Assigned Students</h6>
            <h2><?= number_format($dept_students_count) ?></h2>
            <span class="small text-primary fw-semibold"><i class="fas fa-users me-1"></i> Department Roster</span>
          </div>
          <div class="kpi-icon" style="background: var(--secondary-light); color: var(--secondary);">
            <i class="fas fa-user-graduate"></i>
          </div>
        </div>
      </div>

      <div class="col-sm-6 col-xl-3">
        <div class="kpi-card">
          <div class="kpi-info">
            <h6>Today's Attendance</h6>
            <h2><?= (int)$att_today['present_count'] ?> / <?= (int)$att_today['total_marked'] ?: $dept_students_count ?></h2>
            <span class="small text-success fw-semibold"><i class="fas fa-check-circle me-1"></i> <?= $today ?></span>
          </div>
          <div class="kpi-icon" style="background: #d1fae5; color: #059669;">
            <i class="fas fa-clipboard-check"></i>
          </div>
        </div>
      </div>

      <div class="col-sm-6 col-xl-3">
        <div class="kpi-card">
          <div class="kpi-info">
            <h6>Upcoming Exams</h6>
            <h2><?= count($upcoming_exams) ?></h2>
            <span class="small text-danger fw-semibold"><i class="fas fa-calendar-alt me-1"></i> Department Papers</span>
          </div>
          <div class="kpi-icon" style="background: #fee2e2; color: #dc2626;">
            <i class="fas fa-calendar-alt"></i>
          </div>
        </div>
      </div>

      <div class="col-sm-6 col-xl-3">
        <div class="kpi-card">
          <div class="kpi-info">
            <h6>Faculty Notices</h6>
            <h2><?= count($latest_notices) ?></h2>
            <span class="small text-warning fw-semibold"><i class="fas fa-bell me-1"></i> Active Circulars</span>
          </div>
          <div class="kpi-icon" style="background: #fef3c7; color: #d97706;">
            <i class="fas fa-bullhorn"></i>
          </div>
        </div>
      </div>
    </div>

    <!-- Main Grid: Students & Notice Feed -->
    <div class="row g-4 mb-4">
      <!-- Left: Department Students -->
      <div class="col-lg-8">
        <div class="card-custom">
          <div class="card-header-custom">
            <h5 class="m-0"><i class="fas fa-user-graduate me-2 text-primary"></i>Department Student Roster</h5>
            <a href="students.php" class="btn btn-sm btn-outline-primary fw-semibold">View All Students &rarr;</a>
          </div>
          <div class="table-responsive">
            <table class="table-custom">
              <thead>
                <tr>
                  <th>Reg No</th>
                  <th>Student Name</th>
                  <th>Year / Semester</th>
                  <th>Contact Email</th>
                  <th>Phone</th>
                </tr>
              </thead>
              <tbody>
                <?php if (count($my_students) > 0): ?>
                  <?php foreach ($my_students as $st): ?>
                    <tr>
                      <td><span class="badge bg-primary-subtle text-primary fw-bold"><?= e($st['register_number']) ?></span></td>
                      <td class="fw-semibold text-dark"><?= e($st['first_name'] . ' ' . $st['last_name']) ?></td>
                      <td>
                        <div><strong><?= e($st['year_of_study']) ?></strong></div>
                        <span class="small text-muted"><?= e($st['semester']) ?></span>
                      </td>
                      <td class="small text-muted"><?= e($st['email']) ?></td>
                      <td class="small text-muted"><?= e($st['phone']) ?></td>
                    </tr>
                  <?php endforeach; ?>
                <?php else: ?>
                  <tr>
                    <td colspan="5" class="text-center py-4 text-muted">No students assigned to your department yet.</td>
                  </tr>
                <?php endif; ?>
              </tbody>
            </table>
          </div>
        </div>

        <!-- Upcoming Exams Table -->
        <div class="card-custom">
          <div class="card-header-custom">
            <h5 class="m-0"><i class="fas fa-clock me-2 text-danger"></i>Upcoming Department Examination Papers</h5>
            <a href="exam_schedule.php" class="btn btn-sm btn-outline-secondary">Full Timetable</a>
          </div>
          <div class="table-responsive">
            <table class="table-custom">
              <thead>
                <tr>
                  <th>Subject</th>
                  <th>Code</th>
                  <th>Semester</th>
                  <th>Date & Time</th>
                  <th>Hall</th>
                </tr>
              </thead>
              <tbody>
                <?php if (count($upcoming_exams) > 0): ?>
                  <?php foreach ($upcoming_exams as $ex): ?>
                    <tr>
                      <td class="fw-bold text-dark"><?= e($ex['subject_name']) ?></td>
                      <td><span class="badge bg-secondary-subtle text-secondary"><?= e($ex['subject_code']) ?></span></td>
                      <td><span class="badge bg-light text-dark border"><?= e($ex['semester']) ?></span></td>
                      <td class="small">
                        <strong><?= date('d M Y', strtotime($ex['exam_date'])) ?></strong><br>
                        <span class="text-muted"><?= date('h:i A', strtotime($ex['start_time'])) ?> – <?= date('h:i A', strtotime($ex['end_time'])) ?></span>
                      </td>
                      <td><span class="badge bg-info-subtle text-dark border"><?= e($ex['room_number']) ?></span></td>
                    </tr>
                  <?php endforeach; ?>
                <?php else: ?>
                  <tr>
                    <td colspan="5" class="text-center py-3 text-muted">No upcoming exams scheduled.</td>
                  </tr>
                <?php endif; ?>
              </tbody>
            </table>
          </div>
        </div>
      </div>

      <!-- Right: Notice Feed & Actions -->
      <div class="col-lg-4">
        <!-- Notice Feed -->
        <div class="card-custom">
          <div class="card-header-custom">
            <h5 class="m-0"><i class="fas fa-bullhorn me-2 text-warning"></i>Circulars & Announcements</h5>
            <a href="notices.php" class="btn btn-sm btn-outline-warning text-dark fw-bold">+ Post</a>
          </div>
          <div class="p-3">
            <?php foreach ($latest_notices as $n): ?>
              <div class="p-2 mb-2 rounded bg-light border-start border-3 border-<?= $n['is_pinned'] ? 'warning' : 'primary' ?>">
                <div class="d-flex justify-content-between align-items-center mb-1">
                  <span class="badge bg-secondary-subtle text-secondary small" style="font-size: 0.7rem;"><?= e($n['category']) ?></span>
                  <span class="text-muted" style="font-size: 0.7rem;"><?= date('d M Y', strtotime($n['created_at'])) ?></span>
                </div>
                <h6 class="fw-bold text-dark mb-1" style="font-size: 0.88rem;"><?= e($n['title']) ?></h6>
                <p class="text-muted small mb-0"><?= e(mb_strimwidth($n['content'], 0, 85, '...')) ?></p>
              </div>
            <?php endforeach; ?>
          </div>
        </div>

        <!-- Quick Actions -->
        <div class="card-custom">
          <div class="card-header-custom">
            <h5 class="m-0"><i class="fas fa-bolt me-2 text-primary"></i>Faculty Tools</h5>
          </div>
          <div class="p-3 d-grid gap-2">
            <a href="attendance.php" class="btn btn-light text-start border p-2 fw-semibold">
              <i class="fas fa-calendar-check text-success me-2"></i> Take Today's Attendance
            </a>
            <a href="students.php" class="btn btn-light text-start border p-2 fw-semibold">
              <i class="fas fa-user-graduate text-primary me-2"></i> View Department Students
            </a>
            <a href="notices.php" class="btn btn-light text-start border p-2 fw-semibold">
              <i class="fas fa-bullhorn text-warning me-2"></i> Post Department Circular
            </a>
            <a href="profile.php" class="btn btn-light text-start border p-2 fw-semibold">
              <i class="fas fa-user-circle text-info me-2"></i> Update My Profile
            </a>
          </div>
        </div>
      </div>
    </div>

  </div>
</main>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
