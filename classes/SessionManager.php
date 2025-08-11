<?php
class SessionManager {
    public function __construct() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
    }

    public function login($user) {
        $_SESSION['user'] = [
            'email' => $user['email'],
            'name' => $user['name'] ?? $user['email']
        ];
    }

    public function logout() {
        unset($_SESSION['user']);
        session_destroy();
    }

    public function isLoggedIn() {
        return !empty($_SESSION['user']);
    }

    public function requireLogin() {
        if (!$this->isLoggedIn()) {
            header('Location: login.php');
            exit;
        }
    }

    public function user() {
        return $_SESSION['user'] ?? null;
    }
}
