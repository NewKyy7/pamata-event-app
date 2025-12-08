<?php
require "src/config/env.php";
require "src/config/Database.php";

$email = 'admin@pamata.com';
$plain = 'admin123';

$db = (new Database())->connect();
$stmt = $db->prepare("SELECT * FROM users WHERE email=? LIMIT 1");
$stmt->execute([$email]);
$data = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$data) {
    echo "Email tidak ditemukan\n";
    exit;
}

echo "ID: {$data['id']}  Email: {$data['email']}  Role: {$data['role']}<br>";
echo "DB-hash: " . $data['password'] . "<br>";
echo "password_verify: " . (password_verify($plain, $data['password']) ? 'TRUE' : 'FALSE');
