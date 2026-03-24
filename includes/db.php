<?php
// ─── Database Configuration ───────────────────────────────────
// Edit these values to match your local XAMPP / WAMP setup
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');           // default XAMPP password is empty
define('DB_NAME', 'amazon_db');

$conn = mysqli_connect(DB_HOST, DB_USER, DB_PASS, DB_NAME);

if (!$conn) {
    die('<div style="font-family:Arial;color:red;padding:20px;">
        <h2>❌ Database Connection Failed</h2>
        <p>' . mysqli_connect_error() . '</p>
        <p>Make sure XAMPP is running and you have imported <code>sql/amazon_db.sql</code> in phpMyAdmin.</p>
    </div>');
}

mysqli_set_charset($conn, 'utf8');
?>
