<?php
session_start();
include 'nav.php';

if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit;
}

$customers = json_decode(file_get_contents("customer.json"), true) ?? [];
$currentUser = $_SESSION['user'];

if (isset($_GET['delete'])) {
    $emailToDelete = $_GET['delete'];

    if ($emailToDelete === $currentUser['email']) {
        $deleteMessage = "You cannot delete your own account!";
    } else {
        $customers = array_filter($customers, fn($c) => $c['email'] !== $emailToDelete);
        file_put_contents("customer.json", json_encode(array_values($customers), JSON_PRETTY_PRINT));
        $deleteMessage = " User deleted successfully!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Dashboard</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5">
  <div class="card shadow-sm">
    <div class="card-body">
      <div class="d-flex justify-content-between align-items-center mb-3">
        <h3 class="text-primary">All Registered Users</h3>
        <div>
          <a href="profile.php" class="btn btn-outline-primary btn-sm">My Profile</a>
          <a href="logout.php" class="btn btn-danger btn-sm">Logout</a>
        </div>
      </div>

      <?php if (!empty($deleteMessage)): ?>
        <div class="alert alert-info text-center"><?= htmlspecialchars($deleteMessage) ?></div>
      <?php endif; ?>

      <table class="table table-bordered table-hover align-middle">
        <thead class="table-dark">
          <tr>
            <th>Profile</th>
            <th>Gender</th>
            <th>First Name</th>
            <th>Last Name</th>
            <th>Address</th>
            <th>Skills</th>
            <th>Department</th>
            <th>Email</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
          <?php if (!empty($customers)): ?>
            <?php foreach ($customers as $c): ?>
              <tr <?php if ($c['email'] === $currentUser['email']) echo 'class="table-success"'; ?>>
                <td>
                  <?php if (!empty($c['profile']) && file_exists($c['profile'])): ?>
                    <img src="<?= htmlspecialchars($c['profile']) ?>" width="60" height="60" class="rounded-circle border">
                  <?php else: ?>
                    <span class="text-muted">No Image</span>
                  <?php endif; ?>
                </td>
                <td><?= htmlspecialchars($c['gender']) ?></td>
                <td><?= htmlspecialchars($c['first_name']) ?></td>
                <td><?= htmlspecialchars($c['last_name']) ?></td>
                <td><?= nl2br(htmlspecialchars($c['address'])) ?></td>
                <td><?= !empty($c['skills']) ? implode(", ", $c['skills']) : '-' ?></td>
                <td><?= htmlspecialchars($c['department']) ?></td>
                <td><?= htmlspecialchars($c['email']) ?></td>
                <td>
                  <a href="profile.php?email=<?= urlencode($c['email']) ?>" class="btn btn-sm btn-info text-white">View</a>
                  <?php if ($c['email'] !== $currentUser['email']): ?>
                    <a href="done.php?delete=<?= urlencode($c['email']) ?>" 
                       onclick="return confirm('Are you sure you want to delete this user?');"
                       class="btn btn-sm btn-danger">Delete</a>
                  <?php else: ?>
                    <button class="btn btn-sm btn-secondary" disabled>My Account</button>
                  <?php endif; ?>
                </td>
              </tr>
            <?php endforeach; ?>
          <?php else: ?>
            <tr><td colspan="9" class="text-center text-muted">No users found.</td></tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>
</body>
</html>
