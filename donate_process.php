<?php 
require_once __DIR__ . '/../includes/init.php';
if (!is_logged_in()) redirect('login.php');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('donate.php');
}

if (!verify_csrf($_POST['csrf'] ?? '')) {
    set_flash('error','Invalid form submission.');
    redirect('donate.php');
}

$donor_name = trim($_POST['donor_name'] ?? '');
$donor_email = trim($_POST['donor_email'] ?? '');
$amount = floatval($_POST['amount'] ?? 0);

if ($amount <= 0) {
    set_flash('error','Please enter a valid amount.');
    redirect('donate.php');
}

$txn = strtoupper(bin2hex(random_bytes(4))); // Example TXN ID
$payment_status = 'completed';

// Insert into donations table
$stmt = $pdo->prepare('INSERT INTO donations (user_id, donor_name, donor_email, amount, payment_status, txn_id) VALUES (?,?,?,?,?,?)');
$stmt->execute([$_SESSION['user_id'], $donor_name, $donor_email, $amount, $payment_status, $txn]);

set_flash('success', 'Thank you, ' . htmlspecialchars($donor_name) . '! Your donation of ₹' . htmlspecialchars($amount) . ' was successful. TXN: ' . htmlspecialchars($txn));
redirect('donate.php');
