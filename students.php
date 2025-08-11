<?php
require_once __DIR__ . '/classes/SessionManager.php';
require_once __DIR__ . '/classes/Student.php';

$session = new SessionManager();
$session->requireLogin();

$studentModel = new Student();
$students = $studentModel->getAll();
$user = $session->user();
?>
<!doctype html>
<html>
<head><meta charset="utf-8"><title>Students</title></head>
<body>
    <p>Logged in as: <?=htmlspecialchars($user['name'] ?? $user['email'])?> | <a href="logout.php">Logout</a></p>

    <h2>Students</h2>
    <p><a href="add_edit_student.php">Add Student</a></p>

    <?php if (empty($students)): ?>
        <p>No students yet.</p>
    <?php else: ?>
        <table border="1" cellpadding="6" cellspacing="0">
            <tr><th>ID</th><th>Name</th><th>Age</th><th>Email</th><th>Course</th><th>Actions</th></tr>
            <?php foreach ($students as $s): ?>
                <tr>
                    <td><?=htmlspecialchars($s['id'])?></td>
                    <td><?=htmlspecialchars($s['name'])?></td>
                    <td><?=htmlspecialchars($s['age'])?></td>
                    <td><?=htmlspecialchars($s['email'])?></td>
                    <td><?=htmlspecialchars($s['course'])?></td>
                    <td>
                        <a href="add_edit_student.php?id=<?=urlencode($s['id'])?>">Edit</a> |
                        <a href="delete_student.php?id=<?=urlencode($s['id'])?>" onclick="return confirm('Delete this student?')">Delete</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </table>
    <?php endif; ?>
</body>
</html>
