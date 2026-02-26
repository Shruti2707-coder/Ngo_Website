<?php
require_once __DIR__ . '/../includes/init.php';
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>NGO WEBSITE | NGO Home</title>
  <link rel="stylesheet" href="../css/style.css">
</head>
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

<!-- HERO SECTION -->
<section class="hero" style="text-align:center; padding:100px 20px; background:linear-gradient(135deg, #0073e6, #00a859); color:white;">
  <h1 style="font-size:48px; margin-bottom:20px;">Together, We Can Change Lives 🌍</h1>
  <p style="font-size:20px; margin-bottom:30px;">Join us in spreading kindness and hope to underprivileged communities.</p>
  <a href="donate.php" class="btn" style="background:white; color:#0073e6; font-weight:600;">Donate Now</a>
</section>

<!-- ABOUT SECTION -->
<section class="container" id="about">
   
<center><h2>Who We Are</h2></center> <br>
  <p>Helping Hands is a registered NGO committed to making a lasting difference in society by addressing issues like education, healthcare, and women empowerment. Our volunteers and donors work tirelessly to create a sustainable impact on lives.</p>
  <p>Since our foundation, we have successfully reached thousands of families through various programs, campaigns, and events.</p>
</section>
 

<!-- MISSION SECTION -->
<section class="container" style="background:#f9fcff;">
  <center><h2>Our Mission</h2></center> <br>
  <ul style="list-style-type:disc; padding-left:30px;">
    <li>Provide access to education for every child</li>
    <li>Support health awareness and free medical camps</li>
    <li>Empower women through skill development programs</li>
    <li>Promote environmental awareness and tree plantation drives</li>
  </ul>
</section>

<!-- IMPACT SECTION -->
<section class="container" style="text-align:center;">
  <center><h2>Our Impact in Numbers</h2></center> <br>
  <div style="display:flex; justify-content:space-around; flex-wrap:wrap;">
    <div>
      <h3 style="color:#0073e6;">10,000+</h3>
      <p>Lives Impacted</p>
    </div>
    <div>
      <h3 style="color:#0073e6;">250+</h3>
      <p>Volunteers</p>
    </div>
    <div>
      <h3 style="color:#0073e6;">120+</h3>
      <p>Events Organized</p>
    </div>
    <div>
      <h3 style="color:#0073e6;">500+</h3>
      <p>Scholarships Provided</p>
    </div>
  </div>
</section>

<!-- EVENTS PREVIEW -->
<section class="container">
  <center><h2>Upcoming Events</h2></center> <br>
  <p>Be part of our upcoming initiatives to make a difference:</p>
  <table>
    <tr>
      <th>Event</th>
      <th>Date</th>
      <th>Location</th>
      <th>Join</th>
    </tr>
    <tr>
      <td>Health Awareness Camp</td>
      <td>Oct 20, 2025</td>
      <td>Akola, Maharashtra</td>
      <td><a href="events.php" class="btn">View</a></td>
    </tr>
    <tr>
      <td>Tree Plantation Drive</td>
      <td>Nov 5, 2025</td>
      <td>Amravati, Maharashtra</td>
      <td><a href="events.php" class="btn">View</a></td>
    </tr>
  </table>
</section>

<!-- DONATE CTA -->
<section class="container" style="text-align:center; background:#0073e6; color:white;">
  <center><h2>Every Contribution Matters 💙</h2></center> <br>
  <p>Your donations directly fund our education, healthcare, and women empowerment initiatives.</p>
  <a href="donate.php" class="btn" style="background:white; color:#0073e6;">Donate Now</a>
</section>

<!-- FOOTER -->
<footer>
  <p>© <?= date('Y') ?> NGO WEBSITE | All Rights Reserved.</p>
  <p>Contact: info@helpinghands.org | +91 98765 43210</p>
</footer>

<script src="../js/main.js"></script>
</body>
</html>
