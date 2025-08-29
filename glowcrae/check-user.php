<?php
require_once __DIR__ . '/inc/init.php';
require_once __DIR__ . '/inc/db.php';

echo "Checking user table structure...\n";

$stmt = $pdo->query("PRAGMA table_info(users)");
$columns = $stmt->fetchAll();

echo "User table columns:\n";
foreach ($columns as $column) {
    echo "- " . $column['name'] . " (" . $column['type'] . ")\n";
}

echo "\nChecking user data:\n";
$stmt = $pdo->query("SELECT * FROM users LIMIT 1");
$user = $stmt->fetch();

if ($user) {
    echo "Sample user data:\n";
    foreach ($user as $key => $value) {
        echo "- $key: $value\n";
    }
} else {
    echo "No users found\n";
}
?>
