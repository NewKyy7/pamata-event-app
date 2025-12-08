<?php
require "../src/config/env.php";
require "../src/config/Database.php";
require "../src/models/PendingUser.php";
require "../src/models/User.php";
require "../src/utils/Mailer.php";

$name = trim($_POST["name"]);
$email = trim($_POST["email"]);
$password = $_POST["password"];
$confirm = $_POST["password_confirm"];
$phone = trim($_POST["phone"]);

$db = (new Database())->connect();
$pending = new PendingUser($db);
$users = new User($db);
$mailer = new Mailer();

// 1. EMAIL SUDAH VERIFIED DI TABEL USERS?
if ($users->findByEmail($email)) {
    header("Location: register.php?error=email_used");
    exit;
}

// 2. PASSWORD TIDAK COCOK
if ($password !== $confirm) {
    header("Location: register.php?error=password_mismatch");
    exit;
}

$hashed = password_hash($password, PASSWORD_DEFAULT);

// 3. GENERATE OTP
$otp = rand(100000, 999999);

// 4. CEK EMAIL DI pending_users
$existingPending = $pending->findByEmail($email);

if ($existingPending) {

    // Limit resend maksimal 3
    if ($existingPending["resend_count"] >= 3) {
        header("Location: register.php?error=otp_limit");
        exit;
    }

    $pending->updateOtp($email, $otp);

} else {
    // INSERT BARU
    $pending->create($name, $email, $hashed, $phone, $otp);
}

// 5. KIRIM EMAIL OTP
$mailer->sendOtp($email, $otp);

// 6. LANJUT KE HALAMAN OTP
header("Location: verify-otp.php?email=".$email);
exit;
