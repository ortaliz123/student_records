<?php
// process.php - validate, sanitize, and INSERT a student record
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: form.html");
    exit;
}

require "db.php";

$name = clean($_POST["name"] ?? "");
$course = clean($_POST["course"] ?? "");
$success = false;

if ($name === "" || $course === "") {
    $message = "Error: Name and course must not be blank.";
} elseif (mb_strlen($name) > 100 || mb_strlen($course) > 50) {
    $message = "Error: Name (max 100) or course (max 50) is too long.";
} else {
    // Prepared statement protects against SQL injection
    $stmt = mysqli_prepare($conn, "INSERT INTO students (name, course) VALUES (?, ?)");

    if ($stmt) {
        mysqli_stmt_bind_param($stmt, "ss", $name, $course);
        $success = mysqli_stmt_execute($stmt);
    }

    $message = $success
        ? "Success! $name ($course) has been saved."
        : "Error saving record: " . clean(mysqli_error($conn));
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Save Result</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="box">
        <p class="<?= $success ? 'success' : 'error' ?>"><?= $message ?></p>
        <p><a href="form.html">Add another student</a> | <a href="view.php">View all students</a></p>
    </div>
</body>
</html>
