<?php
require_once __DIR__ . '/classes/SessionManager.php';
require_once __DIR__ . '/classes/Student.php';

$session = new SessionManager();
$session->requireLogin();

$studentModel = new Student();
$id = $_GET['id'] ?? null;

if ($id) {
    $studentModel->delete($id);
}

header('Location: students.php');
exit;
