<?php 
class allData {
    private $dataFile = 'customer.json';

    public function getAllUsers() {
        if (file_exists($this->dataFile) && filesize($this->dataFile) > 0) {
            return json_decode(file_get_contents($this->dataFile), true) ?? [];
        }
        return [];
    }
    public function saveUser($data) {
        $users = $this->getAllUsers();
        $users[] = $data;
        file_put_contents($this->dataFile, json_encode($users, JSON_PRETTY_PRINT));
    }
    protected function userExists($first_name, $last_name, $email) {
        $users = $this->getAllUsers();
        foreach ($users as $user) {
            if ($user['first_name'] === $first_name && $user['last_name'] === $last_name) {
                return "This user already exists.";
            }
            if ($user['email'] === $email) {
                return "This email is already registered.";
            }
        }
        return null;
    }
}
?>