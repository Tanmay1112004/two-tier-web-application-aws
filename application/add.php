<?php
require 'db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $course = trim($_POST['course']);

    $stmt = $pdo->prepare(
        "INSERT INTO students (name, email, course) VALUES (?, ?, ?)"
    );
    $stmt->execute([$name, $email, $course]);

    header("Location: index.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Student</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="form-container">
    <div class="form-card">
        <h2>Add New Student</h2>
        <p>Enter student details to enroll them in a course.</p>

        <form method="POST">
            <div class="form-group">
                <label for="name">Full Name</label>
                <input id="name" name="name" placeholder="e.g. Tanmay Sharma" required>
            </div>

            <div class="form-group">
                <label for="email">Email Address</label>
                <input id="email" type="email" name="email" placeholder="e.g. tanmay@example.com" required>
            </div>

            <div class="form-group">
                <label for="course">Course</label>
                <input id="course" name="course" placeholder="e.g. Cloud Computing" required>
            </div>

            <div class="form-actions">
                <a href="index.php" class="btn btn-secondary">Cancel</a>
                <button type="submit" class="btn btn-primary">Save Student</button>
            </div>
        </form>
    </div>
</div>

</body>
</html>
