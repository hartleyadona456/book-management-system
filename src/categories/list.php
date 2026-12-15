<?php
require_once __DIR__ . '/../config/db.php';
$categories = $pdo->query('SELECT id, name FROM categories ORDER BY name')->fetchAll();
?>
<!DOCTYPE html>
<html>
<head><title>Categories</title></head>
<body>
  <h1>Categories</h1>
  <p><a href="../index.php">Home</a> | <a href="add.php">Add category</a></p>
  <table border="1" cellpadding="6">
    <tr><th>ID</th><th>Name</th></tr>
    <?php foreach ($categories as $c): ?>
      <tr>
        <td><?= htmlspecialchars($c['id']) ?></td>
        <td><?= htmlspecialchars($c['name']) ?></td>
      </tr>
    <?php endforeach; ?>
  </table>
</body>
</html>