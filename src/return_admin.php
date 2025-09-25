<?php
include 'db.php';
parse_str(file_get_contents("php://input"), $input);
$borrow_id = (int)($input['borrow_id'] ?? 0);

if (!$borrow_id) { echo "❌ Invalid request."; exit; }

try {
    $stmt = $pdo->prepare("UPDATE borrows SET returned_at = NOW() WHERE id = ? AND returned_at IS NULL");
    $stmt->execute([$borrow_id]);
    if ($stmt->rowCount() > 0) {
        echo "✅ Book marked as returned.";
    } else {
        echo "❌ Already returned or invalid borrow ID.";
    }
} catch (PDOException $e) {
    error_log("return_admin.php error: " . $e->getMessage());
    echo "Database error.";
}
