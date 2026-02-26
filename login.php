<?php
require_once __DIR__ . '/../includes/init.php';
$token = csrf_token();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf($_POST['csrf'] ?? '')) {
        set_flash('error','Invalid form submission.');
        redirect('login.php');
    }
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    $stmt = $pdo->prepare('SELECT * FROM admins WHERE username = ? LIMIT 1');
    $stmt->execute([$username]);
    $admin = $stmt->fetch();
    if ($admin && password_verify($password, $admin['password'])) {
        session_regenerate_id(true);
        $_SESSION['admin_username'] = $admin['username'];
        redirect('index.php');
    } else {
        set_flash('error','Invalid credentials.');
        redirect('login.php');
    }
}
?>
<!doctype html>
<html>
<head><meta charset="utf-8"><title>Admin Login</title>
<link rel="stylesheet" href="../css/style.css"></head>
<body>
    <header>
  <div class="logo">NGO WEBSITE</div>
  <nav>
    <a href="index.php">Home</a>
    <a href="about.php">About</a>
   <a href="donate.php">Donate</a>
    <a href="../admin/index.php">Admin</a>
    
    <?php if (is_logged_in()): ?>
      <a href="dashboard.php">Dashboard</a>
      <a href="logout.php">Logout</a>
    <?php else: ?>
      <a href="register.php">Register</a>
      <a href="login.php">Login</a>
    <?php endif; ?>
  </nav>
</header>
<div class="container">
  <h2>Admin Login</h2>
  <?php if ($m = get_flash('error')): ?><div style="color:#b71c1c"><?= e($m) ?></div><?php endif; ?>
  <form method="post" action="login.php">
    <input type="hidden" name="csrf" value="<?= e($token) ?>">
    <label>Username</label><input type="text" name="username" required>
    <label>Password</label><input type="password" name="password" required>
    <button class="btn">Login</button>
  </form>
</div>
</body>
</html>
