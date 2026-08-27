<?php
/**
 * College CRM - Faculty Department Students Directory
 */
$page_title = "My Students Directory | " . APP_NAME;
$page_heading = "Department Students Directory";

require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/sidebar.php';

$pdo = get_db();
$dept_id = (int)$current_user['department_id'];

$year_filter = trim($_GET['year'] ?? '');
$search      = trim($_GET['search'] ?? '');

$sql = "SELECT * FROM students WHERE department_id = :dept";
$params = [':dept' => $dept_id];

if (!empty($year_filter)) {
    $sql .= " AND year_of_study = :year";
    $params[':year'] = $year_filter;
}
if (!empty($search)) {
    $sql .= " AND (first_name LIKE :s1 OR last_name LIKE :s2 OR register_number LIKE :s3 OR roll_number LIKE :s4 OR email LIKE :s5)";
    $params[':s1'] = "%{$search}%";
    $params[':s2'] = "%{$search}%";
    $params[':s3'] = "%{$search}%";
    $params[':s4'] = "%{$search}%";
    $params[':s5'] = "%{$search}%";
}

$sql .= " ORDER BY register_number ASC";
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$students = $stmt->fetchAll();
?>

<main class="dash-main">
  <?php require_once __DIR__ . '/includes/topbar.php'; ?>

  <div class="dash-container">
    <?= render_flash() ?>

    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
      <div>
        <h4 class="fw-bold mb-1" style="color: var(--primary);">Enrolled Students Roster</h4>
        <p class="text-muted small mb-0">Department of <strong><?= e($current_user['department']) ?></strong> • Total: <strong><?= count($students) ?></strong> Students</p>
      </div>
      <div>
        <a href="attendance.php" class="btn btn-primary fw-bold" style="background: var(--primary); border: none;">
          <i class="fas fa-calendar-check me-1"></i> Mark Attendance
        </a>
      </div>
    </div>

    <!-- Filter Card -->
    <div class="card-custom mb-4 p-3">
      <form method="GET" action="students.php" class="row g-2 align-items-center">
        <div class="col-md-6">
          <div class="input-group">
            <span class="input-group-text bg-white border-end-0 text-muted"><i class="fas fa-search"></i></span>
            <input type="text" name="search" value="<?= e($search) ?>" class="form-control border-start-0" placeholder="Search by name, register number, roll number...">
          </div>
        </div>
        <div class="col-md-4">
          <select name="year" class="form-select" onchange="this.form.submit()">
            <option value="">-- All Study Years --</option>
            <option value="1st Year" <?= $year_filter === '1st Year' ? 'selected' : '' ?>>1st Year</option>
            <option value="2nd Year" <?= $year_filter === '2nd Year' ? 'selected' : '' ?>>2nd Year</option>
            <option value="3rd Year" <?= $year_filter === '3rd Year' ? 'selected' : '' ?>>3rd Year</option>
          </select>
        </div>
        <div class="col-md-2 d-flex gap-2">
          <button type="submit" class="btn btn-primary flex-grow-1" style="background: var(--primary); border: none;">Search</button>
          <?php if (!empty($search) || !empty($year_filter)): ?>
            <a href="students.php" class="btn btn-outline-secondary" title="Reset Filters"><i class="fas fa-undo"></i></a>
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
              <th>Year & Semester</th>
              <th>Contact Details</th>
              <th>Gender & DOB</th>
              <th>Permanent Address</th>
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
                  </td>
                  <td>
                    <div><strong><?= e($st['year_of_study']) ?></strong></div>
                    <span class="small text-muted"><?= e($st['semester']) ?></span>
                  </td>
                  <td>
                    <div class="small"><i class="fas fa-envelope text-muted me-1"></i> <?= e($st['email']) ?></div>
                    <div class="small"><i class="fas fa-phone text-muted me-1"></i> <?= e($st['phone']) ?></div>
                  </td>
                  <td>
                    <span class="small"><?= e($st['gender']) ?></span><br>
                    <span class="small text-muted"><?= date('d M Y', strtotime($st['dob'])) ?></span>
                  </td>
                  <td class="small text-muted" style="max-width: 250px;">
                    <?= e($st['address']) ?>
                  </td>
                </tr>
              <?php endforeach; ?>
            <?php else: ?>
              <tr>
                <td colspan="7" class="text-center py-5 text-muted">
                  <i class="fas fa-users-slash fs-2 mb-2 d-block"></i>
                  No students found in your department matching the filter criteria.
                </td>
              </tr>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>

  </div>
</main>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
