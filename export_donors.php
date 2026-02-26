<?php 
require_once __DIR__ . '/../includes/init.php';
if (!is_admin_logged_in()) redirect('login.php');

$stmt = $pdo->query('
    SELECT donations.id, COALESCE(users.name, donations.donor_name) AS name, donations.amount, donations.created_at
    FROM donations 
    LEFT JOIN users ON users.id = donations.user_id 
    ORDER BY donations.created_at DESC
');
$rows = $stmt->fetchAll();

header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename=donors.csv');
$out = fopen('php://output', 'w');
fputcsv($out, ['ID','Name','Amount','Date']);  // Removed 'Message'
foreach ($rows as $r) {
    fputcsv($out, [$r['id'],$r['name'],$r['amount'],$r['created_at']]);
}
fclose($out);
exit;
