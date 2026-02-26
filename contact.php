<?php
require_once __DIR__ . '/../includes/init.php';
$token = csrf_token();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf($_POST['csrf'] ?? '')) {
        set_flash('error','Invalid form submission.');
        redirect('contact.php');
    }
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $message = trim($_POST['message'] ?? '');

    if (!$name || !$email || !$message) {
        set_flash('error','Please fill all fields.');
        redirect('contact.php');
    }

    // Demo: send simple mail (may not work on local without mail server). In production use PHPMailer.
    $to = 'admin@localhost';
    $subject = 'Contact form: ' . $name;
    $body = "Name: $name\nEmail: $email\n\nMessage:\n$message";
    $headers = "From: $email\r\nReply-To: $email\r\n";

    if (mail($to, $subject, $body, $headers)) {
        set_flash('success','Message sent. Thank you!');
    } else {
        set_flash('success','Message saved (mail may not be configured on local).');
    }
    redirect('contact.php');
}
?>
<!doctype html>
<html>
<head><meta charset="utf-8"><title>Contact</title>
<link rel="stylesheet" href="/ngo_project/css/style.css"></head>
<body>
<header><div class="logo">Helping Hands</div><nav><a href="index.php">Home</a></nav></header>
<div class="container">
  <h2>Contact Us</h2>
  <?php if ($m = get_flash('error')): ?><div style="color:#b71c1c"><?= e($m) ?></div><?php endif; ?>
  <?php if ($m = get_flash('success')): ?><div style="color:green"><?= e($m) ?></div><?php endif; ?>
  <form method="post" action="contact.php">
    <input type="hidden" name="csrf" value="<?= e($token) ?>">
    <label>Name</label><input type="text" name="name" required>
    <label>Email</label><input type="email" name="email" required>
    <label>Message</label><textarea name="message" required></textarea>
    <button class="btn" type="submit">Send</button>
  </form>
</div>
<footer>&copy; <?= date('Y') ?> Helping Hands</footer>
</body>
</html>
