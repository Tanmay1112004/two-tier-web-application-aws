<?php
require 'db.php';

$stmt = $pdo->query("SELECT * FROM students ORDER BY id DESC");
$students = $stmt->fetchAll(PDO::FETCH_ASSOC);

$totalStudents = count($students);
$uniqueCourses = count(array_unique(array_column($students, 'course')));
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Management System</title>
    <link rel="preconnect" href="https://googleapis.com">
    <link rel="preconnect" href="https://gstatic.com" crossorigin>
    <link href="https://googleapis.com" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
    <div class="header">
        <div class="header-title">
            <h1>Student Management System</h1>
            <p>Manage student enrollments, emails, and active courses</p>
        </div>
        <a href="add.php" class="btn btn-primary">+ Add New Student</a>
    </div>

    <?php if (isset($_GET['msg'])): ?>
        <?php if ($_GET['msg'] === 'deleted'): ?>
            <div style="background: #fef2f2; color: #b91c1c; border: 1px solid #fecaca; padding: 0.85rem 1.25rem; border-radius: 10px; margin-bottom: 1.5rem; font-size: 0.9rem; font-weight: 600;">
                ✓ Student record has been permanently deleted.
            </div>
        <?php elseif ($_GET['msg'] === 'added'): ?>
            <div style="background: #ecfdf5; color: #047857; border: 1px solid #a7f3d0; padding: 0.85rem 1.25rem; border-radius: 10px; margin-bottom: 1.5rem; font-size: 0.9rem; font-weight: 600;">
                ✓ New student added successfully.
            </div>
        <?php elseif ($_GET['msg'] === 'updated'): ?>
            <div style="background: #eff6ff; color: #1d4ed8; border: 1px solid #bfdbfe; padding: 0.85rem 1.25rem; border-radius: 10px; margin-bottom: 1.5rem; font-size: 0.9rem; font-weight: 600;">
                ✓ Student details updated successfully.
            </div>
        <?php endif; ?>
    <?php endif; ?>

    <div class="stats-grid">
        <div class="stat-card">
            <span>Total Students</span>
            <h3><?= $totalStudents ?></h3>
        </div>
        <div class="stat-card">
            <span>Active Courses</span>
            <h3><?= $uniqueCourses ?></h3>
        </div>
        <div class="stat-card">
            <span>Database Status</span>
            <h3 style="color: #10b981; font-size: 1.25rem; margin-top: 0.6rem;">● AWS RDS Connected</h3>
        </div>
    </div>

    <div class="card">
        <div class="card-toolbar">
            <input type="text" id="searchInput" class="search-input" placeholder="Search by name, email, or course...">
        </div>

        <div class="table-wrapper">
            <?php if ($totalStudents > 0): ?>
            <table id="studentsTable">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Student</th>
                        <th>Email</th>
                        <th>Course</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($students as $student): ?>
                    <tr>
                        <td class="student-id">#<?= htmlspecialchars($student['id']) ?></td>
                        <td>
                            <div class="student-info">
                                <div class="avatar">
                                    <?= strtoupper(substr(htmlspecialchars($student['name']), 0, 1)) ?>
                                </div>
                                <span class="student-name"><?= htmlspecialchars($student['name']) ?></span>
                            </div>
                        </td>
                        <td style="color: var(--text-muted);"><?= htmlspecialchars($student['email']) ?></td>
                        <td><span class="badge"><?= htmlspecialchars($student['course']) ?></span></td>
                        <td>
                            <div class="actions">
                                <a href="edit.php?id=<?= $student['id'] ?>" class="action-btn action-edit">Edit</a>
                                <a href="delete.php?id=<?= $student['id'] ?>"
                                   class="action-btn action-delete"
                                   onclick="return confirm('Delete <?= htmlspecialchars(addslashes($student['name'])) ?>?')">
                                   Delete
                                </a>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
            <?php else: ?>
                <div class="empty-state">
                    <p>No students found yet. Click <strong>+ Add New Student</strong> to create your first record.</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<script>
    const searchInput = document.getElementById('searchInput');
    const table = document.getElementById('studentsTable');
    if (searchInput && table) {
        searchInput.addEventListener('keyup', function () {
            const filter = this.value.toLowerCase();
            const rows = table.querySelectorAll('tbody tr');
            rows.forEach(row => {
                const text = row.textContent.toLowerCase();
                row.style.display = text.includes(filter) ? '' : 'none';
            });
        });
    }
</script>

</body>
</html>
