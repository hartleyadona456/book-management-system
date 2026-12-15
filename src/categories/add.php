<?php
require_once __DIR__ . '/../config/db.php';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    if ($name === '') {
        $error = 'Category name is required.';
    } else {
        try {
            $stmt = $pdo->prepare('INSERT INTO categories (name) VALUES (?)');
            $stmt->execute([$name]);
            header('Location: list.php');
            exit;
        } catch (PDOException $e) {
            $error = 'That category already exists.';
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head><title>Add Category</title></head>
<body>
  <h1>Add Category</h1>
  <p><a href="list.php">Back to categories</a></p>
  <?php if ($error): ?>
    <p style="color:red"><?= htmlspecialchars($error) ?></p>
  <?php endif; ?>
  <form method="post">
    <label>Name: <input type="text" name="name" required></label>
    <button type="submit">Save</button>
  </form>
</body>
</html>