<?php
/**
 * College CRM - Comprehensive Admin Dashboard
 */
$page_title = "Admin Dashboard | " . APP_NAME;
$page_heading = "System Overview & Analytics";

require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/sidebar.php';

$pdo = get_db();

// 1. Fetch Real KPI Counts
$total_students    = $pdo->query("SELECT COUNT(*) FROM students")->fetchColumn();
$total_teachers    = $pdo->query("SELECT COUNT(*) FROM teachers")->fetchColumn();
$total_departments = $pdo->query("SELECT COUNT(*) FROM departments")->fetchColumn();
$total_books       = $pdo->query("SELECT COUNT(*) FROM books")->fetchColumn();
$total_notices     = $pdo->query("SELECT COUNT(*) FROM notices")->fetchColumn();
$total_exams       = $pdo->query("SELECT COUNT(*) FROM exam_schedules")->fetchColumn();

// 2. Fetch Recent 6 Enrolled Students
$recent_students = $pdo->query("SELECT s.*, d.name as dept_name FROM students s JOIN departments d ON s.department_id = d.id ORDER BY s.id DESC LIMIT 6")->fetchAll();

// 3. Fetch Recent 5 Notices
$recent_notices = $pdo->query("SELECT * FROM notices ORDER BY is_pinned DESC, created_at DESC LIMIT 5")->fetchAll();

// 4. Fetch Department Student Breakdown
$dept_stats = $pdo->query("SELECT d.name, d.code, COUNT(s.id) as student_count FROM departments d LEFT JOIN students s ON s.department_id = d.id GROUP BY d.id ORDER BY student_count DESC")->fetchAll();
?>

