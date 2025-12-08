<?php
require "../src/config/env.php";
require "../src/config/Database.php";
require "../src/models/User.php";

$token = $_POST["token"];
$password = $_POST["password"];
$confirm = $_POST["password_confirm"];

if ($password !== $confirm) {
    die("Password tidak sama.");
}

$db = (new Database())->connect();

// CEK TOKEN MASIH VALID
$stmt = $db->prepare("SELECT * FROM password_resets WHERE token=? AND expires_at > NOW()");
$stmt->execute([$token]);
$data = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$data) {
    die("Token invalid atau kadaluarsa.");
}

$email = $data["email"];

$user = new User($db);

$newPass = password_hash($password, PASSWORD_DEFAULT);

// UPDATE PASSWORD USER
$stmt = $db->prepare("UPDATE users SET password=? WHERE email=?");
$stmt->execute([$newPass, $email]);

// HAPUS TOKEN
$stmt = $db->prepare("DELETE FROM password_resets WHERE email=?");
$stmt->execute([$email]);

// REDIRECT KE LOGIN
header("Location: login.php?success=password_reset");
exit;
