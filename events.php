<?php 
require_once __DIR__ . '/../includes/init.php';

// Fetch upcoming events
$stmt = $pdo->query('SELECT * FROM events WHERE event_date >= CURDATE() ORDER BY event_date ASC');
$events = $stmt->fetchAll();
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<title>Events - Helping Hands</title>
<style>
body {
  display: flex;
  min-height: 100vh;
  font-family: "Poppins", sans-serif;
  background: #f8fbff;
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
.sidebar h2 { font-size: 22px; margin-bottom: 25px; text-align: center; }
.sidebar a { color: white; text-decoration: none; padding: 12px 15px; border-radius: 8px; transition: 0.3s ease; }
.sidebar a:hover, .sidebar a.active { background: rgba(255,255,255,0.2); box-shadow: 0 0 10px rgba(255,255,255,0.2); }

.main-content { flex: 1; padding: 30px 40px; }
.hero { background: linear-gradient(135deg, #0073e6, #00a859); color: white; padding: 25px 20px; border-radius: 15px; text-align: center; box-shadow: 0 8px 20px rgba(0,115,230,0.2); }

/* Events List */
.event-card { background: white; padding: 20px; border-radius: 15px; box-shadow: 0 8px 20px rgba(0,115,230,0.1); margin-bottom: 25px; }
.event-card img { max-width: 100%; border-radius: 12px; margin-bottom: 15px; }
.event-card h3 { margin-bottom: 10px; color: #0073e6; }
.event-card p { line-height: 1.5; }
.btn { display: inline-block; background: #0073e6; color: white; padding: 8px 16px; border-radius: 8px; text-decoration: none; transition: 0.3s ease; font-weight: 600; }
.btn:hover { background: #00a859; }

@media (max-width: 768px) {
  body { flex-direction: column; }
  .sidebar { width: 100%; height: auto; flex-direction: row; flex-wrap: wrap; }
  .sidebar a { flex: 1 1 45%; text-align: center; margin-bottom: 10px; }
  .main-content { padding: 20px; }
}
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
  <section class="hero">
    <h1>Upcoming Events</h1>
    <p>Join our activities and make a difference in your community!</p>
  </section>

  <div style="margin-top:30px;">
    <?php if(count($events) > 0): ?>
      <?php foreach ($events as $ev): ?>
        <div class="event-card">
          <h3><?= e($ev['title']) ?> — <?= date('d-m-Y', strtotime($ev['event_date'])) ?></h3>
          <?php if (!empty($ev['image'])): ?>
            <img src="/ngo_project/public/uploads/<?= e($ev['image']) ?>" alt="<?= e($ev['title']) ?>">
          <?php endif; ?>
          <p><?= nl2br(e($ev['description'])) ?></p>
        </div>
      <?php endforeach; ?>
    <?php else: ?>
      <div class="event-card" style="text-align:center; color:#555;">
        <h3>No upcoming events at the moment.</h3>
        <p>Stay tuned for our future events!</p>
      </div>
    <?php endif; ?>
  </div>
</div>

</body>
</html>
