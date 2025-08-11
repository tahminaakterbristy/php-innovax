<?php
require_once __DIR__ . '/classes/User.php';
require_once __DIR__ . '/classes/SessionManager.php';

$session = new SessionManager();
if ($session->isLoggedIn()) {
    header('Location: students.php');
    exit;
}

$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = trim($_POST['password'] ?? '');

    $userModel = new User();
    $user = $userModel->authenticate($email, $password);
    if ($user) {
        $session->login($user);
        header('Location: students.php');
        exit;
    } else {
        $message = 'Invalid credentials';
    }
}
?>
<!doctype html>
<html>
<head><meta charset="utf-8"><title>Login</title></head>
<body>
    <h2>Login</h2>
    <?php if ($message): ?>
        <p style="color:red;"><?=htmlspecialchars($message)?></p>
    <?php endif; ?>
    <form method="post" action="login.php">
        <label>Email:<br><input type="email" name="email" required></label><br><br>
        <label>Password:<br><input type="password" name="password" required></label><br><br>
        <button type="submit">Login</button>
    </form>
</body>
</html>
