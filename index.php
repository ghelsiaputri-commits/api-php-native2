<?php
require __DIR__ . '/src/database.php';

$stmt = $pdo->query("SELECT * FROM users");
$users = $stmt->fetchAll();

print_r($users);
