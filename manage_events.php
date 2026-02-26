<?php
require_once __DIR__ . '/../includes/init.php';
if (!is_admin_logged_in()) redirect('login.php');

$err = '';
// handle add
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $desc = trim($_POST['description'] ?? '');
    $date = $_POST['event_date'] ?? null;
    $imageName = null;

    if (!empty($_FILES['image']['name'])) {
        $allowed = ['image/jpeg','image/png','image/gif'];
        $tmp = $_FILES['image']['tmp_name'];
        $mime = mime_content_type($tmp);
        if (!in_array($mime, $allowed)) $err = 'Invalid image type';
        else {
            $ext = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
            $imageName = uniqid('ev_') . '.' . $ext;
            move_uploaded_file($tmp, __DIR__ . '/../public/uploads/' . $imageName);
        }
    }

    if (!$err) {
        $stmt = $pdo->prepare('INSERT INTO events (title,description,event_date,image) VALUES (?,?,?,?)');
        $stmt->execute([$title,$desc,$date,$imageName]);
        redirect('manage_events.php');
    }
}

// delete
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $pdo->prepare('DELETE FROM events WHERE id = ?')->execute([$id]);
    redirect('manage_events.php');
}

$events = $pdo->query('SELECT * FROM events ORDER BY event_date DESC')->fetchAll();
?>
<!doctype html>
<html>
<head><meta charset="utf-8"><title>Manage Events</title>
<link rel="stylesheet" href="../css/style.css"></head>
<body>
<header><div class="logo">Admin</div><nav><a href="index.php">Dashboard</a></nav></header>
<div class="container">
  <h2>Events</h2>
  <?php if ($err): ?><div style="color:#b71c1c"><?= e($err) ?></div><?php endif; ?>
  <form method="post" enctype="multipart/form-data">
    <label>Title</label><input type="text" name="title" required>
    <label>Date</label><input type="date" name="event_date">
    <label>Description</label><textarea name="description"></textarea>
    <label>Image</label><input type="file" name="image" accept="image/*">
    <button class="btn" type="submit">Add Event</button>
  </form>

  <h3 class="mt-4">Existing Events</h3>
  <table>
    <thead><tr><th>ID</th><th>Title</th><th>Date</th><th>Image</th><th>Action</th></tr></thead>
    <tbody>
      <?php foreach ($events as $ev): ?>
        <tr>
          <td><?= e($ev['id']) ?></td>
          <td><?= e($ev['title']) ?></td>
          <td><?= e($ev['event_date']) ?></td>
          <td><?php if ($ev['image']): ?><img src="/ngo_project/public/uploads/<?= e($ev['image']) ?>" style="max-width:100px"><?php endif; ?></td>
          <td><a class="btn" href="?delete=<?= e($ev['id']) ?>" onclick="return confirm('Delete?')">Delete</a></td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>
</body>
</html>
