<?php
session_start();
include 'nav.php';

if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit;
}

$customers = json_decode(file_get_contents("customer.json"), true) ?? [];
$email = $_GET['email'] ?? $_SESSION['user']['email'];

$user = null;
foreach ($customers as $c) {
    if ($c['email'] === $email) {
        $user = $c;
        break;
    }
}

if (!$user) {
    echo "<h3 class='text-center text-danger mt-5'>User not found!</h3>";
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title><?= htmlspecialchars($user['first_name']) ?>'s Profile</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5">
  <div class="card shadow-lg mx-auto" style="max-width: 600px;">
    <div class="card-body text-center">
      <?php if (!empty($user['profile']) && file_exists($user['profile'])): ?>
        <img src="<?= htmlspecialchars($user['profile']) ?>" width="100" height="100" class="rounded-circle border mb-3">
      <?php else: ?>
        <img src="https://via.placeholder.com/100" class="rounded-circle mb-3" alt="No Image">
      <?php endif; ?>

      <h3 class="text-primary mb-3"><?= htmlspecialchars($user['first_name'] . ' ' . $user['last_name']) ?></h3>
      <p><strong>Email:</strong> <?= htmlspecialchars($user['email']) ?></p>
      <p><strong>Gender:</strong> <?= htmlspecialchars($user['gender']) ?></p>
      <p><strong>Address:</strong> <?= htmlspecialchars($user['address']) ?></p>
      <p><strong>Department:</strong> <?= htmlspecialchars($user['department']) ?></p>
      <p><strong>Skills:</strong> <?= !empty($user['skills']) ? implode(", ", $user['skills']) : '-' ?></p>
      <p><strong>Country:</strong> <?= htmlspecialchars($user['country'] ?? '-') ?></p>

      <a href="done.php" class="btn btn-secondary mt-3">Back to Dashboard</a>
    </div>
  </div>
</div>
</body>
</html>
