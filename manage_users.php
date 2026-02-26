<?php
require_once __DIR__ . '/../includes/init.php';
if (!is_admin_logged_in()) redirect('login.php');

// Delete user
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $stmt = $pdo->prepare('DELETE FROM users WHERE id = ?');
    $stmt->execute([$id]);
    redirect('manage_users.php');
}

$users = $pdo->query('SELECT * FROM users ORDER BY created_at DESC')->fetchAll();
?>
<!doctype html>
<html>
<head><meta charset="utf-8"><title>Manage Users</title>
<link rel="stylesheet" href="../css/style.css"></head>
<body>
<header><div class="logo">Admin</div><nav><a href="index.php">Dashboard</a></nav></header>
<div class="container">
  <h2>Users</h2>
  <table>
    <thead><tr><th>ID</th><th>Name</th><th>Email</th><th>Joined</th><th>Action</th></tr></thead>
    <tbody>
      <?php foreach ($users as $u): ?>
        <tr>
          <td><?= e($u['id']) ?></td>
          <td><?= e($u['name']) ?></td>
          <td><?= e($u['email']) ?></td>
          <td><?= e($u['created_at']) ?></td>
          <td><a class="btn" href="?delete=<?= e($u['id']) ?>" onclick="return confirm('Delete user?')">Delete</a></td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>
</body>
</html>
