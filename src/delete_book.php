<?php
// delete_book.php
include 'db.php';

$id = (int)($_GET['id'] ?? 0);
if ($id > 0) {
    $stmt = $pdo->prepare("DELETE FROM books WHERE id = ?");
    $stmt->execute([$id]);
}
// Redirect back to index (use absolute or relative as needed)
header('Location: index.php');
exit;
