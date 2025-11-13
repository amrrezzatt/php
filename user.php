<?php
session_start();

class User {
    private $dataFile = 'customer.json';
    public $errors = [];

    public $first_name = '';
    public $last_name = '';
    public $address = '';
    public $gender = '';
    public $country = '';
    public $email = '';
    public $password = '';
    public $skills = [];
    public $department = 'OpenSource';

    public function __construct($postData = []) {
        $this->first_name = trim($postData['first_name'] ?? '');
        $this->last_name = trim($postData['last_name'] ?? '');
        $this->address = trim($postData['address'] ?? '');
        $this->gender = $postData['gender'] ?? '';
        $this->country = $postData['country'] ?? '';
        $this->email = trim($postData['email'] ?? '');
        $this->password = trim($postData['password'] ?? '');
        $this->skills = $postData['skills'] ?? [];
        $this->department = $postData['department'] ?? 'OpenSource';
    }

    public function validate() {
        if (empty($this->first_name)) {
            $this->errors['first_name'] = "First name is required.";
        } elseif (strlen($this->first_name) < 2) {
            $this->errors['first_name'] = "First name must be at least 2 characters.";
        }

        if (empty($this->last_name)) {
            $this->errors['last_name'] = "Last name is required.";
        } elseif (strlen($this->last_name) < 2) {
            $this->errors['last_name'] = "Last name must be at least 2 characters.";
        }

        if (empty($this->address)) $this->errors['address'] = "Address is required.";
        if (empty($this->gender)) $this->errors['gender'] = "Please select a gender.";
        if (empty($this->country)) $this->errors['country'] = "Please select a country.";

        if (empty($this->email)) {
            $this->errors['email'] = "Email is required.";
        } elseif (!filter_var($this->email, FILTER_VALIDATE_EMAIL)) {
            $this->errors['email'] = "Invalid email format.";
        }

        if (empty($this->password)) {
            $this->errors['password'] = "Password is required.";
        } elseif (strlen($this->password) < 4) {
            $this->errors['password'] = "Password must be at least 4 characters.";
        }

        // Check duplicates
        $users = $this->getAllUsers();
        foreach ($users as $user) {
            if ($user['first_name'] === $this->first_name && $user['last_name'] === $this->last_name) {
                $this->errors['first_name'] = "This user already exists.";
            }
            if ($user['email'] === $this->email) {
                $this->errors['email'] = "This email is already registered.";
            }
        }

        return empty($this->errors);
    }

    public function save() {
        $users = $this->getAllUsers();
        $users[] = [
            'first_name' => $this->first_name,
            'last_name' => $this->last_name,
            'address' => $this->address,
            'gender' => $this->gender,
            'country' => $this->country,
            'skills' => $this->skills,
            'department' => $this->department,
            'email' => $this->email,
            'password' => $this->password
        ];
        file_put_contents($this->dataFile, json_encode($users, JSON_PRETTY_PRINT));
    }

    private function getAllUsers() {
        if (file_exists($this->dataFile) && filesize($this->dataFile) > 0) {
            return json_decode(file_get_contents($this->dataFile), true) ?? [];
        }
        return [];
    }

    public static function login($email, $password) {
        $dataFile = 'customer.json';
        if (!file_exists($dataFile)) return false;
        $users = json_decode(file_get_contents($dataFile), true) ?? [];
        foreach ($users as $user) {
            if ($user['email'] === $email && $user['password'] === $password) {
                $_SESSION['user'] = $user;
                return true;
            }
        }
        return false;
    }

    public static function isLoggedIn() {
        return isset($_SESSION['user']);
    }

    public static function logout() {
        session_destroy();
        header('Location: login.php');
        exit;
    }

    public static function getUser() {
        return $_SESSION['user'] ?? null;
    }
}
?>
