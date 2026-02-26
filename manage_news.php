<?php
require_once __DIR__ . '/../includes/init.php';
if (!is_admin_logged_in()) redirect('login.php');

$err = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $content = trim($_POST['content'] ?? '');
    $imageName = null;

    if (!empty($_FILES['image']['name'])) {
        $allowed = ['image/jpeg','image/png','image/gif'];
        $tmp = $_FILES['image']['tmp_name'];
        $mime = mime_content_type($tmp);
        if (!in_array($mime, $allowed)) $err = 'Invalid image type';
        else {
            $ext = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
            $imageName = uniqid('news_') . '.' . $ext;
            move_uploaded_file($tmp, __DIR__ . '/../public/uploads/' . $imageName);
        }
    }

    if (!$err) {
        $pdo->prepare('INSERT INTO news (title,content,image) VALUES (?,?,?)')->execute([$title,$content,$imageName]);
        redirect('manage_news.php');
    }
}

// delete
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $pdo->prepare('DELETE FROM news WHERE id = ?')->execute([$id]);
    redirect('manage_news.php');
}

$news = $pdo->query('SELECT * FROM news ORDER BY created_at DESC')->fetchAll();
?>
<!doctype html>
<html>
<head><meta charset="utf-8"><title>Manage News</title>
<link rel="stylesheet" href="../css/style.css"></head>
<body>
<header><div class="logo">Admin</div><nav><a href="index.php">Dashboard</a></nav></header>
<div class="container">
  <h2>News</h2>
  <?php if ($err): ?><div style="color:#b71c1c"><?= e($err) ?></div><?php endif; ?>
  <form method="post" enctype="multipart/form-data">
    <label>Title</label><input type="text" name="title" required>
    <label>Content</label><textarea name="content"></textarea>
    <label>Image</label><input type="file" name="image" accept="image/*">
    <button class="btn">Add News</button>
  </form>

  <h3>Existing News</h3>
  <table>
    <thead><tr><th>ID</th><th>Title</th><th>Image</th><th>Action</th></tr></thead>
    <tbody>
      <?php foreach ($news as $n): ?>
      <tr>
        <td><?= e($n['id']) ?></td>
        <td><?= e($n['title']) ?></td>
        <td><?php if ($n['image']): ?><img src="/ngo_project/public/uploads/<?= e($n['image']) ?>" style="max-width:100px"><?php endif; ?></td>
        <td><a class="btn" href="?delete=<?= e($n['id']) ?>" onclick="return confirm('Delete?')">Delete</a></td>
      </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>
</body>
</html>