<!-- Main Content -->
<main class="dash-main">
  <?php require_once __DIR__ . '/includes/topbar.php'; ?>

  <div class="dash-container">
    <?= render_flash() ?>

    <!-- Welcome Banner -->
    <div class="card-custom border-0 p-4 mb-4" style="background: linear-gradient(135deg, var(--primary) 0%, #1e40af 100%); color: #ffffff;">
      <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
        <div>
          <span class="badge bg-warning text-dark fw-bold mb-2"><i class="fas fa-crown me-1"></i> Admin Control Suite</span>
          <h3 class="fw-bold text-white mb-1">Welcome back, <?= e($current_user['name']) ?>!</h3>
          <p class="text-white-50 mb-0 small">Overview of <?= e(COLLEGE_NAME) ?> CRM operations and student records.</p>
        </div>
        <div class="d-flex gap-2">
          <a href="student_management.php?action=add" class="btn btn-warning fw-bold text-dark btn-sm px-3 py-2">
            <i class="fas fa-user-plus me-1"></i> Add Student
          </a>
          <a href="notices.php" class="btn btn-light fw-bold text-primary btn-sm px-3 py-2">
            <i class="fas fa-bullhorn me-1"></i> Post Notice
          </a>
        </div>
      </div>
    </div>

    <!-- KPI Metric Cards Grid -->
    <div class="row g-3 mb-4">
      <div class="col-sm-6 col-xl-4">
        <div class="kpi-card">
          <div class="kpi-info">
            <h6>Total Students</h6>
            <h2><?= number_format($total_students) ?></h2>
            <span class="small text-success fw-semibold"><i class="fas fa-check-circle me-1"></i> Active Enrolled</span>
          </div>
          <div class="kpi-icon" style="background: var(--secondary-light); color: var(--secondary);">
            <i class="fas fa-user-graduate"></i>
          </div>
        </div>
      </div>

      <div class="col-sm-6 col-xl-4">
        <div class="kpi-card">
          <div class="kpi-info">
            <h6>Faculty Members</h6>
            <h2><?= number_format($total_teachers) ?></h2>
            <span class="small text-primary fw-semibold"><i class="fas fa-chalkboard-teacher me-1"></i> Teaching Staff</span>
          </div>
          <div class="kpi-icon" style="background: var(--accent-soft); color: var(--accent-hover);">
            <i class="fas fa-chalkboard-teacher"></i>
          </div>
        </div>
      </div>

      <div class="col-sm-6 col-xl-4">
        <div class="kpi-card">
          <div class="kpi-info">
            <h6>Departments</h6>
            <h2><?= number_format($total_departments) ?></h2>
            <span class="small text-info fw-semibold"><i class="fas fa-layer-group me-1"></i> Academic Wings</span>
          </div>
          <div class="kpi-icon" style="background: #e0f2fe; color: #0284c7;">
            <i class="fas fa-university"></i>
          </div>
        </div>
      </div>

      <div class="col-sm-6 col-xl-4">
        <div class="kpi-card">
          <div class="kpi-info">
            <h6>Library Books</h6>
            <h2><?= number_format($total_books) ?></h2>
            <span class="small text-success fw-semibold"><i class="fas fa-book-reader me-1"></i> Catalog Titles</span>
          </div>
          <div class="kpi-icon" style="background: #d1fae5; color: #059669;">
            <i class="fas fa-book"></i>
          </div>
        </div>
      </div>

      <div class="col-sm-6 col-xl-4">
        <div class="kpi-card">
          <div class="kpi-info">
            <h6>Active Notices</h6>
            <h2><?= number_format($total_notices) ?></h2>
            <span class="small text-warning fw-semibold"><i class="fas fa-bell me-1"></i> Circulars Posted</span>
          </div>
          <div class="kpi-icon" style="background: #fef3c7; color: #d97706;">
            <i class="fas fa-bullhorn"></i>
          </div>
        </div>
      </div>

      <div class="col-sm-6 col-xl-4">
        <div class="kpi-card">
          <div class="kpi-info">
            <h6>Exam Schedules</h6>
            <h2><?= number_format($total_exams) ?></h2>
            <span class="small text-danger fw-semibold"><i class="fas fa-calendar-alt me-1"></i> Scheduled Papers</span>
          </div>
          <div class="kpi-icon" style="background: #fee2e2; color: #dc2626;">
            <i class="fas fa-calendar-check"></i>
          </div>
        </div>
      </div>
    </div>

    <!-- Main Content Section: Recent Students & Notices -->
    <div class="row g-4 mb-4">
      <!-- Left Col: Recent Students Table -->
      <div class="col-lg-8">
        <div class="card-custom">
          <div class="card-header-custom">
            <h5 class="m-0"><i class="fas fa-users me-2 text-primary"></i>Recently Registered Students</h5>
            <a href="student_management.php" class="btn btn-sm btn-outline-primary fw-semibold">View All Students &rarr;</a>
          </div>
          <div class="table-responsive">
            <table class="table-custom">
              <thead>
                <tr>
                  <th>Reg No</th>
                  <th>Student Name</th>
                  <th>Department</th>
                  <th>Year</th>
                  <th>Email</th>
                  <th>Action</th>
                </tr>
              </thead>
              <tbody>
                <?php if (count($recent_students) > 0): ?>
                  <?php foreach ($recent_students as $s): ?>
                    <tr>
                      <td><span class="badge bg-primary-subtle text-primary fw-bold"><?= e($s['register_number']) ?></span></td>
                      <td class="fw-semibold text-dark"><?= e($s['first_name'] . ' ' . $s['last_name']) ?></td>
                      <td><?= e($s['dept_name']) ?></td>
                      <td><span class="badge bg-light text-dark border"><?= e($s['year_of_study']) ?></span></td>
                      <td class="text-muted small"><?= e($s['email']) ?></td>
                      <td>
                        <a href="student_management.php?edit=<?= $s['id'] ?>" class="btn btn-sm btn-light border py-0 px-2" title="Edit Student">
                          <i class="fas fa-edit text-primary"></i>
                        </a>
                      </td>
                    </tr>
                  <?php endforeach; ?>
                <?php else: ?>
                  <tr>
                    <td colspan="6" class="text-center py-4 text-muted">No student records found.</td>
                  </tr>
                <?php endif; ?>
              </tbody>
            </table>
          </div>
        </div>

        <!-- Department Distribution Grid -->
        <div class="card-custom">
          <div class="card-header-custom">
            <h5 class="m-0"><i class="fas fa-layer-group me-2 text-primary"></i>Department Enrollment Strength</h5>
            <a href="departments.php" class="btn btn-sm btn-outline-secondary">Manage Depts</a>
          </div>
          <div class="card-body-custom">
            <div class="row g-3">
              <?php foreach ($dept_stats as $ds): ?>
                <div class="col-md-4">
                  <div class="p-3 bg-light rounded-3 border">
                    <div class="d-flex justify-content-between align-items-center mb-1">
                      <span class="fw-bold text-dark"><?= e($ds['name']) ?></span>
                      <span class="badge bg-primary"><?= e($ds['code']) ?></span>
                    </div>
                    <div class="fs-4 fw-bold text-primary"><?= number_format($ds['student_count']) ?> <span class="small text-muted fs-6 font-normal">Students</span></div>
                  </div>
                </div>
              <?php endforeach; ?>
            </div>
          </div>
        </div>
      </div>

      <!-- Right Col: Recent Notices & Quick Links -->
      <div class="col-lg-4">
        <!-- Notices Card -->
        <div class="card-custom">
          <div class="card-header-custom">
            <h5 class="m-0"><i class="fas fa-bullhorn me-2 text-warning"></i>Notice Board Feed</h5>
            <a href="notices.php" class="btn btn-sm btn-outline-warning text-dark fw-bold">+ New</a>
          </div>
          <div class="p-3">
            <?php if (count($recent_notices) > 0): ?>
              <?php foreach ($recent_notices as $rn): ?>
                <div class="p-2 mb-2 rounded bg-light border-start border-3 border-<?= $rn['is_pinned'] ? 'warning' : 'primary' ?>">
                  <div class="d-flex justify-content-between align-items-center mb-1">
                    <span class="badge bg-secondary-subtle text-secondary small" style="font-size: 0.7rem;"><?= e($rn['category']) ?></span>
                    <span class="text-muted" style="font-size: 0.7rem;"><?= date('d M Y', strtotime($rn['created_at'])) ?></span>
                  </div>
                  <h6 class="fw-bold text-dark mb-1" style="font-size: 0.88rem;"><?= e($rn['title']) ?></h6>
                  <p class="text-muted small mb-0"><?= e(mb_strimwidth($rn['content'], 0, 80, '...')) ?></p>
                </div>
              <?php endforeach; ?>
            <?php else: ?>
              <p class="text-muted small text-center my-3">No notices posted yet.</p>
            <?php endif; ?>
          </div>
        </div>

        <!-- Quick System Shortcuts -->
        <div class="card-custom">
          <div class="card-header-custom">
            <h5 class="m-0"><i class="fas fa-bolt me-2 text-primary"></i>Quick Actions</h5>
          </div>
          <div class="p-3 d-grid gap-2">
            <a href="student_management.php" class="btn btn-light text-start border p-2 fw-semibold">
              <i class="fas fa-user-graduate text-primary me-2"></i> Manage Students Roster
            </a>
            <a href="faculty_management.php" class="btn btn-light text-start border p-2 fw-semibold">
              <i class="fas fa-chalkboard-teacher text-success me-2"></i> Manage Faculty Staff
            </a>
            <a href="exam_schedule.php" class="btn btn-light text-start border p-2 fw-semibold">
              <i class="fas fa-calendar-alt text-danger me-2"></i> Update Exam Timetable
            </a>
            <a href="library.php" class="btn btn-light text-start border p-2 fw-semibold">
              <i class="fas fa-book text-info me-2"></i> Manage Library Inventory
            </a>
          </div>
        </div>
      </div>
    </div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
