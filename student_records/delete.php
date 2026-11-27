<?php
// delete.php - confirm, then delete one student record
require "db.php";

$id = (int) ($_GET["id"] ?? 0);

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $stmt = mysqli_prepare($conn, "DELETE FROM students WHERE id = ?");
    if ($stmt) {
        mysqli_stmt_bind_param($stmt, "i", $id);
        if (mysqli_stmt_execute($stmt)) {
            header("Location: view.php");
            exit;
        }
    }
    die("Delete failed: " . clean(mysqli_error($conn)));
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Delete Student</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="box">
        <h1>Delete Student</h1>
        <p>Are you sure you want to delete student #<?= $id ?>?</p>
        <form method="post" action="delete.php?id=<?= $id ?>">
            <button type="submit">Yes, Delete</button>
        </form>
        <p><a href="view.php">Cancel</a></p>
    </div>
</body>
</html>
