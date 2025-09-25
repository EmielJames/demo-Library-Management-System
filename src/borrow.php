<?php
include 'db.php';
parse_str(file_get_contents("php://input"), $input);
$book_id = (int)($input['book_id'] ?? 0);
$user_id = (int)($input['user_id'] ?? 0);

if (!$book_id || !$user_id) { echo "❌ Invalid request."; exit; }

// check available copies
$stmt = $pdo->prepare("SELECT copies, (SELECT COUNT(*) FROM borrows WHERE book_id=? AND returned_at IS NULL) AS borrowed FROM books WHERE id=?");
$stmt->execute([$book_id, $book_id]);
$b = $stmt->fetch();
if (!$b) { echo "❌ Book not found."; exit; }

$available = $b['copies'] - $b['borrowed'];
if ($available <= 0) { echo "❌ No copies available."; exit; }

// create borrow
$ins = $pdo->prepare("INSERT INTO borrows (book_id, user_id) VALUES (?, ?)");
$ins->execute([$book_id, $user_id]);
echo "✅ Book borrowed successfully.";
