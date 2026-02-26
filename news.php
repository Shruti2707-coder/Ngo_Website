<?php 
require_once __DIR__ . '/../includes/init.php';
if (!is_logged_in()) redirect('login.php');

// Fetch user's donations
$stmt = $pdo->prepare('SELECT * FROM donations WHERE user_id = ? ORDER BY created_at DESC');
$stmt->execute([$_SESSION['user_id']]);
$donations = $stmt->fetchAll();

// Fetch total donations
$stmt2 = $pdo->prepare('SELECT SUM(amount) as total FROM donations WHERE user_id = ?');
$stmt2->execute([$_SESSION['user_id']]);
$total = $stmt2->fetch()['total'] ?? 0;

// Fetch latest news (limit 3)
$stmt3 = $pdo->query('SELECT * FROM news ORDER BY created_at DESC LIMIT 3');
$latest_news = $stmt3->fetchAll();
?>

<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<title>News - Helping Hands</title>
<style>
body {
  display: flex;
  min-height: 100vh;
  font-family: "Poppins", sans-serif;
  background: #f8fbff;
  margin:0;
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
}

/* MAIN CONTENT */
.main-content {
  flex: 1;
  padding: 30px 40px;
}

/* NEWS CARDS */
.news-card {
  background: white;
  padding: 20px;
  border-radius: 15px;
  box-shadow: 0 8px 20px rgba(0,115,230,0.1);
  margin-bottom: 25px;
}
.news-card h3 {
  color: #0073e6;
  margin-bottom: 10px;
}
.news-card img {
  max-width: 100%;
  border-radius: 12px;
  margin-bottom: 10px;
}
.news-card p {
  line-height: 1.5;
  overflow: hidden;
}

/* READ MORE BUTTON */
.read-more {
  display: inline-block;
  margin-top: 10px;
  background: #0073e6;
  color: white;
  padding: 6px 14px;
  border-radius: 6px;
  text-decoration: none;
  font-weight: 600;
  cursor: pointer;
}
.read-more:hover {
  background: #00a859;
}

/* RESPONSIVE */
@media (max-width: 768px) {
  body { flex-direction: column; }
  .sidebar { width: 100%; height: auto; flex-direction: row; flex-wrap: wrap; }
  .sidebar a { flex: 1 1 45%; text-align: center; margin-bottom: 10px; }
  .main-content { padding: 20px; }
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
  <a href="news.php">News</a>
  <a href="logout.php">Logout</a>
</div>

<!-- MAIN CONTENT -->
<div class="main-content">
  <h1>Latest News</h1>
  <div style="margin-top:20px;">
    <!-- LATEST NEWS -->
<section class="cards" style="margin-top:40px;">
  <?php if(!empty($latest_news)): ?>
    <?php foreach($latest_news as $n): ?>
      <div class="card">
        <h3><?= e($n['title']) ?></h3>
        <p><?= nl2br(e(substr($n['content'],0,100))) ?>...</p>
        <a class="btn" href="news.php">Read More</a>
      </div>
    <?php endforeach; ?>
  <?php else: ?>
    <div class="card">
      <h3>No Latest News</h3>
      <p>Stay tuned for updates!</p>
    </div>
  <?php endif; ?>
</section>

    <?php if(!empty($news)): ?>
      <?php foreach ($news as $n): ?>
      <div class="news-card">
        <h3><?= e($n['title']) ?> — <?= e(date('d M, Y', strtotime($n['created_at']))) ?></h3>
        <?php if(!empty($n['image'])): ?>
          <img src="/ngo_project/public/uploads/<?= e($n['image']) ?>" alt="<?= e($n['title']) ?>">
        <?php endif; ?>
        <p class="news-content"><?= nl2br(e(substr($n['content'],0,250))) ?>...</p>
        <span class="full-news" style="display:none;"><?= nl2br(e($n['content'])) ?></span>
        <a class="read-more" onclick="toggleNews(this)">Read More</a>
      </div>
      <?php endforeach; ?>
    <?php else: ?>
      <p>No news available at the moment. Stay tuned!</p>
    <?php endif; ?>
  </div>
</div>

<script>
function toggleNews(btn){
  const newsCard = btn.parentElement;
  const full = newsCard.querySelector('.full-news');
  const short = newsCard.querySelector('.news-content');
  if(full.style.display === "none"){
    short.style.display = "none";
    full.style.display = "block";
    btn.textContent = "Read Less";
  } else {
    short.style.display = "block";
    full.style.display = "none";
    btn.textContent = "Read More";
  }
}
</script>

</body>
</html>
