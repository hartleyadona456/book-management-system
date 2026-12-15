<?php
require __DIR__ . '/../config/db.php';

$categories = $pdo->query('SELECT id, name FROM categories ORDER BY name')->fetchAll();
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title    = trim($_POST['title'] ?? '');
    $author   = trim($_POST['author'] ?? '');
    $isbn     = trim($_POST['isbn'] ?? '');
    $category = (int) ($_POST['category_id'] ?? 0);
    $year     = (int) ($_POST['year_published'] ?? 0);
    $quantity = (int) ($_POST['quantity'] ?? 0);

    if ($title === '' || $author === '' || $isbn === '' || $category === 0) {
        $errors[] = 'Please fill in all fields.';
    }
    if ($year < 1901 || $year > (int) date('Y')) {
        $errors[] = 'Enter a year from 1901 up to this year.';
    }
    if ($quantity < 0) {
        $errors[] = 'Quantity cannot be negative.';
    }

    if (!$errors) {
        $stmt = $pdo->prepare(
            'INSERT INTO books (title, author, isbn, category_id, year_published, quantity)
             VALUES (?, ?, ?, ?, ?, ?)'
        );
        $stmt->execute([$title, $author, $isbn, $category, $year, $quantity]);
        header('Location: add.php?saved=1');
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add Book</title>
</head>
<body>
    <h1>Add Book</h1>

    <?php if (isset($_GET['saved'])): ?>
        <p style="color:green">Book saved!</p>
    <?php endif; ?>

    <?php foreach ($errors as $error): ?>
        <p style="color:red"><?= htmlspecialchars($error) ?></p>
    <?php endforeach; ?>

    <form method="post">
        <p>Title: <input type="text" name="title" maxlength="255" required></p>
        <p>Author: <input type="text" name="author" maxlength="255" required></p>
        <p>ISBN: <input type="text" name="isbn" maxlength="20" required></p>
        <p>Category:
            <select name="category_id" required>
                <option value="">-- Choose --</option>
                <?php foreach ($categories as $c): ?>
                    <option value="<?= $c['id'] ?>"><?= htmlspecialchars($c['name']) ?></option>
                <?php endforeach; ?>
            </select>
        </p>
        <p>Year published: <input type="number" name="year_published" min="1901" max="<?= date('Y') ?>" required></p>
        <p>Quantity: <input type="number" name="quantity" min="0" required></p>
        <button type="submit">Save Book</button>
    </form>
</body>
</html>