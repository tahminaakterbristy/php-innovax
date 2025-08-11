<?php
require_once __DIR__ . '/classes/SessionManager.php';
require_once __DIR__ . '/classes/Student.php';

$session = new SessionManager();
$session->requireLogin();

$studentModel = new Student();

$id = $_GET['id'] ?? null;
$student = $id ? $studentModel->getById($id) : null;
$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // basic sanitization
    $name = trim($_POST['name'] ?? '');
    $age = (int)($_POST['age'] ?? 0);
    $email = trim($_POST['email'] ?? '');
    $course = trim($_POST['course'] ?? '');

    // basic validation
    if ($name === '' || $email === '' || $course === '') {
        $message = 'Please fill in all required fields.';
    } else {
        $data = [
            'name' => $name,
            'age' => $age,
            'email' => $email,
            'course' => $course
        ];

        if (!empty($_POST['id'])) {
            // update
            $updateId = $_POST['id'];
            if ($studentModel->update($updateId, $data)) {
                header('Location: students.php');
                exit;
            } else {
                $message = 'Update failed.';
            }
        } else {
            // add
            $studentModel->add($data);
            header('Location: students.php');
            exit;
        }
    }
}
?>
<!doctype html>
<html>
<head><meta charset="utf-8"><title><?= $student ? 'Edit' : 'Add' ?> Student</title></head>
<body>
    <p><a href="students.php">Back to list</a></p>
    <h2><?= $student ? 'Edit' : 'Add' ?> Student</h2>

    <?php if ($message): ?>
        <p style="color:red"><?=htmlspecialchars($message)?></p>
    <?php endif; ?>

    <form method="post" action="add_edit_student.php<?= $id ? '?id=' . urlencode($id) : '' ?>">
        <?php if ($student): ?>
            <input type="hidden" name="id" value="<?=htmlspecialchars($student['id'])?>">
        <?php endif; ?>

        <label>Name:<br>
            <input type="text" name="name" required value="<?=htmlspecialchars($student['name'] ?? '')?>">
        </label><br><br>

        <label>Age:<br>
            <input type="number" name="age" required min="0" value="<?=htmlspecialchars($student['age'] ?? '')?>">
        </label><br><br>

        <label>Email:<br>
            <input type="email" name="email" required value="<?=htmlspecialchars($student['email'] ?? '')?>">
        </label><br><br>

        <label>Course:<br>
            <input type="text" name="course" required value="<?=htmlspecialchars($student['course'] ?? '')?>">
        </label><br><br>

        <button type="submit"><?= $student ? 'Update' : 'Add' ?></button>
    </form>
</body>
</html>
