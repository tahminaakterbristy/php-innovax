<?php
require_once __DIR__ . '/classes/SessionManager.php';
$session = new SessionManager();
$session->logout();
header('Location: login.php');
exit;
