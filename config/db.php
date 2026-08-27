<?php
/**
 * College CRM - Secure Database Connection (PDO)
 * Standardized across environments (Local / Docker / Linux Production)
 */

require_once __DIR__ . '/constants.php';

// Database Credentials (from Environment variables or local defaults)
$db_host = getenv('DB_HOST') ?: '127.0.0.1';
$db_port = getenv('DB_PORT') ?: '3306';
$db_name = getenv('DB_NAME') ?: 'college_crm';
$db_user = getenv('DB_USER') ?: 'root';
$db_pass = getenv('DB_PASS') !== false ? getenv('DB_PASS') : '';

// Optional secondary fallback database name if 'test' or 'KGASC' was used locally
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
    // If 'college_crm' doesn't exist yet, try connecting to 'test' or generic MySQL to assist local setup
    try {
        $fallback_dsn = "mysql:host={$db_host};port={$db_port};dbname=test;charset=utf8mb4";
        $pdo = new PDO($fallback_dsn, $db_user, $db_pass, $options);
    } catch (PDOException $ex) {
        // Safe production error message (does not leak credentials or DB details)
        error_log("Database Connection Error: " . $e->getMessage());
        die("<div style='font-family: sans-serif; padding: 2rem; max-width: 600px; margin: 2rem auto; border: 1px solid #f87171; background: #fef2f2; border-radius: 8px; color: #991b1b;'>
            <h3 style='margin-top: 0;'>⚠️ Database Connection Notice</h3>
            <p>Could not connect to the database <code>{$db_name}</code> on <code>{$db_host}</code>.</p>
            <p style='font-size: 0.9em; color: #6b7280;'>Please verify your MySQL server is running and import <strong>database/college_crm.sql</strong> into your database.</p>
        </div>");
    }
}

// Global alias for compatibility
$conn = $pdo;

/**
 * Returns active PDO instance
 * @return PDO
 */
function get_db(): PDO {
    global $pdo;
    return $pdo;
}
