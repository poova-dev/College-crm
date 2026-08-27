<?php
/**
 * College CRM - Unified Secure Login Portal (Admin / Faculty / Student)
 */
require_once __DIR__ . '/config/constants.php';
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/includes/auth.php';

$pdo = get_db();

// If already logged in, redirect to respective dashboard
if (is_logged_in()) {
    $role = $_SESSION['user_role'] ?? '';
    if ($role === 'admin' || $role === 'superadmin') {
        header('Location: admin/admin_dashboard.php');
        exit;
    } elseif ($role === 'teacher') {
        header('Location: teachers/dashboard.php');
        exit;
    } elseif ($role === 'student') {
        header('Location: student/dashboard.php');
        exit;
    }
}

$active_role = $_GET['role'] ?? 'admin';
if (!in_array($active_role, ['admin', 'teacher', 'student'])) {
    $active_role = 'admin';
}

$error = '';
$success = '';

// Handle Login Submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $selected_role = trim($_POST['login_role'] ?? 'admin');
    $identifier    = trim($_POST['identifier'] ?? '');
    $password      = trim($_POST['password'] ?? '');

    if (empty($identifier) || empty($password)) {
        $error = 'Please provide both your login ID/Email and password.';
    } else {
        if ($selected_role === 'admin') {
            // Admin Login (supports username or email)
            $stmt = $pdo->prepare("SELECT * FROM admins WHERE (username = :id1 OR email = :id2) AND is_active = 1 LIMIT 1");
            $stmt->execute([':id1' => $identifier, ':id2' => $identifier]);
            $admin = $stmt->fetch();

            if ($admin && password_verify($password, $admin['password'])) {
                // Update last login
                $upd = $pdo->prepare("UPDATE admins SET last_login = NOW() WHERE id = ?");
                $upd->execute([$admin['id']]);

                $_SESSION['user_id']   = $admin['id'];
                $_SESSION['username']  = $admin['username'];
                $_SESSION['user_name'] = $admin['full_name'];
                $_SESSION['user_email']= $admin['email'];
                $_SESSION['user_role'] = $admin['role']; // 'admin' or 'superadmin'
                $_SESSION['last_activity'] = time();

                // Compatibility sessions
                $_SESSION['admin'] = $admin['username'];

                header('Location: admin/admin_dashboard.php');
                exit;
            } else {
                $error = 'Invalid Administrator username/email or password.';
            }
        } elseif ($selected_role === 'teacher') {
            // Teacher Login (email or phone)
            $stmt = $pdo->prepare("SELECT t.*, d.name as dept_name FROM teachers t JOIN departments d ON t.department_id = d.id WHERE (t.email = :id1 OR t.phone = :id2) AND t.is_active = 1 LIMIT 1");
            $stmt->execute([':id1' => $identifier, ':id2' => $identifier]);
            $teacher = $stmt->fetch();

            if ($teacher && password_verify($password, $teacher['password'])) {
                $_SESSION['user_id']         = $teacher['id'];
                $_SESSION['user_name']       = $teacher['name'];
                $_SESSION['user_email']      = $teacher['email'];
                $_SESSION['user_role']       = 'teacher';
                $_SESSION['department_id']   = $teacher['department_id'];
                $_SESSION['department_name'] = $teacher['dept_name'];
                $_SESSION['last_activity']   = time();

                // Compatibility sessions
                $_SESSION['teacher'] = $teacher['name'];

                header('Location: teachers/dashboard.php');
                exit;
            } else {
                $error = 'Invalid Faculty Email/Phone or password.';
            }
        } elseif ($selected_role === 'student') {
            // Student Login (register number, roll number, or email)
            $stmt = $pdo->prepare("SELECT s.*, d.name as dept_name FROM students s JOIN departments d ON s.department_id = d.id WHERE (s.register_number = :id1 OR s.roll_number = :id2 OR s.email = :id3) LIMIT 1");
            $stmt->execute([':id1' => $identifier, ':id2' => $identifier, ':id3' => $identifier]);
            $student = $stmt->fetch();

            // Check bcrypt password OR fallback to DOB format 'YYYY-MM-DD' if password match fails
            if ($student && (password_verify($password, $student['password']) || $password === $student['dob'])) {
                $_SESSION['user_id']         = $student['id'];
                $_SESSION['user_name']       = $student['first_name'] . ' ' . $student['last_name'];
                $_SESSION['user_email']      = $student['email'];
                $_SESSION['user_role']       = 'student';
                $_SESSION['register_number'] = $student['register_number'];
                $_SESSION['roll_number']     = $student['roll_number'];
                $_SESSION['department_id']   = $student['department_id'];
                $_SESSION['department_name'] = $student['dept_name'];
                $_SESSION['last_activity']   = time();

                // Compatibility sessions
                $_SESSION['rollNumber']  = $student['roll_number'];
                $_SESSION['studentName'] = $student['first_name'] . ' ' . $student['last_name'];

                header('Location: student/dashboard.php');
                exit;
            } else {
                $error = 'Invalid Student Register No, Email, or Password.';
            }
        }
    }
}

