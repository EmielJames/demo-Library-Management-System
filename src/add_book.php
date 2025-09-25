<?php
include 'db.php';

$title = trim($_POST['title'] ?? '');
$author = trim($_POST['author'] ?? '');
$year = (int)($_POST['year'] ?? 0);
$isbn = trim($_POST['isbn'] ?? '');
$copies = max(1, (int)($_POST['copies'] ?? 1));

if ($title === '' || $author === '' || $year <= 0 || $isbn === '') {
    echo "❌ All fields are required and must be valid.";
    exit;
}

try {
    $stmt = $pdo->prepare("INSERT INTO books (title, author, year, isbn, copies) VALUES (?, ?, ?, ?, ?)");
    $stmt->execute([$title, $author, $year, $isbn, $copies]);
    echo "✅ Book added successfully!";
} catch (PDOException $e) {
    if ($e->getCode() == 23000) echo "❌ Error: ISBN must be unique.";
    else echo "Database error: " . htmlspecialchars($e->getMessage());
}
