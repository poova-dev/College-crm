<?php
/**
 * College CRM - Modern Public Homepage
 */
$page_title = "Welcome to Government Arts & Science College | College CRM";
require_once __DIR__ . '/includes/header.php';

$pdo = get_db();

// Fetch latest pinned and general notices
$stmt = $pdo->query("SELECT * FROM notices WHERE target_audience IN ('all', 'students') ORDER BY is_pinned DESC, created_at DESC LIMIT 4");
$notices = $stmt->fetchAll();

// Fetch all departments
$dept_stmt = $pdo->query("SELECT d.*, COUNT(s.id) as student_count FROM departments d LEFT JOIN students s ON s.department_id = d.id GROUP BY d.id ORDER BY d.id ASC");
$departments = $dept_stmt->fetchAll();

// Fetch featured faculty members
$faculty_stmt = $pdo->query("SELECT t.*, d.name as dept_name FROM teachers t JOIN departments d ON t.department_id = d.id ORDER BY t.id ASC LIMIT 4");
$faculty_members = $faculty_stmt->fetchAll();
?>

<!-- Hero Section -->
<section class="hero-section">
  <div class="container position-relative">
    <div class="row align-items-center">
      <div class="col-lg-7">
        <div class="hero-badge">
          <i class="fas fa-award"></i>
          <span>NAAC 'A' Grade Accredited Institution</span>
        </div>
        <h1 class="hero-title">
          Empowering Minds, <span>Shaping Future</span> Leaders
        </h1>
        <p class="hero-lead">
          Government Arts & Science College offers world-class undergraduate and postgraduate education, state-of-the-art research laboratories, and comprehensive career development.
        </p>
        <div class="hero-cta-group">
          <a href="registration.php" class="btn btn-hero-primary">
            <i class="fas fa-paper-plane"></i> Apply for Admission
          </a>
          <a href="login.php" class="btn btn-hero-outline">
            <i class="fas fa-lock"></i> Student & Staff Portal
          </a>
          <a href="#departments" class="btn btn-hero-outline">
            <i class="fas fa-th-list"></i> Explore Programs
          </a>
        </div>
      </div>
      <div class="col-lg-5 d-none d-lg-block">
        <div class="p-4 rounded-4 text-center" style="background: rgba(255, 255, 255, 0.08); backdrop-filter: blur(12px); border: 1px solid rgba(255, 255, 255, 0.15); box-shadow: 0 20px 40px rgba(0,0,0,0.3);">
          <div class="mb-3 text-warning fs-1"><i class="fas fa-university"></i></div>
          <h4 class="text-white fw-bold mb-2">Admissions Open (<?= e(ACADEMIC_YEAR) ?>)</h4>
          <p class="text-white-50 small mb-4">Undergraduate & Postgraduate Degree Programs in Science, Arts, Commerce & Management.</p>
          <div class="d-grid gap-2">
            <a href="registration.php" class="btn btn-warning fw-bold py-2">
              <i class="fas fa-edit me-1"></i> Register Online
            </a>
            <a href="notices.php" class="btn btn-outline-light py-2">
              <i class="fas fa-bell me-1"></i> View Exam Timetable
            </a>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Quick Stats Bar -->
<div class="container stats-bar">
  <div class="row g-3">
    <div class="col-6 col-md-3">
      <div class="stats-card">
        <div class="stats-icon blue"><i class="fas fa-graduation-cap"></i></div>
        <div class="stats-info">
          <h3>2,500+</h3>
          <p>Active Students</p>
        </div>
      </div>
    </div>
    <div class="col-6 col-md-3">
      <div class="stats-card">
        <div class="stats-icon amber"><i class="fas fa-chalkboard-teacher"></i></div>
        <div class="stats-info">
          <h3>50+</h3>
          <p>Expert Faculty</p>
        </div>
      </div>
    </div>
    <div class="col-6 col-md-3">
      <div class="stats-card">
        <div class="stats-icon emerald"><i class="fas fa-book"></i></div>
        <div class="stats-info">
          <h3>15,000+</h3>
          <p>Library Books</p>
        </div>
      </div>
    </div>
    <div class="col-6 col-md-3">
      <div class="stats-card">
        <div class="stats-icon purple"><i class="fas fa-trophy"></i></div>
        <div class="stats-info">
          <h3>96%</h3>
          <p>Placement & Success</p>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Latest Announcements / Notice Board -->
