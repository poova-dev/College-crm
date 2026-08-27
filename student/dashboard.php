<?php
/**
 * College CRM - Student Dashboard
 */
$page_title = "Student Dashboard | " . APP_NAME;
$page_heading = "Student Academic Portal";

require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/sidebar.php';

$pdo = get_db();
$student_id = (int)$current_user['id'];

// 1. Fetch Full Student Info from Database
$st_stmt = $pdo->prepare("SELECT s.*, d.name as dept_name, d.code as dept_code, d.head_of_department FROM students s JOIN departments d ON s.department_id = d.id WHERE s.id = ?");
$st_stmt->execute([$student_id]);
$student = $st_stmt->fetch();

if (!$student) {
    echo "<div class='p-5 text-center'>Student record not found. <a href='logout.php'>Log out</a></div>";
    exit;
}

// 2. Attendance Summary
$att_summary_stmt = $pdo->prepare("
    SELECT 
        COUNT(CASE WHEN status = 'present' THEN 1 END) as present_days,
        COUNT(CASE WHEN status = 'absent' THEN 1 END) as absent_days,
        COUNT(CASE WHEN status = 'late' THEN 1 END) as late_days,
        COUNT(CASE WHEN status = 'on_leave' THEN 1 END) as leave_days,
        COUNT(id) as total_days
    FROM attendance 
    WHERE student_id = ?
");
$att_summary_stmt->execute([$student_id]);
$att_summary = $att_summary_stmt->fetch();

$total_days   = (int)$att_summary['total_days'];
$present_days = (int)$att_summary['present_days'];
$att_percentage = $total_days > 0 ? round(($present_days / $total_days) * 100, 1) : 100.0;

// 3. Upcoming Exams for student's department & semester
$exams_stmt = $pdo->prepare("
    SELECT * FROM exam_schedules 
    WHERE department_id = ? AND exam_date >= CURDATE() 
    ORDER BY exam_date ASC 
    LIMIT 4
");
$exams_stmt->execute([(int)$student['department_id']]);
$upcoming_exams = $exams_stmt->fetchAll();

// 4. Latest Notices for students
$notices_stmt = $pdo->prepare("
    SELECT * FROM notices 
    WHERE target_audience IN ('all', 'students') AND (department_id IS NULL OR department_id = ?)
    ORDER BY is_pinned DESC, created_at DESC 
    LIMIT 4
");
$notices_stmt->execute([(int)$student['department_id']]);
$student_notices = $notices_stmt->fetchAll();

// 5. Recent Attendance Logs
$recent_att_stmt = $pdo->prepare("
    SELECT a.*, t.name as teacher_name 
    FROM attendance a 
    LEFT JOIN teachers t ON a.teacher_id = t.id 
    WHERE a.student_id = ? 
    ORDER BY a.attendance_date DESC 
    LIMIT 5
");
$recent_att_stmt->execute([$student_id]);
$recent_att = $recent_att_stmt->fetchAll();
?>

<main class="dash-main">
  <?php require_once __DIR__ . '/includes/topbar.php'; ?>

  <div class="dash-container">
    <?= render_flash() ?>

    <!-- Welcome Banner -->
    <div class="card-custom border-0 p-4 mb-4" style="background: linear-gradient(135deg, #059669 0%, #047857 100%); color: #ffffff;">
      <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
        <div>
          <span class="badge bg-warning text-dark fw-bold mb-2"><i class="fas fa-id-card me-1"></i> Register No: <?= e($student['register_number']) ?></span>
          <h3 class="fw-bold text-white mb-1">Welcome, <?= e($student['first_name'] . ' ' . $student['last_name']) ?>!</h3>
          <p class="text-white-50 mb-0 small"><?= e($student['year_of_study']) ?> • Department of <?= e($student['dept_name']) ?> (<?= e($student['dept_code']) ?>)</p>
        </div>
        <div class="d-flex gap-2">
          <a href="attendance.php" class="btn btn-warning fw-bold text-dark btn-sm px-3 py-2">
            <i class="fas fa-user-check me-1"></i> My Attendance
          </a>
          <a href="exam_schedule.php" class="btn btn-light fw-bold text-success btn-sm px-3 py-2">
            <i class="fas fa-calendar-alt me-1"></i> Exam Timetable
          </a>
        </div>
      </div>
    </div>

    <!-- Quick Stats Cards Grid -->
    <div class="row g-3 mb-4">
      <div class="col-sm-6 col-xl-3">
        <div class="kpi-card">
          <div class="kpi-info">
            <h6>Attendance Rate</h6>
            <h2><?= $att_percentage ?>%</h2>
            <span class="small <?= $att_percentage >= 75 ? 'text-success' : 'text-danger' ?> fw-semibold">
              <i class="fas <?= $att_percentage >= 75 ? 'fa-check-circle' : 'fa-exclamation-circle' ?> me-1"></i>
              <?= $att_percentage >= 75 ? 'Eligible for Exams' : 'Low Attendance Alert' ?>
            </span>
          </div>
          <div class="kpi-icon" style="background: #d1fae5; color: #059669;">
            <i class="fas fa-percentage"></i>
          </div>
        </div>
      </div>

      <div class="col-sm-6 col-xl-3">
        <div class="kpi-card">
          <div class="kpi-info">
            <h6>Classes Attended</h6>
            <h2><?= $present_days ?> / <?= $total_days ?></h2>
            <span class="small text-primary fw-semibold"><i class="fas fa-calendar-check me-1"></i> Working Sessions</span>
          </div>
          <div class="kpi-icon" style="background: var(--secondary-light); color: var(--secondary);">
            <i class="fas fa-user-check"></i>
          </div>
        </div>
      </div>

      <div class="col-sm-6 col-xl-3">
        <div class="kpi-card">
          <div class="kpi-info">
            <h6>Current Semester</h6>
            <h2 style="font-size: 1.5rem;"><?= e($student['semester']) ?></h2>
            <span class="small text-info fw-semibold"><i class="fas fa-graduation-cap me-1"></i> <?= e($student['year_of_study']) ?></span>
          </div>
          <div class="kpi-icon" style="background: #e0f2fe; color: #0284c7;">
            <i class="fas fa-book-open"></i>
          </div>
        </div>
      </div>

      <div class="col-sm-6 col-xl-3">
        <div class="kpi-card">
          <div class="kpi-info">
            <h6>Upcoming Papers</h6>
            <h2><?= count($upcoming_exams) ?></h2>
            <span class="small text-danger fw-semibold"><i class="fas fa-clock me-1"></i> Scheduled Exams</span>
          </div>
          <div class="kpi-icon" style="background: #fee2e2; color: #dc2626;">
            <i class="fas fa-calendar-alt"></i>
          </div>
        </div>
      </div>
    </div>

    <!-- Main Section: Profile Card & Quick Info -->
    <div class="row g-4 mb-4">
      <!-- Left: Comprehensive Student Profile Card -->
      <div class="col-lg-6">
        <div class="card-custom h-100 p-4">
          <h5 class="fw-bold text-primary mb-3 border-bottom pb-2">
            <i class="fas fa-id-badge me-2"></i>Official Student Profile
          </h5>
          
          <div class="row g-3">
            <div class="col-sm-6">
              <div class="text-muted small">Full Legal Name</div>
              <div class="fw-bold text-dark"><?= e($student['first_name'] . ' ' . $student['last_name']) ?></div>
            </div>
            <div class="col-sm-6">
              <div class="text-muted small">Register Number</div>
              <div class="fw-bold text-primary"><?= e($student['register_number']) ?></div>
            </div>
            <div class="col-sm-6">
              <div class="text-muted small">Roll Number</div>
              <div class="fw-bold text-dark"><?= e($student['roll_number']) ?></div>
            </div>
            <div class="col-sm-6">
              <div class="text-muted small">Department</div>
              <div class="fw-bold text-dark"><?= e($student['dept_name']) ?></div>
            </div>
            <div class="col-sm-6">
              <div class="text-muted small">Date of Birth</div>
              <div class="fw-semibold text-dark"><?= date('d M Y', strtotime($student['dob'])) ?></div>
            </div>
            <div class="col-sm-6">
              <div class="text-muted small">Gender</div>
              <div class="fw-semibold text-dark"><?= e($student['gender']) ?></div>
            </div>
            <div class="col-sm-6">
              <div class="text-muted small">Email Address</div>
              <div class="fw-semibold text-dark"><?= e($student['email']) ?></div>
            </div>
            <div class="col-sm-6">
              <div class="text-muted small">Mobile Phone</div>
              <div class="fw-semibold text-dark"><?= e($student['phone']) ?></div>
            </div>
            <div class="col-12">
              <div class="text-muted small">Permanent Residential Address</div>
              <div class="text-dark small"><?= e($student['address']) ?></div>
            </div>
            <div class="col-sm-6">
              <div class="text-muted small">Date of Admission</div>
              <div class="fw-semibold text-dark"><?= date('d M Y', strtotime($student['admission_date'])) ?></div>
            </div>
            <div class="col-sm-6">
              <div class="text-muted small">Head of Department</div>
              <div class="fw-semibold text-dark"><?= e($student['head_of_department'] ?? 'HOD') ?></div>
            </div>
          </div>
        </div>
      </div>

      <!-- Right: Upcoming Exams & Recent Attendance -->
      <div class="col-lg-6">
        <!-- Upcoming Exams -->
        <div class="card-custom mb-4">
          <div class="card-header-custom">
            <h5 class="m-0 text-danger"><i class="fas fa-calendar-check me-2"></i>Upcoming Semester Exams</h5>
            <a href="exam_schedule.php" class="btn btn-sm btn-outline-danger">Full Schedule &rarr;</a>
          </div>
          <div class="table-responsive">
            <table class="table-custom">
              <thead>
                <tr>
                  <th>Subject</th>
                  <th>Date & Time</th>
                  <th>Room</th>
                </tr>
              </thead>
              <tbody>
                <?php if (count($upcoming_exams) > 0): ?>
                  <?php foreach ($upcoming_exams as $ex): ?>
                    <tr>
                      <td>
                        <div class="fw-bold text-dark"><?= e($ex['subject_name']) ?></div>
                        <span class="badge bg-secondary-subtle text-secondary small"><?= e($ex['subject_code']) ?></span>
                      </td>
                      <td class="small">
                        <strong><?= date('d M Y', strtotime($ex['exam_date'])) ?></strong><br>
                        <span class="text-muted"><?= date('h:i A', strtotime($ex['start_time'])) ?></span>
                      </td>
                      <td><span class="badge bg-info-subtle text-dark border"><?= e($ex['room_number']) ?></span></td>
                    </tr>
                  <?php endforeach; ?>
                <?php else: ?>
                  <tr>
                    <td colspan="3" class="text-center py-3 text-muted">No upcoming exams scheduled.</td>
                  </tr>
                <?php endif; ?>
              </tbody>
            </table>
          </div>
        </div>

        <!-- Recent Attendance Activity -->
        <div class="card-custom">
          <div class="card-header-custom">
            <h5 class="m-0 text-success"><i class="fas fa-history me-2"></i>Recent Attendance Logs</h5>
            <a href="attendance.php" class="btn btn-sm btn-outline-success">View All Logs &rarr;</a>
          </div>
          <div class="table-responsive">
            <table class="table-custom">
              <thead>
                <tr>
                  <th>Date</th>
                  <th>Status</th>
                  <th>Remarks</th>
                </tr>
              </thead>
              <tbody>
                <?php if (count($recent_att) > 0): ?>
                  <?php foreach ($recent_att as $ra): ?>
                    <?php
                      $status_badge = match($ra['status']) {
                        'present'  => 'badge-soft-success',
                        'absent'   => 'badge-soft-danger',
                        'late'     => 'badge-soft-warning',
                        'on_leave' => 'badge-soft-info',
                        default    => 'badge-soft-primary'
                      };
                    ?>
                    <tr>
                      <td><strong><?= date('d M Y', strtotime($ra['attendance_date'])) ?></strong></td>
                      <td><span class="<?= $status_badge ?> text-uppercase"><?= e($ra['status']) ?></span></td>
                      <td class="small text-muted"><?= e($ra['remarks'] ?: '—') ?></td>
                    </tr>
                  <?php endforeach; ?>
                <?php else: ?>
                  <tr>
                    <td colspan="3" class="text-center py-3 text-muted">No attendance marked yet.</td>
                  </tr>
                <?php endif; ?>
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </div>

    <!-- Notices Feed for Students -->
    <div class="card-custom">
      <div class="card-header-custom">
        <h5 class="m-0"><i class="fas fa-bullhorn me-2 text-warning"></i>Student Announcements & Circulars</h5>
        <a href="notices.php" class="btn btn-sm btn-outline-primary">View All &rarr;</a>
      </div>
      <div class="p-3">
        <div class="row g-3">
          <?php foreach ($student_notices as $sn): ?>
            <div class="col-md-6">
              <div class="p-3 rounded bg-light border-start border-3 border-<?= $sn['is_pinned'] ? 'warning' : 'primary' ?> h-100">
                <div class="d-flex justify-content-between align-items-center mb-1">
                  <span class="badge bg-secondary-subtle text-secondary small"><?= e($sn['category']) ?></span>
                  <span class="text-muted small"><?= date('d M Y', strtotime($sn['created_at'])) ?></span>
                </div>
                <h6 class="fw-bold text-dark mb-1"><?= e($sn['title']) ?></h6>
                <p class="text-muted small mb-0"><?= e(mb_strimwidth($sn['content'], 0, 110, '...')) ?></p>
              </div>
            </div>
          <?php endforeach; ?>
        </div>
      </div>
    </div>

  </div>
</main>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
