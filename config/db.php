<?php
/**
 * College CRM - Secure Database Connection (PDO)
 * Configured for InfinityFree / Shared Hosting & Local fallback
 */

require_once __DIR__ . '/constants.php';

// Database Credentials (InfinityFree Configuration)
$db_host = getenv('DB_HOST') ?: 'sql307.infinityfree.com';
$db_port = getenv('DB_PORT') ?: '3306';
$db_name = getenv('DB_NAME') ?: 'if0_42762444_clgdemoproject';
$db_user = getenv('DB_USER') ?: 'if0_42762444';
$db_pass = getenv('DB_PASS') !== false ? getenv('DB_PASS') : 'glqgFM9EeZLVAG';

$dsn = "mysql:host={$db_host};port={$db_port};dbname={$db_name};charset=utf8mb4";

$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
    PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8mb4 COLLATE utf8mb4_unicode_ci"
];

try {
    $pdo = new PDO($dsn, $db_user, $db_pass, $options);
} catch (PDOException $e) {
    // If local setup fallback is needed
    try {
        $local_dsn = "mysql:host=127.0.0.1;port=3306;dbname=college_crm;charset=utf8mb4";
        $pdo = new PDO($local_dsn, 'root', '', $options);
    } catch (PDOException $ex) {
        error_log("Database Connection Error: " . $e->getMessage());
        die("<div style='font-family: sans-serif; padding: 2rem; max-width: 600px; margin: 2rem auto; border: 1px solid #f87171; background: #fef2f2; border-radius: 8px; color: #991b1b;'>
            <h3 style='margin-top: 0;'>⚠️ Database Connection Notice</h3>
            <p>Could not connect to database <code>{$db_name}</code> on <code>{$db_host}</code>.</p>
            <p style='font-size: 0.9em; color: #6b7280;'>Error detail: " . htmlspecialchars($e->getMessage(), ENT_QUOTES, 'UTF-8') . "</p>
            <p style='font-size: 0.9em; color: #6b7280;'>Please check your InfinityFree database credentials and verify that you imported <strong>database/college_crm.sql</strong> in phpMyAdmin.</p>
        </div>");
    }
}

// Global alias for legacy script compatibility
$conn = $pdo;

/**
 * Returns active PDO instance
 * @return PDO
 */
function get_db(): PDO {
    global $pdo;
    return $pdo;
}
