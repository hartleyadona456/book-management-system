<?php
require __DIR__ . '/../config/db.php';

$sql = 'SELECT books.*, categories.name AS category
        FROM books
        LEFT JOIN categories ON books.category_id = categories.id
        ORDER BY books.title';
$books = $pdo->query($sql)->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Book List</title>
</head>
<body>
    <h1>Book List</h1>
    <p><a href="add.php">+ Add Book</a></p>

    <!-- SEARCH FORM GOES HERE -->

    <table border="1" cellpadding="6">
        <tr>
            <th>Title</th><th>Author</th><th>ISBN</th>
            <th>Category</th><th>Year</th><th>Quantity</th><th>Actions</th>
        </tr>
        <?php foreach ($books as $book): ?>
        <tr>
            <td><?= htmlspecialchars($book['title']) ?></td>
            <td><?= htmlspecialchars($book['author']) ?></td>
            <td><?= htmlspecialchars($book['isbn'] ?? '') ?></td>
            <td><?= htmlspecialchars($book['category'] ?? 'None') ?></td>
            <td><?= htmlspecialchars($book['year_published'] ?? '') ?></td>
            <td><?= (int) $book['quantity'] ?></td>
            <td></td>
        </tr>
        <?php endforeach; ?>
    </table>
</body>
</html>