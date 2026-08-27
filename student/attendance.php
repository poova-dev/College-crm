<?php
/**
 * College CRM - Student Attendance History & Performance Tracker
 */
$page_title = "My Attendance History | " . APP_NAME;
$page_heading = "Attendance Performance";

require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/sidebar.php';

$pdo = get_db();
$student_id = (int)$current_user['id'];

// 1. Overall Stats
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
$summary = $att_summary_stmt->fetch();

$total   = (int)$summary['total_days'];
$present = (int)$summary['present_days'];
$absent  = (int)$summary['absent_days'];
$late    = (int)$summary['late_days'];
$leave   = (int)$summary['leave_days'];
$pct     = $total > 0 ? round(($present / $total) * 100, 1) : 100.0;

// 2. Full Attendance Log History
$logs_stmt = $pdo->prepare("
    SELECT a.*, t.name as teacher_name, t.designation as teacher_desig
    FROM attendance a
    LEFT JOIN teachers t ON a.teacher_id = t.id
    WHERE a.student_id = ?
    ORDER BY a.attendance_date DESC
");
$logs_stmt->execute([$student_id]);
$attendance_logs = $logs_stmt->fetchAll();
?>

<main class="dash-main">
  <?php require_once __DIR__ . '/includes/topbar.php'; ?>

  <div class="dash-container">
    <?= render_flash() ?>

    <div class="mb-4">
      <h4 class="fw-bold mb-1" style="color: var(--primary);">My Attendance Records & Analytics</h4>
      <p class="text-muted small mb-0">Minimum 75% attendance required for University semester examination eligibility</p>
    </div>

    <!-- Attendance Metric Summary Cards -->
    <div class="row g-3 mb-4">
      <div class="col-sm-6 col-xl-3">
        <div class="kpi-card">
          <div class="kpi-info">
            <h6>Overall Attendance</h6>
            <h2><?= $pct ?>%</h2>
            <span class="small <?= $pct >= 75 ? 'text-success' : 'text-danger' ?> fw-bold">
              <i class="fas <?= $pct >= 75 ? 'fa-check-circle' : 'fa-exclamation-circle' ?> me-1"></i>
              <?= $pct >= 75 ? 'Exam Eligible' : 'Shortage Warning' ?>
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
            <h6>Present Sessions</h6>
            <h2 class="text-success"><?= $present ?> Days</h2>
            <span class="small text-muted font-normal">Out of <?= $total ?> working days</span>
          </div>
          <div class="kpi-icon" style="background: #d1fae5; color: #059669;">
            <i class="fas fa-user-check"></i>
          </div>
        </div>
      </div>

      <div class="col-sm-6 col-xl-3">
        <div class="kpi-card">
          <div class="kpi-info">
            <h6>Absent Days</h6>
            <h2 class="text-danger"><?= $absent ?> Days</h2>
            <span class="small text-muted font-normal">Unexcused absences</span>
          </div>
          <div class="kpi-icon" style="background: #fee2e2; color: #dc2626;">
            <i class="fas fa-user-times"></i>
          </div>
        </div>
      </div>

      <div class="col-sm-6 col-xl-3">
        <div class="kpi-card">
          <div class="kpi-info">
            <h6>Late / On Leave</h6>
            <h2 class="text-warning"><?= $late + $leave ?> Days</h2>
            <span class="small text-muted font-normal"><?= $late ?> Late, <?= $leave ?> Approved Leave</span>
          </div>
          <div class="kpi-icon" style="background: #fef3c7; color: #d97706;">
            <i class="fas fa-clock"></i>
          </div>
        </div>
      </div>
    </div>

    <!-- Attendance Percentage Progress Bar -->
    <div class="card-custom p-4 mb-4">
      <div class="d-flex justify-content-between align-items-center mb-2">
        <h6 class="fw-bold mb-0 text-dark">Semester Attendance Progress Bar</h6>
        <strong class="text-<?= $pct >= 75 ? 'success' : 'danger' ?>"><?= $pct ?>% (Target: 75%+)</strong>
      </div>
      <div class="progress" style="height: 12px; border-radius: 999px;">
        <div class="progress-bar <?= $pct >= 75 ? 'bg-success' : 'bg-danger' ?>" style="width: <?= min(100, $pct) ?>%"></div>
      </div>
    </div>

    <!-- Attendance Full Table -->
    <div class="card-custom">
      <div class="card-header-custom">
        <h5 class="m-0 text-primary"><i class="fas fa-list-alt me-2"></i>Date-by-Date Attendance Log</h5>
      </div>
      <div class="table-responsive">
        <table class="table-custom">
          <thead>
            <tr>
              <th>#</th>
              <th>Attendance Date</th>
              <th>Status</th>
              <th>Marked By (Faculty)</th>
              <th>Remarks / Note</th>
            </tr>
          </thead>
          <tbody>
            <?php if (count($attendance_logs) > 0): ?>
              <?php $i = 1; foreach ($attendance_logs as $log): ?>
                <?php
                  $badge = match($log['status']) {
                    'present'  => 'badge-soft-success',
                    'absent'   => 'badge-soft-danger',
                    'late'     => 'badge-soft-warning',
                    'on_leave' => 'badge-soft-info',
                    default    => 'badge-soft-primary'
                  };
                ?>
                <tr>
                  <td class="text-muted fw-bold"><?= $i++ ?></td>
                  <td><strong><?= date('d M Y (l)', strtotime($log['attendance_date'])) ?></strong></td>
                  <td><span class="<?= $badge ?> text-uppercase fw-bold"><?= e($log['status']) ?></span></td>
                  <td class="small text-muted">
                    <i class="fas fa-chalkboard-teacher me-1"></i>
                    <?= e($log['teacher_name'] ?? 'Class Tutor') ?>
                  </td>
                  <td class="small text-muted"><?= e($log['remarks'] ?: '—') ?></td>
                </tr>
              <?php endforeach; ?>
            <?php else: ?>
              <tr>
                <td colspan="5" class="text-center py-5 text-muted">No attendance logs found for your enrollment yet.</td>
              </tr>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>

  </div>
</main>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
