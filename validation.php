<?php

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $errors = []; 
    $fname = ($_POST['first_name']);
    $lname = ($_POST['last_name'] );
    $address = ($_POST['address']);
    $gender = $_POST['gender'] ;
    $country = $_POST['country'];
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);
    $skills = $_POST['skills'];
    $department = $_POST['department'] ?? 'OpenSource';

    if (empty($fname)) {
        $errors['first_name'] = "First name is required.";
    } elseif (strlen($fname) < 3) {
        $errors['first_name'] = "First name must be at least 2 characters.";
    }

    if (empty($lname)) {
        $errors['last_name'] = "Last name is required.";
    } elseif (strlen($lname) < 3) {
        $errors['last_name'] = "Last name must be at least 2 characters.";
    }

    if (empty($address)) $errors['address'] = "Address is required.";
    if (empty($gender)) $errors['gender'] = "Please select a gender.";
    if (empty($country)) $errors['country'] = "Please select a country.";

    if (empty($email)) {
        $errors['email'] = "Email is required.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = "Invalid email format.";
    }

    if (empty($password)) {
        $errors['password'] = "Password is required.";
    } elseif (strlen($password) < 4) {
        $errors['password'] = "Password must be at least 4 characters.";
    }

   if (!empty($errors)) {
    echo "<div style='color:red; text-align:center;'>";
    echo "<h3>There were some errors in your form:</h3>";
    foreach ($errors as $error) {
        echo "<p>$error</p>";
    }
    echo "</div>";
    exit; 
}


    $file = "customer.json";
    if (file_exists($file) && filesize($file) > 0) {
        $arrayData = json_decode(file_get_contents($file), true) ?? [];
    } else {
        $arrayData = [];
    }

    foreach ($arrayData as $existingUser) {
        if (
            isset($existingUser['first_name'], $existingUser['last_name']) &&
            $existingUser['first_name'] === $fname &&
            $existingUser['last_name'] === $lname
        ) {
            $errors['first_name'] = "This user already exists.";
        }
        if (isset($existingUser['email']) && $existingUser['email'] === $email) {
            $errors['email'] = "This email is already registered.";
        }
    }

    if (!empty($errors)) {
        include __DIR__ . '/index.php';
        exit;
    }
    $data = [
        "gender" => $gender,
        "first_name" => $fname,
        "last_name" => $lname,
        "address" => $address,
        "country" => $country,
        "skills" => $skills,
        "department" => $department,
        "email" => $email,
        "password" => $password
    ];

    $arrayData[] = $data;
    file_put_contents($file, json_encode($arrayData, JSON_PRETTY_PRINT));

    echo "<h2 style='color:green;text-align:center;'>Registration successful </h2>";
    echo "<p style='text-align:center;'><a href='index.php'>Back to Home</a></p>";
} else {
    header('Location: index.php');
    exit;
}
?>
