<?php
class UserRegistration {
    private $data = [];
    private $errors = [];
    private $filePath = "customer.json";
    private $success = '';

    public function __construct($post, $files) {
        $this->data['first_name'] = trim($post['first_name'] ?? '');
        $this->data['last_name'] = trim($post['last_name'] ?? '');
        $this->data['address'] = trim($post['address'] ?? '');
        $this->data['gender'] = $post['gender'] ?? '';
        $this->data['country'] = $post['country'] ?? '';
        $this->data['email'] = trim($post['email'] ?? '');
        $this->data['password'] = $post['password'] ?? '';
        $this->data['confirm_password'] = $post['confirm_password'] ?? '';
        $this->data['skills'] = $post['skills'] ?? [];
        $this->data['department'] = $post['department'] ?? 'OpenSource';
        $this->data['profile'] = $files['profile'] ?? null;
    }

    public function validate() {
        // First name
        if (empty($this->data['first_name'])) {
            $this->errors['first_name'] = "First name is required.";
        } elseif (strlen($this->data['first_name']) < 2) {
            $this->errors['first_name'] = "First name must be at least 2 characters.";
        }

        // Last name
        if (empty($this->data['last_name'])) {
            $this->errors['last_name'] = "Last name is required.";
        } elseif (strlen($this->data['last_name']) < 2) {
            $this->errors['last_name'] = "Last name must be at least 2 characters.";
        }

        // Address
        if (empty($this->data['address'])) {
            $this->errors['address'] = "Address is required.";
        }

        // Gender
        if (empty($this->data['gender'])) {
            $this->errors['gender'] = "Please select a gender.";
        }

        // Country
        if (empty($this->data['country'])) {
            $this->errors['country'] = "Please select a country.";
        }

        // Email
        if (empty($this->data['email'])) {
            $this->errors['email'] = "Email is required.";
        } elseif (!filter_var($this->data['email'], FILTER_VALIDATE_EMAIL)) {
            $this->errors['email'] = "Invalid email format.";
        }

        // Password
        if (empty($this->data['password'])) {
            $this->errors['password'] = "Password is required.";
        } elseif (strlen($this->data['password']) < 4) {
            $this->errors['password'] = "Password must be at least 4 characters.";
        }

        // Confirm password
        if (empty($this->data['confirm_password'])) {
            $this->errors['confirm_password'] = "Confirm password is required.";
        } elseif ($this->data['password'] !== $this->data['confirm_password']) {
            $this->errors['confirm_password'] = "Passwords do not match.";
        }

        // Check for existing users
        $users = $this->readUsers();
        foreach ($users as $user) {
            if ($user['first_name'] === $this->data['first_name'] && $user['last_name'] === $this->data['last_name']) {
                $this->errors['first_name'] = "This user already exists.";
            }
            if ($user['email'] === $this->data['email']) {
                $this->errors['email'] = "This email is already registered.";
            }
        }

        // Profile image
        if (!empty($this->data['profile']['name'])) {
            $uploadDir = 'uploads/';
            if (!is_dir($uploadDir)) mkdir($uploadDir, 0777, true);

            $fileName = time() . '_' . basename($this->data['profile']['name']);
            $targetFile = $uploadDir . $fileName;
            $fileType = strtolower(pathinfo($targetFile, PATHINFO_EXTENSION));
            $allowedTypes = ['jpg', 'jpeg', 'png', 'gif'];

            if (!in_array($fileType, $allowedTypes)) {
                $this->errors['profile'] = "Only JPG, PNG, GIF files are allowed.";
            } elseif ($this->data['profile']['size'] > 2*1024*1024) {
                $this->errors['profile'] = "File size must be less than 2MB.";
            } else {
                if (!move_uploaded_file($this->data['profile']['tmp_name'], $targetFile)) {
                    $this->errors['profile'] = "Failed to upload image.";
                } else {
                    $this->data['profile'] = $targetFile;
                }
            }
        } else {
            $this->data['profile'] = '';
        }

        return $this->errors;
    }

    private function readUsers() {
        if (file_exists($this->filePath) && filesize($this->filePath) > 0) {
            return json_decode(file_get_contents($this->filePath), true) ?? [];
        }
        return [];
    }

    public function save() {
        if (empty($this->errors)) {
            $users = $this->readUsers();
            $users[] = [
                "gender" => $this->data['gender'],
                "first_name" => $this->data['first_name'],
                "last_name" => $this->data['last_name'],
                "address" => $this->data['address'],
                "country" => $this->data['country'],
                "skills" => $this->data['skills'],
                "department" => $this->data['department'],
                "email" => $this->data['email'],
                "password" => password_hash($this->data['password'], PASSWORD_DEFAULT),
                "profile" => $this->data['profile']
            ];
            file_put_contents($this->filePath, json_encode($users, JSON_PRETTY_PRINT));
            $this->success = "Registration successful ✅";
            return true;
        }
        return false;
    }

    public function getErrors() {
        return $this->errors;
    }

    public function getData() {
        return $this->data;
    }

    public function getSuccess() {
        return $this->success;
    }
}
?>
