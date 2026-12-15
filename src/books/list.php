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
            <td>
                <a href="edit.php?id=<?= $book['id'] ?>">Edit</a>
                <form method="post" action="delete.php" style="display:inline"
                      onsubmit="return confirm('Delete this book?')">
                    <input type="hidden" name="id" value="<?= $book['id'] ?>">
                    <button type="submit">Delete</button>
                </form>
            </td>
        </tr>
        <?php endforeach; ?>
        <?php if (!$books): ?>
            <tr><td colspan="7">No books found.</td></tr>
        <?php endif; ?>
    </table>
</body>
</html>