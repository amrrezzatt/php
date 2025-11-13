<?php
include 'classes/UserAuth.php';
include 'nav.php';
$auth = new UserAuth();
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = trim($_POST['password'] ?? '');

    if ($auth->login($email, $password)) {
        header("Location: done.php");
        exit;
    } else {
        $error = "Invalid email or password.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
  <title>Login</title>
</head>
<body class="bg-light">
<div class="container mt-5">
  <div class="card mx-auto shadow-sm" style="max-width: 400px;">
    <div class="card-body">
      <h3 class="text-center text-primary mb-3">Login</h3>

      <form method="POST" action="">
        <div class="mb-3">
          <label class="form-label">Email:</label>
          <input type="email" name="email" class="form-control" required>
        </div>

        <div class="mb-3">
          <label class="form-label">Password:</label>
          <input type="password" name="password" class="form-control" required>
        </div>

        <button type="submit" class="btn btn-primary w-100">Login</button>

        <?php if (!empty($error)) echo "<div class='text-danger mt-3 text-center'>$error</div>"; ?>
      </form>
    </div>
  </div>
</div>
</body>
</html>


