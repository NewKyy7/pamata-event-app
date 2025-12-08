<?php
require "../src/config/env.php";
require "../src/config/Database.php";
require "../src/models/User.php";
require "../src/auth/GoogleAuth.php";
require "../src/services/Session.php";

$db = (new Database())->connect();
$userModel = new User($db);
$client = GoogleAuth::getClient();

if (!isset($_GET['code'])) {
    header("Location: login.php");
    exit;
}

$token = $client->fetchAccessTokenWithAuthCode($_GET['code']);
if(isset($token['error'])) {
    die("Google OAuth error: " . htmlspecialchars($token['error']));
}
$client->setAccessToken($token);
$payload = $client->verifyIdToken();

if (!$payload) die("Cannot get Google user info.");

$email = $payload['email'];
$name  = $payload['name'] ?? $payload['email'];
$sub   = $payload['sub'] ?? null;

// check existing
$user = $userModel->findByEmail($email);
if(!$user){
    // create account with random password and mark verified
    $userModel->create($name, $email, bin2hex(random_bytes(8)), '-');
    $user_id = $db->lastInsertId();
    $userModel->markVerified($user_id);
    $user = $userModel->findByEmail($email);
}

// login (session)
SessionService::login($user);
header("Location: dashboard.php");
exit;
