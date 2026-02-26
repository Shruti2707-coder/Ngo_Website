<?php
require_once __DIR__ . '/../includes/init.php';
$token = csrf_token();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf($_POST['csrf'] ?? '')) {
        set_flash('error','Invalid form submission.');
        redirect('register.php');
    }
    $name = trim($_POST['name'] ?? '');
    $email = strtolower(trim($_POST['email'] ?? ''));
    $password = $_POST['password'] ?? '';

    if (!$name || !$email || !$password) {
        set_flash('error','Please fill all required fields.');
        redirect('register.php');
    }

    $hash = password_hash($password, PASSWORD_DEFAULT);
    try {
        $stmt = $pdo->prepare('INSERT INTO users (name,email,password) VALUES (?,?,?)');
        $stmt->execute([$name,$email,$hash]);
        set_flash('success','Registration successful. Please login.');
        redirect('login.php');
    } catch (PDOException $e) {
        set_flash('error','Email already registered.');
        redirect('register.php');
    }
}
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Register | Helping Hands</title>
  <link rel="stylesheet" href="../css/style.css">
  <style>
    /* Additional styling for the registration page */
    .register-section {
        display: flex;
        flex-wrap: wrap;
        justify-content: space-between;
        align-items: center;
        background: linear-gradient(120deg, #f0f8ff, #ffffff);
        border-radius: 15px;
        padding: 40px;
        box-shadow: 0 8px 20px rgba(0,0,0,0.1);
    }

    .register-info {
        flex: 1;
        min-width: 280px;
        padding: 20px;
    }

    .register-info h2 {
        color: #0073e6;
        margin-bottom: 15px;
    }

    .register-info p {
        font-size: 16px;
        color: #555;
        margin-bottom: 20px;
    }

    .register-form {
        flex: 1;
        min-width: 320px;
        padding: 20px;
        background: #fff;
        border-radius: 15px;
        box-shadow: 0 4px 15px rgba(0,115,230,0.1);
        transition: transform 0.3s ease;
    }

    .register-form:hover {
        transform: translateY(-5px);
    }

    .register-form label {
        font-weight: 600;
        color: #0073e6;
        margin-bottom: 5px;
        display: block;
    }

    .flash-message {
        background: #fce4ec;
        color: #b71c1c;
        padding: 10px 15px;
        border-radius: 8px;
        margin-bottom: 15px;
    }

    .success-message {
        background: #e3f7e9;
        color: #007a33;
        padding: 10px 15px;
        border-radius: 8px;
        margin-bottom: 15px;
    }

    .why-join {
        background: #f9fcff;
        padding: 40px 20px;
        border-radius: 15px;
        text-align: center;
    }

    .why-join h2 {
        color: #0073e6;
        margin-bottom: 20px;
    }

    .why-join ul {
        list-style: none;
        display: flex;
        flex-wrap: wrap;
        justify-content: center;
        gap: 30px;
    }

    .why-join li {
        background: white;
        border-radius: 12px;
        box-shadow: 0 4px 12px rgba(0,115,230,0.15);
        padding: 20px;
        max-width: 250px;
        transition: transform 0.3s;
    }

    .why-join li:hover {
        transform: scale(1.05);
    }

    .testimonial {
        background: #0073e6;
        color: white;
        text-align: center;
        padding: 40px 20px;
        border-radius: 15px;
        margin-top: 40px;
    }

    .testimonial p {
        font-style: italic;
    }
  </style>
</head>
<body>

<header>
  <div class="logo">NGO WEBSITE</div>
  <nav>
    <a href="index.php">Home</a>
    <a href="login.php">Login</a>
  </nav>
</header>

<!-- HERO -->
<section class="hero" style="padding:80px 20px;">
  <h1>Join the Helping Hands Family 🤝</h1>
  <p>Together, we can make the world a kinder place. Register to become part of our mission.</p>
</section>

<!-- REGISTER SECTION -->
<div class="container register-section">
  <div class="register-info">
    <h2>Why Become a Member?</h2>
    <p>As a member of Helping Hands, you’ll get access to community events, volunteer opportunities, and our donor rewards program.</p>
    <ul>
      <li>✔ Participate in field programs</li>
      <li>✔ Access training & webinars</li>
      <li>✔ Get NGO updates & recognition</li>
    </ul>
  </div>

  <div class="register-form">
    <h2>Register</h2>

    <?php if ($m = get_flash('error')): ?>
      <div class="flash-message"><?= e($m) ?></div>
    <?php elseif ($s = get_flash('success')): ?>
      <div class="success-message"><?= e($s) ?></div>
    <?php endif; ?>

    <form method="post" action="register.php">
      <input type="hidden" name="csrf" value="<?= e($token) ?>">

      <label>Name</label>
      <input type="text" name="name" required>

      <label>Email</label>
      <input type="email" name="email" required>

      <label>Password</label>
      <input type="password" name="password" required>

      <button class="btn" type="submit">Register</button>
    </form>
  </div>
</div>

<!-- WHY JOIN SECTION -->
<section class="why-join">
  <h2>Why Support Helping Hands?</h2>
  <ul>
    <li><strong>Transparent Operations:</strong><br>Track where every donation goes.</li>
    <li><strong>Community-Driven:</strong><br>Every project is led by local volunteers.</li>
    <li><strong>Real Impact:</strong><br>1000+ children educated in rural India.</li>
  </ul>
</section>

<!-- TESTIMONIAL -->
<section class="testimonial">
  <h2>What Our Members Say</h2>
  <p>"Becoming a part of Helping Hands changed my life — I’ve learned so much about giving back!"</p>
  <h4>- Priya Sharma, Volunteer</h4>
</section>

<footer>
  <p>© <?= date('Y') ?> Helping Hands | All Rights Reserved</p>
  <p>Contact: support@helpinghands.org | +91 98765 43210</p>
</footer>

</body>
</html>
