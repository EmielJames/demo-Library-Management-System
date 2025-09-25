<?php
include 'db.php';
parse_str(file_get_contents("php://input"), $input);
$book_id = (int)($input['book_id'] ?? 0);
$user_id = (int)($input['user_id'] ?? 0);

if (!$book_id || !$user_id) { echo "❌ Invalid request."; exit; }

$stmt = $pdo->prepare("SELECT id FROM borrows WHERE book_id=? AND user_id=? AND returned_at IS NULL LIMIT 1");
$stmt->execute([$book_id, $user_id]);
$row = $stmt->fetch();
if (!$row) { echo "❌ No active borrow found."; exit; }

$upd = $pdo->prepare("UPDATE borrows SET returned_at=NOW() WHERE id=?");
$upd->execute([$row['id']]);
echo "✅ Book returned.";