$page_title = "Portal Login | " . COLLEGE_NAME;
require_once __DIR__ . '/includes/header.php';
?>

<div class="py-5" style="background: linear-gradient(135deg, #0f2b48 0%, #1e3a8a 100%); min-height: 82vh;">
  <div class="container py-4">
    <div class="row justify-content-center">
      <div class="col-lg-5 col-md-8">
        
        <!-- Login Card -->
        <div class="card border-0 shadow-lg rounded-4 overflow-hidden">
          <div class="card-header border-0 bg-primary p-4 text-center text-white" style="background: var(--primary-dark) !important;">
            <div class="college-logo-icon mx-auto mb-2" style="width: 48px; height: 48px;">
              <i class="fas fa-lock"></i>
            </div>
            <h4 class="fw-bold mb-1 text-white">College CRM Portal</h4>
            <p class="text-white-50 small mb-0">Secure Unified Authentication Gateway</p>
          </div>

          <div class="card-body p-4 p-md-5">
            <!-- Flash & Error alerts -->
            <?= render_flash() ?>
            <?php if (!empty($error)): ?>
              <div class="alert alert-danger d-flex align-items-center mb-4 shadow-sm" role="alert">
                <i class="fas fa-exclamation-circle me-2 fs-5"></i>
                <div><?= e($error) ?></div>
              </div>
            <?php endif; ?>

            <!-- Role Selector Tabs -->
            <ul class="nav nav-pills nav-fill mb-4 p-1 bg-light rounded-3" id="loginRoleTabs" role="tablist">
              <li class="nav-item" role="presentation">
                <button class="nav-link fw-semibold rounded-2 <?= $active_role === 'admin' ? 'active' : '' ?>" id="admin-tab" type="button" onclick="selectRole('admin')">
                  <i class="fas fa-user-shield me-1"></i> Admin
                </button>
              </li>
              <li class="nav-item" role="presentation">
                <button class="nav-link fw-semibold rounded-2 <?= $active_role === 'teacher' ? 'active' : '' ?>" id="teacher-tab" type="button" onclick="selectRole('teacher')">
                  <i class="fas fa-chalkboard-teacher me-1"></i> Faculty
                </button>
              </li>
              <li class="nav-item" role="presentation">
                <button class="nav-link fw-semibold rounded-2 <?= $active_role === 'student' ? 'active' : '' ?>" id="student-tab" type="button" onclick="selectRole('student')">
                  <i class="fas fa-user-graduate me-1"></i> Student
                </button>
              </li>
            </ul>

            <!-- Login Form -->
            <form method="POST" action="login.php" id="loginForm" class="needs-validation">
              <input type="hidden" name="login_role" id="login_role_input" value="<?= e($active_role) ?>">
              <?= csrf_field() ?>

              <div class="mb-3">
                <label for="identifier" class="form-label fw-bold small text-muted" id="identifierLabel">
                  <?= $active_role === 'admin' ? 'Username or Email' : ($active_role === 'teacher' ? 'Faculty Email / Phone' : 'Register No / Roll No / Email') ?>
                </label>
                <div class="input-group">
                  <span class="input-group-text bg-light border-end-0 text-muted"><i class="fas fa-user"></i></span>
                  <input type="text" name="identifier" id="identifier" class="form-control border-start-0 ps-0" placeholder="Enter your ID" required autofocus>
                </div>
              </div>

              <div class="mb-4">
                <div class="d-flex justify-content-between align-items-center mb-1">
                  <label for="password" class="form-label fw-bold small text-muted mb-0">Password</label>
                  <span class="small text-muted" id="passHint"></span>
                </div>
                <div class="input-group">
                  <span class="input-group-text bg-light border-end-0 text-muted"><i class="fas fa-key"></i></span>
                  <input type="password" name="password" id="password" class="form-control border-start-0 border-end-0 ps-0" placeholder="••••••••" required>
                  <button class="btn btn-light border border-start-0 toggle-password-btn text-muted" type="button" data-target="password">
                    <i class="fas fa-eye"></i>
                  </button>
                </div>
              </div>

              <div class="d-grid mb-3">
                <button type="submit" class="btn btn-primary py-2 fw-bold" style="background: var(--primary); border: none;">
                  <i class="fas fa-sign-in-alt me-1"></i> Sign In to Portal
                </button>
              </div>
            </form>

            <!-- Quick Demo Auto-Fill Helpers -->
            <div class="border-top pt-3 mt-4 text-center">
              <p class="small text-muted fw-bold mb-2">Demo Credentials Quick-Fill:</p>
              <div class="d-flex justify-content-center gap-2 flex-wrap">
                <button type="button" class="btn btn-sm btn-outline-secondary" onclick="fillDemo('admin', 'admin', 'Admin@123')">
                  <i class="fas fa-shield-alt text-danger me-1"></i> Admin Demo
                </button>
                <button type="button" class="btn btn-sm btn-outline-secondary" onclick="fillDemo('teacher', 'ramesh.cs@college.edu', 'Teacher@123')">
                  <i class="fas fa-chalkboard-teacher text-primary me-1"></i> Faculty Demo
                </button>
                <button type="button" class="btn btn-sm btn-outline-secondary" onclick="fillDemo('student', '24CS001', 'Student@123')">
                  <i class="fas fa-user-graduate text-success me-1"></i> Student Demo
                </button>
              </div>
            </div>

            <div class="text-center mt-3">
              <span class="small text-muted">New Student?</span>
              <a href="registration.php" class="small fw-bold text-decoration-none">Apply / Register Online &rarr;</a>
            </div>
          </div>
        </div>

      </div>
    </div>
  </div>
