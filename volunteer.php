<?php 
require_once __DIR__ . '/../includes/init.php';
if (!is_logged_in()) redirect('login.php');

$user_id = $_SESSION['user_id'] ?? null;

// Fetch user details
$stmt = $pdo->prepare("SELECT name, email, phone FROM users WHERE id = ?");
$stmt->execute([$user_id]);
$user = $stmt->fetch();

$token = csrf_token();
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<title>Volunteer - Helping Hands</title>
<style>
/* ------------------------------
   DASHBOARD LAYOUT & THEME
--------------------------------*/
body {
  display: flex;
  min-height: 100vh;
  font-family: "Poppins", sans-serif;
  background: #f8fbff;
}

/* SIDEBAR */
.sidebar {
  width: 240px;
  background: linear-gradient(180deg, #0073e6);
  color: white;
  padding: 30px 20px;
  display: flex;
  flex-direction: column;
  gap: 20px;
  position: sticky;
  top: 0;
  height: 100vh;
}

.sidebar h2 {
  font-size: 22px;
  margin-bottom: 25px;
  text-align: center;
}

.sidebar a {
  color: white;
  text-decoration: none;
  padding: 12px 15px;
  border-radius: 8px;
  transition: 0.3s ease;
}

.sidebar a:hover,
.sidebar a.active {
  background: rgba(255,255,255,0.2);
  box-shadow: 0 0 10px rgba(255,255,255,0.2);
}

/* MAIN CONTENT */
.main-content {
  flex: 1;
  padding: 30px 40px;
}

/* HERO */
.hero {
  background: linear-gradient(135deg, #0073e6, #00a859);
  color: white;
  padding: 25px 20px;
  border-radius: 15px;
  text-align: center;
  box-shadow: 0 8px 20px rgba(0,115,230,0.2);
}

/* FORM CARD */
.form-card {
  background: white;
  border-radius: 15px;
  padding: 25px;
  margin-top: 30px;
  box-shadow: 0 8px 20px rgba(0,115,230,0.1);
  max-width: 1300px;
}

label {
  display: block;
  margin-bottom: 6px;
  font-weight: 600;
}

input, textarea {
  width: 100%;
  padding: 10px;
  border: 1px solid #ccc;
  border-radius: 8px;
  margin-bottom: 15px;
  font-family: inherit;
}

button {
  background: #0073e6;
  color: white;
  border: none;
  padding: 10px 20px;
  border-radius: 8px;
  font-weight: 600;
  cursor: pointer;
  transition: 0.3s ease;
}

button:hover {
  background: #00a859;
}

/* FLASH MESSAGE */
.flash {
  margin: 15px 0;
  padding: 10px;
  border-radius: 8px;
  font-weight: 600;
}
.flash.success {
  background: #d4edda;
  color: #155724;
}
.flash.error {
  background: #f8d7da;
  color: #721c24;
}

/* RESPONSIVE */
@media (max-width: 768px) {
  body {
    flex-direction: column;
  }
  .sidebar {
    width: 100%;
    height: auto;
    flex-direction: row;
    flex-wrap: wrap;
  }
  .sidebar a {
    flex: 1 1 45%;
    text-align: center;
    margin-bottom: 10px;
  }
  .main-content {
    padding: 20px;
  }
}
</style>
</head>
<body>

<!-- SIDEBAR -->
<div class="sidebar">
  <h2>Dashboard</h2>
  <a href="dashboard.php">Home</a>
  <a href="donate.php">Donate</a>
  <a href="volunteer.php">Volunteer</a>
  <a href="campaigns.php">Campaigns</a>
  <a href="events.php">Events</a>
  <a href="logout.php">Logout</a>
</div>

<!-- MAIN CONTENT -->
<div class="main-content">
  <!-- HERO -->
  <section class="hero">
    <h1>Welcome, <?= e($user['name'] ?? 'Volunteer') ?></h1>
    <p>Join our mission to make a difference!</p>
  </section>

  <!-- VOLUNTEER FORM -->
  <div class="form-card">
    <h2>Become a Volunteer</h2>
    <p>Fill out the form below and our team will reach out to you soon.</p>

    <?php if ($m = get_flash('success')): ?>
      <div class="flash success"><?= e($m) ?></div>
    <?php elseif ($m = get_flash('error')): ?>
      <div class="flash error"><?= e($m) ?></div>
    <?php endif; ?>

    <form action="volunteer_process.php" method="post">
      <input type="hidden" name="csrf" value="<?= e($token) ?>">

      <label for="name">Full Name</label>
      <input type="text" name="name" id="name" value="<?= e($user['name'] ?? '') ?>" required>

      <label for="email">Email</label>
      <input type="email" name="email" id="email" value="<?= e($user['email'] ?? '') ?>" required>

      <label for="phone">Phone</label>
      <input type="text" name="phone" id="phone" value="<?= e($user['phone'] ?? '') ?>">

      <label for="message">Why do you want to volunteer?</label>
      <textarea name="message" id="message" rows="4" required></textarea>

      <button type="submit">Submit Application</button>
    </form>
  </div>
</div>

</body>
</html>
