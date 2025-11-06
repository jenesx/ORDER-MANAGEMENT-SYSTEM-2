<?php
require_once __DIR__ . '/config.php';
$username = 'superadmin';
$password = 'SuperPass123';
$firstname = 'Super';
$lastname = 'Admin';
$stmt = $pdo->prepare("SELECT id FROM users WHERE username = ?");
$stmt->execute([$username]);
if ($stmt->fetch()) {
    echo "Superadmin already exists.";
    exit;
}
$hash = password_hash($password, PASSWORD_DEFAULT);
$insert = $pdo->prepare("INSERT INTO users (username, firstname, lastname, role, password) VALUES (?, ?, ?, 'superadmin', ?)");
$insert->execute([$username, $firstname, $lastname, $hash]);
echo "Superadmin created.<br>Username: $username<br>Password: $password";
?>
