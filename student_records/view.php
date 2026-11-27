<?php
// view.php - SELECT all students and display them in a table
require "db.php";

$result = mysqli_query($conn, "SELECT id, name, course FROM students ORDER BY id");

if (!$result) {
    die("Query failed: " . clean(mysqli_error($conn)));
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Student Records</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="box">
        <h1>Student Records</h1>
        <p><a href="form.html">+ Add Student</a></p>
        <table>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Course</th>
                <th>Actions</th>
            </tr>
            <?php if (mysqli_num_rows($result) === 0): ?>
                <tr><td colspan="4">No records found.</td></tr>
            <?php endif; ?>
            <?php while ($row = mysqli_fetch_assoc($result)): ?>
                <tr>
                    <td><?= (int) $row["id"] ?></td>
                    <td><?= clean($row["name"]) ?></td>
                    <td><?= clean($row["course"]) ?></td>
                    <td>
                        <a href="update.php?id=<?= (int) $row["id"] ?>">Update</a> |
                        <a href="delete.php?id=<?= (int) $row["id"] ?>">Delete</a>
                    </td>
                </tr>
            <?php endwhile; ?>
        </table>
    </div>
</body>
</html>
