<?php
// Database Configuration
// Edit these values to match your MySQL setup

define('DB_HOST', 'localhost');
define('DB_USER', 'root');       // Change to your MySQL username
define('DB_PASS', '');           // Change to your MySQL password
define('DB_NAME', 'esti_grading1');

function getConnection() {
    $conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
    if ($conn->connect_error) {
        die('<div style="font-family:Arial;padding:30px;color:#c00;">
            <h3>&#10060; Database Connection Failed</h3>
            <p><strong>Error:</strong> ' . htmlspecialchars($conn->connect_error) . '</p>
            <p><strong>Checklist:</strong></p>
            <ul>
                <li>XAMPP MySQL service is <strong>running</strong> (green in XAMPP Control Panel)</li>
                <li>You imported <code>database.sql</code> into phpMyAdmin</li>
                <li>Database name is <code>' . DB_NAME . '</code></li>
                <li>Username/password in <code>includes/config.php</code> is correct (default: root / blank)</li>
            </ul>
        </div>');
    }
    $conn->set_charset('utf8mb4');
    return $conn;
}
?>
