<?php
require "../src/config/env.php";
require "../src/config/Database.php";
require "../src/models/PendingUser.php";
require "../src/models/User.php";

$email = $_POST["email"];
$otp = implode("", $_POST["otp"]);

$db = (new Database())->connect();
$pending = new PendingUser($db);
$users = new User($db);

$record = $pending->verifyOtp($email, $otp);

if (!$record) {
    header("Location: verify-otp.php?email=$email&error=wrong_otp");
    exit;
}

// MASUKKAN KE TABEL USERS
$users->create(
    $record["full_name"],
    $record["email"],
    $record["password"],
    $record["phone"]
);

// HAPUS dari pending_users
$pending->delete($email);

header("Location: success.php");
exit;
