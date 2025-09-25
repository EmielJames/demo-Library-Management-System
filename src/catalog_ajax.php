<?php
include 'db.php';
$q = trim($_GET['q'] ?? '');
$user_id = (int)($_GET['user_id'] ?? 1);

$like = $q === '' ? '%' : $q . '%';
$stmt = $pdo->prepare("SELECT b.*, 
  (SELECT COUNT(*) FROM borrows br WHERE br.book_id=b.id AND br.returned_at IS NULL) AS borrowed_count
  FROM books b
  WHERE b.title LIKE ? OR b.author LIKE ? OR b.isbn LIKE ?
  ORDER BY b.id DESC");
$stmt->execute([$like, $like, $like]);

while ($r = $stmt->fetch()) {
    $available = max(0, $r['copies'] - $r['borrowed_count']);
    echo "<tr data-id=\"{$r['id']}\">";
    echo "<td>".htmlspecialchars($r['title'])."</td>";
    echo "<td>".htmlspecialchars($r['author'])."</td>";
    echo "<td>".htmlspecialchars($r['year'])."</td>";
    echo "<td>".htmlspecialchars($r['isbn'])."</td>";
    echo "<td>{$available} / {$r['copies']}</td>";
    echo "<td class=\"text-center\">";
    // librarian actions require front-end role; server not enforcing here
    // show borrow button if available
    if ($available > 0) {
        echo "<button class='btn btn-sm btn-success btn-borrow' data-id='{$r['id']}'><i class='bi bi-arrow-right-circle'></i> Borrow</button> ";
    } else {
        echo "<button class='btn btn-sm btn-secondary' disabled><i class='bi bi-lock'></i> Unavailable</button> ";
    }
    // return button if user has active borrow
    $check = $pdo->prepare("SELECT id FROM borrows WHERE book_id=? AND user_id=? AND returned_at IS NULL");
    $check->execute([$r['id'],$user_id]);
    if ($check->fetch()) {
        echo "<button class='btn btn-sm btn-warning btn-return' data-id='{$r['id']}'><i class='bi bi-arrow-left-circle'></i> Return</button>";
    }
    echo "</td></tr>";
}