<section class="section-py">
  <div class="container">
    <div class="row align-items-center mb-4">
      <div class="col-md-8">
        <span class="section-subtitle">Official Updates</span>
        <h2 class="section-title m-0">Campus Notice Board</h2>
      </div>
      <div class="col-md-4 text-md-end mt-3 mt-md-0">
        <a href="notices.php" class="btn btn-outline-primary fw-semibold">
          View All Notices <i class="fas fa-arrow-right ms-1"></i>
        </a>
      </div>
    </div>

    <div class="row g-3">
      <?php foreach ($notices as $n): ?>
        <?php
          $cat_class = match(strtolower($n['category'])) {
            'exam' => 'exam',
            'event' => 'event',
            'academic' => 'academic',
            default => 'general'
          };
          $date_obj = new DateTime($n['created_at']);
        ?>
        <div class="col-lg-6">
          <div class="notice-card h-100">
            <div class="notice-date-badge">
              <span class="day"><?= $date_obj->format('d') ?></span>
              <span class="month"><?= $date_obj->format('M') ?></span>
            </div>
            <div class="notice-body flex-grow-1">
              <div class="d-flex align-items-center justify-content-between">
                <span class="notice-tag <?= $cat_class ?>"><?= e($n['category']) ?></span>
                <?php if ($n['is_pinned']): ?>
                  <span class="badge bg-warning text-dark"><i class="fas fa-thumbtack me-1"></i> Pinned</span>
                <?php endif; ?>
              </div>
              <h5><?= e($n['title']) ?></h5>
              <p><?= e(mb_strimwidth($n['content'], 0, 140, '...')) ?></p>
              <div class="mt-2 text-muted small">
                <i class="fas fa-user-edit me-1"></i> <?= e($n['posted_by']) ?>
              </div>
            </div>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- Academic Departments Section -->
<section id="departments" class="section-py bg-light">
  <div class="container">
    <div class="section-header">
      <span class="section-subtitle">Academic Divisions</span>
      <h2 class="section-title">Explore Our Departments</h2>
      <p class="section-lead">Discover our wide spectrum of departments featuring industry-aligned curriculum and active research.</p>
    </div>

    <div class="row g-4">
      <?php 
        $dept_icons = [
          'Computer Science' => 'fa-laptop-code',
          'Commerce' => 'fa-chart-line',
          'Mathematics' => 'fa-calculator',
          'English' => 'fa-book-open',
          'Physics' => 'fa-atom',
          'Business Administration' => 'fa-briefcase'
        ];
      ?>
      <?php foreach ($departments as $dept): ?>
        <div class="col-md-6 col-lg-4">
          <div class="dept-card">
            <div class="dept-icon">
              <i class="fas <?= $dept_icons[$dept['name']] ?? 'fa-graduation-cap' ?>"></i>
            </div>
            <h4><?= e($dept['name']) ?></h4>
            <p><?= e($dept['description']) ?></p>
            <div class="dept-meta">
              <span><i class="fas fa-user-tie me-1"></i> <?= e($dept['head_of_department'] ?? 'HOD') ?></span>
              <span class="badge bg-primary-subtle text-primary fw-bold"><?= $dept['code'] ?></span>
            </div>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- Faculty Highlights Section -->
