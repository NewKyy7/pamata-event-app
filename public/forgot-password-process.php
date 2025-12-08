<?php
require "../src/config/env.php";
require "../src/config/Database.php";
require "../src/models/User.php";
require "../src/utils/Mailer.php";

$email = trim($_POST["email"]);

$db = (new Database())->connect();
$user = new User($db);
$mailer = new Mailer();

// CEK EMAIL ADA DI USERS
$check = $user->findByEmail($email);

if (!$check) {
    header("Location: forgot-password.php?error=not_found");
    exit;
}

// GENERATE TOKEN AMAN
$token = bin2hex(random_bytes(32));
$expires = date("Y-m-d H:i:s", strtotime("+15 minutes"));

// SIMPAN TOKEN KE DATABASE
$stmt = $db->prepare("INSERT INTO password_resets (email, token, expires_at) VALUES (?, ?, ?)");
$stmt->execute([$email, $token, $expires]);

// BUAT LINK RESET
$resetLink = "http://localhost/event-app/public/reset-password.php?token=" . urlencode($token);

// KIRIM EMAIL
$mailer->sendResetPassword($email, $resetLink);

// REDIRECT SUCCESS
header("Location: forgot-password.php?success=sent");
exit;
