<?php
require "../src/config/env.php";
require "../src/config/Database.php";
require "../src/models/User.php";

session_start();

$email = trim($_POST["email"]);
$password = $_POST["password"];

$db = (new Database())->connect();
$user = new User($db);

$data = $user->findByEmail($email);

if (!$data) {
    header("Location: login.php?error=Email tidak ditemukan");
    exit;
}

if (!password_verify($password, $data["password"])) {
    header("Location: login.php?error=Kata sandi salah");
    exit;
}

// SET SESSION
$_SESSION["user_id"] = $data["id"];
$_SESSION["user_name"] = $data["full_name"];
$_SESSION["user_role"] = $data["role"];

// CEK ROLE
if ($data["role"] === "admin") {
    header("Location: admin/dashboard.php");
    exit;
}

if ($data["role"] === "organizer") {
    header("Location: organizer/dashboard.php");
    exit;
}

// DEFAULT USER
header("Location: user/dashboard.php");
exit;