</div>

<script>
function selectRole(role) {
  document.getElementById('login_role_input').value = role;
  
  // Update tab styles
  document.getElementById('admin-tab').classList.remove('active');
  document.getElementById('teacher-tab').classList.remove('active');
  document.getElementById('student-tab').classList.remove('active');
  document.getElementById(role + '-tab').classList.add('active');

  const idLabel = document.getElementById('identifierLabel');
  const idInput = document.getElementById('identifier');
  
  if (role === 'admin') {
    idLabel.innerText = 'Username or Email';
    idInput.placeholder = 'e.g. admin or admin@collegecrm.edu';
  } else if (role === 'teacher') {
    idLabel.innerText = 'Faculty Email Address';
    idInput.placeholder = 'e.g. ramesh.cs@college.edu';
  } else if (role === 'student') {
    idLabel.innerText = 'Register Number or Roll Number';
    idInput.placeholder = 'e.g. 24CS001 or CS2401';
  }
}

function fillDemo(role, username, password) {
  selectRole(role);
  document.getElementById('identifier').value = username;
  document.getElementById('password').value = password;
}

// Initialize placeholder based on current selection
document.addEventListener('DOMContentLoaded', () => {
  const curRole = document.getElementById('login_role_input').value;
  selectRole(curRole);
});
</script>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
