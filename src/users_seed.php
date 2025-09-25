<?php
// users_seed.php
include 'db.php';

$exists = (int)$pdo->query("SELECT COUNT(*) FROM users")->fetchColumn();
if ($exists > 0) {
    echo "Users exist. Exit.";
    exit;
}

$pdo->prepare("INSERT INTO users (name, role) VALUES (?, ?)")->execute(['Alice (Librarian)', 'librarian']);
$pdo->prepare("INSERT INTO users (name, role) VALUES (?, ?)")->execute(['Bob (User)', 'user']);

echo "Seeded users.";
