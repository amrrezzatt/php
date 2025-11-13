<?php
session_start();

class UserAuth {
    private $file;

    public function __construct($file = 'customer.json') {
        $this->file = $file;
    }

    private function loadUsers() {
        if (file_exists($this->file) && filesize($this->file) > 0) {
            return json_decode(file_get_contents($this->file), true) ?? [];
        }
        return [];
    }

    public function login($email, $password) {
        $users = $this->loadUsers();

        foreach ($users as $user) {
            if ($user['email'] === $email && $user['password'] === $password) {
                $_SESSION['user'] = [
                    'first_name' => $user['first_name'],
                    'last_name' => $user['last_name'],
                    'email' => $user['email'],
                    'department' => $user['department']
                ];
                return true;
            }
        }
        return false;
    }

    public function isLoggedIn() {
        return isset($_SESSION['user']);
    }

    public function logout() {
        session_unset();
        session_destroy();
    }

    public function getUser() {
        return $_SESSION['user'] ?? null;
    }
}
