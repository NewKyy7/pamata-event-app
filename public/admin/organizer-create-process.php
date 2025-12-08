<?php
require "../../src/config/env.php";
require "../../src/config/Database.php";
require "../../src/models/User.php";
require "../../src/utils/Auth.php";

Auth::admin();

$name = $_POST["name"];
$email = $_POST["email"];
$password = password_hash($_POST["password"], PASSWORD_DEFAULT);

$db = (new Database())->connect();
$user = new User($db);

// CEK DUPLIKAT
if ($user->findByEmail($email)) {
    die("Email sudah digunakan");
}

// Insert role organizer
$stmt = $db->prepare(
    "INSERT INTO users(full_name,email,password,phone,is_verified,role)
     VALUES (?,?,?,?,1,'organizer')"
);
$stmt->execute([$name,$email,$password,"000"]);

header("Location: organizer-list.php");
exit;
