<?php
// Reset Admin Password
require __DIR__ . '/src/Core/Database.php';

$config = require __DIR__ . '/config/db.php';
$conn = new PDO("sqlite:{$config['dbname']}");

$newHash = password_hash('admin123', PASSWORD_DEFAULT);
$stmt = $conn->prepare("UPDATE users SET password_hash = :hash WHERE login = 'admin'");
$stmt->execute(['hash' => $newHash]);

echo "Admin password updated properly.\n";

// Verify
$stmt = $conn->query("SELECT * FROM users WHERE login = 'admin'");
$user = $stmt->fetch(PDO::FETCH_ASSOC);

if (password_verify('admin123', $user['password_hash'])) {
    echo "Verification successful!";
} else {
    echo "Verification failed!";
}
