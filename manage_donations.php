<?php
require_once __DIR__ . '/../includes/init.php';
if (!is_admin_logged_in()) redirect('login.php');

// optionally delete
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $pdo->prepare('DELETE FROM donations WHERE id = ?')->execute([$id]);
    redirect('manage_donations.php');
}

$rows = $pdo->query('SELECT donations.*, users.name FROM donations LEFT JOIN users ON users.id = donations.user_id ORDER BY donations.created_at DESC')->fetchAll();
?>
<!doctype html>
<html>
<head><meta charset="utf-8"><title>Manage Donations</title>
<link rel="stylesheet" href="../css/style.css"></head>
<body>
<header><div class="logo">Admin</div><nav><a href="index.php">Dashboard</a></nav></header>
<div class="container">
  <h2>Donations</h2>
  <table>
    <thead><tr><th>ID</th><th>User</th><th>Amount</th><th>Message</th><th>Date</th><th>Action</th></tr></thead>
    <tbody>
<?php foreach ($rows as $r): ?>
<tr>
  <td><?= e($r['id']) ?></td>
  <td><?= e($r['name'] ?: 'Guest') ?></td>
  <td>₹<?= e($r['amount']) ?></td>
  <td><?= e($r['message'] ?? '-') ?></td>
  <td><?= e($r['created_at']) ?></td>
  <td><a class="btn" href="?delete=<?= e($r['id']) ?>" onclick="return confirm('Delete donation?')">Delete</a></td>
</tr>
<?php endforeach; ?>
</tbody>

  </table>
</div>
</body>
</html>
