<?php 
require_once __DIR__ . '/../includes/init.php';
if (!is_logged_in()) redirect('login.php');
$token = csrf_token();
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<title>Donate - Helping Hands</title>
<style>
/* ------------------------------
   PAGE RESET
--------------------------------*/
body, html {
  margin: 0;
  padding: 0;
  font-family: "Poppins", sans-serif;
  background: #f8fbff;
}

/* ------------------------------
   SIDEBAR
--------------------------------*/
.sidebar {
  width: 220px;
  background: linear-gradient(180deg, #0073e6);
  color: white;
  position: fixed;
  top: 0;
  left: 0;
  height: 100%;
  padding: 30px 20px;
  display: flex;
  flex-direction: column;
  gap: 20px;
}

.sidebar h2 {
  font-size: 22px;
  text-align: center;
  margin-bottom: 20px;
}

.sidebar a {
  color: white;
  text-decoration: none;
  padding: 10px 15px;
  border-radius: 8px;
  transition: 0.3s ease;
}

.sidebar a:hover {
  background: rgba(255,255,255,0.2);
  box-shadow: 0 0 10px rgba(255,255,255,0.2);
}

/* ------------------------------
   MAIN CONTENT
--------------------------------*/
.main-content {
  margin-left: 240px;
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

/* FORM */
.container {
  background: #fff;
  padding: 25px;
  margin-top: 30px;
  border-radius: 15px;
  box-shadow: 0 8px 20px rgba(0,115,230,0.15);
  max-width: 1300px;
}

h2.container-title {
  text-align: center;
  margin-bottom: 20px;
}

form label {
  display: block;
  margin-bottom: 8px;
  font-weight: 500;
}

form input, form textarea {
  width: 100%;
  padding: 12px 15px;
  margin-bottom: 20px;
  border-radius: 10px;
  border: 1px solid #ccc;
  font-size: 16px;
  transition: 0.3s;
}

form input:focus, form textarea:focus {
  border-color: #0073e6;
  outline: none;
}

/* BUTTON */
.btn {
  display: inline-block;
  background: #0073e6;
  color: white;
  padding: 12px 25px;
  border-radius: 10px;
  font-weight: 600;
  border: none;
  cursor: pointer;
  transition: 0.3s ease;
  width: 100%;
}

.btn:hover {
  background: #00a859;
  transform: scale(1.05);
  box-shadow: 0 5px 15px rgba(0,168,89,0.3);
}

/* FLASH MESSAGES */
.flash-message {
  text-align: center;
  margin-bottom: 15px;
  font-weight: 500;
}

/* INFO CARDS */
.cards {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
  gap: 20px;
  margin-top: 25px;
}

.card {
  background: linear-gradient(135deg,  #0073e6);
  color: white;
  padding: 20px;
  border-radius: 15px;
  text-align: center;
  transition: 0.3s ease;
}

.card:hover {
  transform: translateY(-5px);
  box-shadow: 0 10px 25px rgba(0,115,230,0.3);
}

/* FOOTER */
footer {
  text-align: center;
  padding: 20px;
  margin-top: 40px;
  color: #555;
  font-size: 14px;
}

/* RESPONSIVE */
@media (max-width: 768px) {
  .sidebar {
    position: relative;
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
    margin-left: 0;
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
    <h1>Hello, <?= e($_SESSION['name']) ?>!</h1>
    <p>Thank you for supporting our cause. Your contribution makes a real difference!</p>
  </section>

  <!-- DONATION FORM -->
  <div class="container">
    <h2 class="container-title">Make a Donation</h2>

    <?php if ($m = get_flash('success')): ?>
      <div class="flash-message" style="color:green;"><?= e($m) ?></div>
    <?php endif; ?>
    <?php if ($m = get_flash('error')): ?>
      <div class="flash-message" style="color:#b71c1c;"><?= e($m) ?></div>
    <?php endif; ?>

    <form method="post" action="donate_process.php">
      <input type="hidden" name="csrf" value="<?= e($token) ?>">
      <label>Amount (INR)</label>
      <input type="number" name="amount" step="0.01" required placeholder="Enter amount">
      <label>Message (optional)</label>
      <textarea name="message" placeholder="Leave a message"></textarea>
      <button class="btn" type="submit">Donate</button>
    </form>
  </div>

  <!-- DONATION INFO CARDS -->
  <div class="cards">
    <div class="card">
      <h3>Community Projects</h3>
      <p>Your donations support education, health, and local community projects.</p>
    </div>
    <div class="card">
      <h3>Transparency</h3>
      <p>We provide full transparency on how donations are used.</p>
    </div>
    <div class="card">
      <h3>Volunteer Programs</h3>
      <p>Join our volunteer programs and see the impact firsthand.</p>
    </div>
  </div>
</div>

<footer>&copy; <?= date('Y') ?> Helping Hands</footer>

</body>
</html>
