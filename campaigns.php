<?php
require_once __DIR__ . '/../includes/init.php';
if (!is_logged_in()) redirect('login.php');
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<title>Campaigns - NGO WEBSITE</title>
<style>
body {
  display: flex;
  min-height: 100vh;
  font-family: "Poppins", sans-serif;
  background: #f8fbff;
  margin: 0;
}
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
.sidebar a { color: white; text-decoration: none; padding: 12px 15px; border-radius: 8px; transition: 0.3s ease; }
.sidebar a:hover { background: rgba(255,255,255,0.2); }
.main-content { flex: 1; padding: 40px; }
.cards {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
  gap: 25px;
  margin-top: 20px;
}
.card {
  background: white;
  border-radius: 15px;
  box-shadow: 0 8px 20px rgba(0,115,230,0.1);
  padding: 25px;
  text-align: center;
  transition: 0.3s ease;
}
.card:hover { transform: translateY(-5px); }
.card img { width: 100%; border-radius: 10px; margin-bottom: 10px; }
.btn {
  background: #0073e6; color: white; text-decoration: none;
  padding: 10px 20px; border-radius: 8px; display: inline-block; margin-top: 10px;
}
.btn:hover { background: #005bb5; }
</style>
</head>
<body>
<div class="sidebar">
  <h2>Dashboard</h2>
  <a href="dashboard.php">Home</a>
  <a href="donate.php">Donate</a>
  <a href="volunteer.php">Volunteer</a>
  <a href="campaigns.php">Campaigns</a>
  <a href="events.php">Events</a>
  <a href="logout.php">Logout</a>
</div>

<div class="main-content">
  <h2>Our Campaigns</h2>
  <p>Support our active campaigns to make a positive impact in society.</p>

  <div class="cards">
    <div class="card">
      <img src="../images/food_drive.jpg" alt="Food Drive">
      <h3>Food Drive 2025</h3>
      <p>Help provide meals to underprivileged families this winter.</p>
      <a href="donate.php" class="btn">Donate Now</a>
    </div>

    <div class="card">
      <img src="../images/Education Fund.jpg" alt="Education Fund">
      <h3>Education for All</h3>
      <p>Join us in supporting education for children in rural areas.</p>
      <a href="volunteer.php" class="btn">Join Us</a>
    </div>

    <div class="card">
      <img src="../images/Medical Help.jpg" alt="Medical Help">
      <h3>Medical Aid Program</h3>
      <p>Providing medicines and healthcare support to the needy.</p>
      <a href="donate.php" class="btn">Contribute</a>
    </div>
  </div>
</div>
</body>
</html>
