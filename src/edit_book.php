<?php
require_once 'db.php';

// POST = save
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    header('Content-Type: text/plain'); // always plain text
    $id = $_POST['id'] ?? null;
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
        if ($id) {
            $stmt = $pdo->prepare("UPDATE books SET title=?, author=?, year=?, isbn=?, copies=? WHERE id=?");
            $stmt->execute([$title, $author, $year, $isbn, $copies, $id]);
            echo "✅ Book updated successfully!";
        } else {
            $stmt = $pdo->prepare("INSERT INTO books (title, author, year, isbn, copies) VALUES (?, ?, ?, ?, ?)");
            $stmt->execute([$title, $author, $year, $isbn, $copies]);
            echo "✅ Book added successfully!";
        }
    } catch (PDOException $e) {
        if ($e->getCode() == 23000) echo "❌ Error: ISBN must be unique.";
        else echo "❌ Database error: " . htmlspecialchars($e->getMessage());
    }
    exit;
}

// GET = fetch book for modal
if (isset($_GET['id'])) {
    header('Content-Type: application/json');
    $id = (int)$_GET['id'];
    $stmt = $pdo->prepare("SELECT * FROM books WHERE id=?");
    $stmt->execute([$id]);
    $book = $stmt->fetch(PDO::FETCH_ASSOC);
    if ($book) echo json_encode($book);
    else echo json_encode(['error' => 'Book not found']);
    exit;
}
