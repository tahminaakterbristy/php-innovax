<?php
class User {
    private $usersFile;
    private $users = [];

    public function __construct($usersFile = __DIR__ . '/../data/users.json') {
        $this->usersFile = $usersFile;
        if (file_exists($this->usersFile)) {
            $json = file_get_contents($this->usersFile);
            $this->users = json_decode($json, true) ?? [];
        }
    }

    public function authenticate($email, $password) {
        foreach ($this->users as $user) {
            if (strtolower($user['email']) === strtolower($email) && $user['password'] === $password) {
                return $user;
            }
        }
        return null;
    }
}
