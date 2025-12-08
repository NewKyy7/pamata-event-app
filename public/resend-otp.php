<?php
require "../src/config/env.php";
require "../src/config/Database.php";
require "../src/models/PendingUser.php";
require "../src/utils/Mailer.php";

$email = $_GET["email"] ?? null;
if (!$email) die("Invalid access");

$db = (new Database())->connect();
$pending = new PendingUser($db);
$mailer = new Mailer();

$user = $pending->findByEmail($email);

if (!$user) die("Invalid user.");

// LIMIT SPAM 3x
if ($user["resend_count"] >= 3) {
    header("Location: verify-otp.php?email=$email&error=limit_reached");
    exit;
}

// Cooldown
$now = time();
$last = strtotime($user["last_resend"] ?? "1970-01-01");

if ($now - $last < 60) {
    $wait = 60 - ($now - $last);
    header("Location: verify-otp.php?email=$email&error=cooldown&wait=$wait");
    exit;
}

// Generate OTP baru
$newOTP = rand(100000, 999999);

// Update database
$pending->updateOtp($email, $newOTP);

// Kirim email
$mailer->sendOtp($email, $newOTP);

// Redirect
header("Location: verify-otp.php?email=$email&success=resend_sent");
?>
