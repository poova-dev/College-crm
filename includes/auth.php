<?php
/**
 * College CRM - Authentication, Security & Session Management Helpers
 */

require_once __DIR__ . '/../config/constants.php';
require_once __DIR__ . '/../config/db.php';

// Start session if not started
if (session_status() === PHP_SESSION_NONE) {
    // Set secure cookie settings
    ini_set('session.cookie_httponly', 1);
    ini_set('session.use_only_cookies', 1);
    session_start();
}

// Session Timeout Management
if (isset($_SESSION['last_activity']) && (time() - $_SESSION['last_activity'] > SESSION_TIMEOUT)) {
    // Session expired
    session_unset();
    session_destroy();
    session_start();
    $_SESSION['flash_warning'] = 'Your session has expired due to inactivity. Please log in again.';
}
$_SESSION['last_activity'] = time();

/**
 * HTML Output Escaping helper
 */
function e($value): string {
    return htmlspecialchars((string)($value ?? ''), ENT_QUOTES, 'UTF-8');
}

/**
 * Generate or get existing CSRF token
 */
function csrf_token(): string {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

/**
 * Generate CSRF input HTML
 */
function csrf_field(): string {
    return '<input type="hidden" name="csrf_token" value="' . e(csrf_token()) . '">';
}

/**
 * Validate CSRF token from POST request
 */
function validate_csrf(): bool {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $token = $_POST['csrf_token'] ?? '';
        if (empty($token) || !hash_equals($_SESSION['csrf_token'] ?? '', $token)) {
            return false;
        }
    }
    return true;
}

/**
 * Check if user is logged in with specific role
 */
function is_logged_in(?string $role = null): bool {
    if ($role === null) {
        return isset($_SESSION['user_id']) && isset($_SESSION['user_role']);
    }
    return isset($_SESSION['user_id']) && isset($_SESSION['user_role']) && $_SESSION['user_role'] === $role;
}

/**
 * Get current logged in user details array
 */
function current_user(): ?array {
    if (!is_logged_in()) {
        return null;
    }
    return [
        'id'            => $_SESSION['user_id'] ?? null,
        'username'      => $_SESSION['username'] ?? '',
        'name'          => $_SESSION['user_name'] ?? '',
        'email'         => $_SESSION['user_email'] ?? '',
        'role'          => $_SESSION['user_role'] ?? '',
        'department_id' => $_SESSION['department_id'] ?? null,
        'department'    => $_SESSION['department_name'] ?? '',
        'register_no'   => $_SESSION['register_number'] ?? '',
        'roll_no'       => $_SESSION['roll_number'] ?? '',
    ];
}

/**
 * Guard for Admin Dashboard Pages
 */
function require_admin(): void {
    if (!is_logged_in('admin') && !is_logged_in('superadmin')) {
        $_SESSION['flash_error'] = 'Access restricted to administrators. Please log in.';
        header('Location: ../login.php?role=admin');
        exit;
    }
}

/**
 * Guard for Teacher Dashboard Pages
 */
function require_teacher(): void {
    if (!is_logged_in('teacher')) {
        $_SESSION['flash_error'] = 'Access restricted to faculty members. Please log in.';
        header('Location: ../login.php?role=teacher');
        exit;
    }
}

/**
 * Guard for Student Dashboard Pages
 */
function require_student(): void {
    if (!is_logged_in('student')) {
        $_SESSION['flash_error'] = 'Access restricted to registered students. Please log in.';
        header('Location: ../login.php?role=student');
        exit;
    }
}

/**
 * Flash message setter
 */
function set_flash(string $type, string $message): void {
    $_SESSION['flash_' . $type] = $message;
}

/**
 * Flash message renderer
 */
function render_flash(): string {
    $html = '';
    $types = [
        'success' => ['bg' => 'alert-success', 'icon' => 'fa-check-circle'],
        'error'   => ['bg' => 'alert-danger',  'icon' => 'fa-exclamation-circle'],
        'warning' => ['bg' => 'alert-warning', 'icon' => 'fa-exclamation-triangle'],
        'info'    => ['bg' => 'alert-info',    'icon' => 'fa-info-circle']
    ];

    foreach ($types as $type => $conf) {
        $key = 'flash_' . $type;
        if (!empty($_SESSION[$key])) {
            $msg = e($_SESSION[$key]);
            $html .= "<div class='alert {$conf['bg']} alert-dismissible fade show d-flex align-items-center mb-4 shadow-sm' role='alert'>
                <i class='fas {$conf['icon']} me-2 fs-5'></i>
                <div class='flex-grow-1'>{$msg}</div>
                <button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Close'></button>
            </div>";
            unset($_SESSION[$key]);
        }
    }
    return $html;
}
