<?php
require_once __DIR__ . '/../includes/init.php';
if (!is_logged_in()) redirect('login.php');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf($_POST['csrf'] ?? '')) {
        set_flash('error', 'Invalid form submission.');
        redirect('volunteer.php');
    }

    $user_id = $_SESSION['user_id'];
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $message = trim($_POST['message'] ?? '');

    if (empty($name) || empty($email) || empty($phone)) {
        set_flash('error', 'Please fill all required fields.');
        redirect('volunteer.php');
    }

    $stmt = $pdo->prepare('INSERT INTO volunteers (user_id, name, email, phone, message, status) VALUES (?, ?, ?, ?, ?, ?)');
    $stmt->execute([$user_id, $name, $email, $phone, $message, 'pending']);

    set_flash('success', 'Thank you for volunteering! Our team will contact you soon.');
    redirect('volunteer.php');
}
?>
