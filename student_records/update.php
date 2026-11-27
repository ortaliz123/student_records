<?php
// update.php - edit one student record
require "db.php";

$id = (int) ($_GET["id"] ?? 0);
$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name = clean($_POST["name"] ?? "");
    $course = clean($_POST["course"] ?? "");

    if ($name === "" || $course === "") {
        $error = "Name and course must not be blank.";
    } elseif (mb_strlen($name) > 100 || mb_strlen($course) > 50) {
        $error = "Name (max 100) or course (max 50) is too long.";
    } else {
        $stmt = mysqli_prepare($conn, "UPDATE students SET name = ?, course = ? WHERE id = ?");
        if ($stmt) {
            mysqli_stmt_bind_param($stmt, "ssi", $name, $course, $id);
            if (mysqli_stmt_execute($stmt)) {
                header("Location: view.php");
                exit;
            }
        }
        $error = "Update failed: " . clean(mysqli_error($conn));
    }
}

$stmt = mysqli_prepare($conn, "SELECT name, course FROM students WHERE id = ?");
if (!$stmt) {
    die("Query failed: " . clean(mysqli_error($conn)));
}
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$student = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

if (!$student) {
    die("Student not found. <a href='view.php'>Back to records</a>");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Update Student</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="box">
        <h1>Update Student</h1>
        <?php if ($error !== ""): ?>
            <p class="error"><?= $error ?></p>
        <?php endif; ?>
        <form method="post" action="update.php?id=<?= $id ?>">
            <label for="name">Student Name</label>
            <input type="text" id="name" name="name" maxlength="100" required value="<?= clean($student["name"]) ?>">

            <label for="course">Course</label>
            <input type="text" id="course" name="course" maxlength="50" required value="<?= clean($student["course"]) ?>">

            <button type="submit">Update Record</button>
        </form>
        <p><a href="view.php">Cancel</a></p>
    </div>
</body>
</html>
