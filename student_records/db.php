<?php
// db.php - centralized database connection (XAMPP default settings)
$host = "localhost";
$user = "root";
$pass = "";
$dbname = "school_db";

// Report errors through return values so we can check them ourselves
mysqli_report(MYSQLI_REPORT_OFF);

$conn = mysqli_connect($host, $user, $pass, $dbname);

if (!$conn) {
    die("Database connection failed: " . mysqli_connect_error());
}

mysqli_set_charset($conn, "utf8mb4");

// Sanitize text with htmlspecialchars().
// The last argument (false) prevents already-sanitized text from being encoded twice.
function clean($value) {
    return htmlspecialchars(trim($value), ENT_QUOTES, "UTF-8", false);
}
    