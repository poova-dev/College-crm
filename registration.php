<?php
/**
 * College CRM - Online Student Registration / Admission Application
 */
$page_title = "Online Student Registration | " . COLLEGE_NAME;
require_once __DIR__ . '/includes/header.php';

$pdo = get_db();

// Fetch departments for dropdown
$dept_stmt = $pdo->query("SELECT id, name, code FROM departments ORDER BY name ASC");
$departments = $dept_stmt->fetchAll();
?>

<div class="py-5 bg-light">
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-lg-8">
        
        <!-- Registration Card -->
        <div class="card border-0 shadow rounded-4 overflow-hidden">
          <div class="card-header bg-primary text-white p-4" style="background: var(--primary) !important;">
            <div class="d-flex align-items-center gap-3">
              <div class="college-logo-icon" style="width: 48px; height: 48px;">
                <i class="fas fa-user-plus"></i>
              </div>
              <div>
                <h4 class="fw-bold mb-1 text-white">Student Online Admission & Registration</h4>
                <p class="text-white-50 small mb-0">Academic Year <?= e(ACADEMIC_YEAR) ?> • Enrollment Portal</p>
              </div>
            </div>
          </div>

          <div class="card-body p-4 p-md-5">
            <?= render_flash() ?>

            <form action="register.php" method="POST" class="needs-validation">
              <?= csrf_field() ?>

              <h6 class="text-primary fw-bold text-uppercase border-bottom pb-2 mb-3">
                <i class="fas fa-id-card me-1"></i> 1. Personal Information
              </h6>

              <div class="row g-3 mb-4">
                <div class="col-md-6">
                  <label class="form-label fw-semibold small text-muted">First Name <span class="text-danger">*</span></label>
                  <input type="text" name="first_name" class="form-control" placeholder="e.g. Aadhavan" required />
                </div>
                <div class="col-md-6">
                  <label class="form-label fw-semibold small text-muted">Last Name <span class="text-danger">*</span></label>
                  <input type="text" name="last_name" class="form-control" placeholder="e.g. Selvam" required />
                </div>
                <div class="col-md-6">
                  <label class="form-label fw-semibold small text-muted">Date of Birth <span class="text-danger">*</span></label>
                  <input type="date" name="dob" class="form-control" max="<?= date('Y-m-d', strtotime('-15 years')) ?>" required />
                </div>
                <div class="col-md-6">
                  <label class="form-label fw-semibold small text-muted">Gender <span class="text-danger">*</span></label>
                  <select name="gender" class="form-select" required>
                    <option value="">-- Select Gender --</option>
                    <option value="Male">Male</option>
                    <option value="Female">Female</option>
                    <option value="Other">Other</option>
                  </select>
                </div>
              </div>

              <h6 class="text-primary fw-bold text-uppercase border-bottom pb-2 mb-3">
                <i class="fas fa-phone me-1"></i> 2. Contact & Address Details
              </h6>

              <div class="row g-3 mb-4">
                <div class="col-md-6">
                  <label class="form-label fw-semibold small text-muted">Email Address <span class="text-danger">*</span></label>
                  <input type="email" name="email" class="form-control" placeholder="student@example.com" required />
                </div>
                <div class="col-md-6">
                  <label class="form-label fw-semibold small text-muted">Phone Number <span class="text-danger">*</span></label>
                  <input type="tel" name="phone" class="form-control" pattern="[0-9]{10}" placeholder="10-digit mobile number" required />
                </div>
                <div class="col-12">
                  <label class="form-label fw-semibold small text-muted">Permanent Address <span class="text-danger">*</span></label>
                  <textarea name="address" class="form-control" rows="3" placeholder="Door No, Street name, City, District & Pincode" required></textarea>
                </div>
              </div>

              <h6 class="text-primary fw-bold text-uppercase border-bottom pb-2 mb-3">
                <i class="fas fa-graduation-cap me-1"></i> 3. Academic & Portal Credentials
              </h6>

              <div class="row g-3 mb-4">
                <div class="col-md-6">
                  <label class="form-label fw-semibold small text-muted">Department <span class="text-danger">*</span></label>
                  <select name="department_id" class="form-select" required>
                    <option value="">-- Select Department --</option>
                    <?php foreach ($departments as $d): ?>
                      <option value="<?= $d['id'] ?>"><?= e($d['name']) ?> (<?= e($d['code']) ?>)</option>
                    <?php endforeach; ?>
                  </select>
                </div>
                <div class="col-md-6">
                  <label class="form-label fw-semibold small text-muted">Year of Study <span class="text-danger">*</span></label>
                  <select name="year_of_study" class="form-select" required>
                    <option value="1st Year">1st Year (Semester 1)</option>
                    <option value="2nd Year">2nd Year (Semester 3)</option>
                    <option value="3rd Year">3rd Year (Semester 5)</option>
                  </select>
                </div>
                <div class="col-md-6">
                  <label class="form-label fw-semibold small text-muted">Register / Admission Roll No <span class="text-danger">*</span></label>
                  <input type="text" name="register_number" class="form-control" placeholder="e.g. 24CS050" required />
                </div>
                <div class="col-md-6">
                  <label class="form-label fw-semibold small text-muted">Portal Login Password <span class="text-danger">*</span></label>
                  <input type="password" name="password" class="form-control" placeholder="Minimum 6 characters" minlength="6" required />
                </div>
              </div>

              <div class="form-check mb-4">
                <input class="form-check-input" type="checkbox" id="declaration" required>
                <label class="form-check-label small text-muted" for="declaration">
                  I hereby declare that all information furnished above is genuine and accurate to the best of my knowledge.
                </label>
              </div>

              <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
                <a href="index.php" class="btn btn-outline-secondary">
                  <i class="fas fa-arrow-left me-1"></i> Back to Home
                </a>
                <button type="submit" class="btn btn-primary fw-bold px-4 py-2" style="background: var(--primary); border: none;">
                  <i class="fas fa-paper-plane me-1"></i> Submit Registration
                </button>
              </div>
            </form>

          </div>
        </div>

      </div>
    </div>
  </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
