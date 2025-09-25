<?php
require_once __DIR__ . '/db.php';

$book_id = filter_input(INPUT_GET, 'book_id', FILTER_VALIDATE_INT);
if (!$book_id) {
    echo json_encode(['error' => 'Invalid book ID']);
    exit;
}

$stmt = $pdo->prepare("
    SELECT br.id, u.name AS user_name, br.borrowed_at, br.returned_at
    FROM borrows br
    JOIN users u ON u.id = br.user_id
    WHERE br.book_id = ?
    ORDER BY br.borrowed_at DESC
");
$stmt->execute([$book_id]);

echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
