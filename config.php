<?php 
 
// Database configuration (adjust according to your mySQL setup) 
define('DB_HOST', 'localhost'); 
define('DB_USER', 'root'); 
define('DB_PASS', 'root'); 
define('DB_NAME', 'codexworld_db'); 
 
// Base URL (adjust if necessary) 
define('BASE_URL', 'http://localhost/secure_login_system_with_php/'); 
 
// Mail settings: when using localhost, ensure a mailer is configured or use SMTP in production 
define('MAIL_FROM', 'no-reply@example.com'); 
 
// Start session 
if (session_status() === PHP_SESSION_NONE) { 
    session_start(); 
} 
 
// Create mysqli connection 
function db_connect() { 
    $conn = new mysqli("localhost", "root", "", "codexworld_db", 3307);

    if ($conn->connect_errno) { 
        die('Database connection failed: ' . $conn->connect_error); 
    } 

    // set charset 
    $conn->set_charset('utf8mb4'); 

    return $conn; 
}

 
// Helper: sanitize input 
function e($str) { 
    return htmlspecialchars($str, ENT_QUOTES, 'UTF-8'); 
} 
 
?>

