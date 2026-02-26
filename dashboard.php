<?php 
require_once __DIR__ . '/../includes/init.php';
if (!is_logged_in()) redirect('login.php');

// Fetch user's donations
$stmt = $pdo->prepare('SELECT * FROM donations WHERE user_id = ? ORDER BY created_at DESC');
$stmt->execute([$_SESSION['user_id']]);
$donations = $stmt->fetchAll();

// Fetch total donations for dashboard stats
$stmt2 = $pdo->prepare('SELECT SUM(amount) as total FROM donations WHERE user_id = ?');
$stmt2->execute([$_SESSION['user_id']]);
$total = $stmt2->fetch()['total'] ?? 0;
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<title>Dashboard - Helping Hands</title>
<link rel="stylesheet" href="../css/style.css">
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
  background: linear-gradient(180deg, #0073e6 0%);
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

.sidebar a:hover {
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

/* CARDS */
.cards {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
  gap: 20px;
  margin-bottom: 40px;
}

.card {
  background: linear-gradient(135deg, #0073e6);
  color: white;
  padding: 20px;
  border-radius: var(--radius,15px);
  box-shadow: 0 8px 20px rgba(0,115,230,0.2);
  text-align: center;
  transition: 0.3s ease;
}

.card:hover {
  transform: translateY(-5px);
  box-shadow: 0 10px 25px rgba(0,115,230,0.3);
}

/* DONATIONS TABLE */
table {
  width: 100%;
  border-collapse: collapse;
  border-radius: 10px;
  overflow: hidden;
  box-shadow: 0 8px 20px rgba(0,115,230,0.15);
  margin-top: 20px;
}

th, td {
  padding: 12px 15px;
  border-bottom: 1px solid #eee;
}

th {
  background: #0073e6;
  color: white;
}

tr:hover {
  background: #e6f3ff;
}

/* BUTTONS */
.btn {
  display: inline-block;
  background: white;
  color: #0073e6;
  padding: 10px 20px;
  border-radius: 8px;
  font-weight: 600;
  text-decoration: none;
  transition: 0.3s ease;
}

.btn:hover {
  background: #0073e6;
  color: white;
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
    <h1>Welcome, <?= e($_SESSION['name']) ?></h1>
    <p>Check your donations and get involved in upcoming events</p>
  </section>

  <!-- STATS CARDS -->
  <div class="cards" style="margin-top:30px;">
    <div class="card"><br>
      <h2>Total Donations</h2><b>
      <p>₹<?= number_format($total,2) ?></p></b>
    </div>
    <div class="card"><br>
      <h2>Number of Donations</h2>
      <b><p><?= count($donations) ?></p></b>
    </div>
    <div class="card">
      <h2>Next Event</h2>
      <p>Join our upcoming charity event <a class="btn" href="events.php">See Details</a></p>
    </div>
  </div>

  <!-- DONATIONS TABLE -->
  <div class="container">
    <h2>Your Donations History</h2>
    <?php if(count($donations) > 0): ?>
    <table>
      <thead><tr><th>ID</th><th>Amount</th><th>Message</th><th>Date</th></tr></thead>
      <tbody>
      <?php foreach($donations as $d): ?>
        <tr>
          <td><?= e($d['id']) ?></td>
          <td>₹<?= e($d['amount']) ?></td>
          <td><?= e($d['txn_id']) ?></td>
          <td><?= e($d['created_at']) ?></td>
        </tr>
      <?php endforeach; ?>
      </tbody>
    </table>
    <?php else: ?>
      <p style="text-align:center; margin-top:15px;">You haven't made any donations yet. <a href="donate.php">Donate now</a></p>
    <?php endif; ?>
  </div>

  <!-- ENGAGEMENT CARDS -->
  <section class="cards" style="margin-top:40px;">
    <div class="card">
      <h3>Volunteer Programs</h3>
      <p>Join local volunteering activities.</p>
      <a class="btn" href="volunteer.php">Join Now</a>
    </div>
    <div class="card">
      <h3>Upcoming Campaigns</h3>
      <p>Support our campaigns & fundraising events.</p>
      <a class="btn" href="campaigns.php">View Campaigns</a>
    </div>
    <div class="card">
      <h3>Share Your News</h3>
      <p>Inspire others by giving latest trend.</p>
      <a class="btn" href="news.php">Share Now</a>
    </div>
  </section>

</div>

</body>
</html>
