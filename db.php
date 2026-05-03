<?php
// ============================================
// db.php - Database Connection
// ============================================
// All other files include this to get $conn.
// Change the credentials below to match your setup.
// ============================================

define('DB_HOST', 'localhost');
define('DB_USER', 'root');       // Your MySQL username
define('DB_PASS', '');           // Your MySQL password
define('DB_NAME', 'asset_manager');

// Create a MySQLi connection
$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

// Check for connection errors
if ($conn->connect_error) {
    // Stop execution and show a clear error message
    die("<h3 style='color:red;font-family:sans-serif;padding:20px;'>
        ❌ Database connection failed: " . $conn->connect_error . "
        <br><small>Check db.php credentials.</small>
    </h3>");
}

// Set character encoding to UTF-8 for safety
$conn->set_charset("utf8");
?>