<section id="faculty" class="section-py">
  <div class="container">
    <div class="section-header">
      <span class="section-subtitle">Distinguished Mentors</span>
      <h2 class="section-title">Our Faculty Members</h2>
      <p class="section-lead">Learn from accomplished academicians, doctorates, and researchers dedicated to your growth.</p>
    </div>

    <div class="row g-4">
      <?php foreach ($faculty_members as $fac): ?>
        <div class="col-md-6 col-lg-3">
          <div class="faculty-card">
            <div class="faculty-avatar">
              <?= strtoupper(substr($fac['name'], 0, 1)) ?>
            </div>
            <h5><?= e($fac['name']) ?></h5>
            <div class="faculty-role"><?= e($fac['designation']) ?></div>
            <div class="text-muted small mb-2"><i class="fas fa-layer-group me-1"></i> <?= e($fac['dept_name']) ?></div>
            <div class="faculty-qual"><i class="fas fa-graduation-cap me-1"></i> <?= e($fac['qualification']) ?></div>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- Campus Facilities -->
<section class="section-py bg-light">
  <div class="container">
    <div class="section-header">
      <span class="section-subtitle">World-Class Infrastructure</span>
      <h2 class="section-title">Campus Facilities</h2>
      <p class="section-lead">Modern amenities designed to facilitate seamless academic, research, and extracurricular learning.</p>
    </div>

    <div class="row g-4">
      <div class="col-md-6 col-lg-3">
        <div class="card h-100 border-0 shadow-sm rounded-4 p-4 text-center">
          <div class="fs-1 text-primary mb-3"><i class="fas fa-book-reader"></i></div>
          <h5 class="fw-bold mb-2">Central Digital Library</h5>
          <p class="text-muted small">Over 15,000 reference books, e-journals, DELNET access, and high-speed browsing nodes.</p>
          <a href="view_books.php" class="btn btn-sm btn-link text-decoration-none fw-bold mt-auto">Browse Catalog &rarr;</a>
        </div>
      </div>
      <div class="col-md-6 col-lg-3">
        <div class="card h-100 border-0 shadow-sm rounded-4 p-4 text-center">
          <div class="fs-1 text-primary mb-3"><i class="fas fa-microchip"></i></div>
          <h5 class="fw-bold mb-2">Advanced Computing Labs</h5>
          <p class="text-muted small">Dual high-speed internet lease lines, cloud servers, AI workstations, and software dev setups.</p>
        </div>
      </div>
      <div class="col-md-6 col-lg-3">
        <div class="card h-100 border-0 shadow-sm rounded-4 p-4 text-center">
          <div class="fs-1 text-primary mb-3"><i class="fas fa-flask"></i></div>
          <h5 class="fw-bold mb-2">Physics & Science Labs</h5>
          <p class="text-muted small">Fully equipped spectroscopy, laser optics, electronics, and precision measurement suites.</p>
        </div>
      </div>
      <div class="col-md-6 col-lg-3">
        <div class="card h-100 border-0 shadow-sm rounded-4 p-4 text-center">
          <div class="fs-1 text-primary mb-3"><i class="fas fa-futbol"></i></div>
          <h5 class="fw-bold mb-2">Sports & Gymnasium</h5>
          <p class="text-muted small">Expansive athletic track, football ground, basketball court, and indoor badminton arena.</p>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Call to Action Banner -->
<section class="py-5" style="background: linear-gradient(135deg, var(--primary), var(--primary-dark));">
  <div class="container text-center text-white py-4">
    <h2 class="text-white fw-bold mb-3">Begin Your Academic Journey Today</h2>
    <p class="text-white-50 max-w-700 mx-auto mb-4" style="max-width: 650px; font-size: 1.1rem;">
      Admissions for <?= e(ACADEMIC_YEAR) ?> are now open. Submit your application online or access your student portal.
    </p>
    <div class="d-flex justify-content-center gap-3 flex-wrap">
      <a href="registration.php" class="btn btn-warning fw-bold px-4 py-2">
        <i class="fas fa-user-plus me-1"></i> Apply Online
      </a>
      <a href="login.php" class="btn btn-outline-light px-4 py-2">
        <i class="fas fa-sign-in-alt me-1"></i> Staff / Student Login
      </a>
    </div>
  </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
