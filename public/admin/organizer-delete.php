<?php
require "../../src/utils/Auth.php";
require "../../src/config/Database.php";

Auth::admin();

$id = $_GET["id"];

$db = (new Database())->connect();
$stmt = $db->prepare("DELETE FROM users WHERE id=? AND role='organizer'");
$stmt->execute([$id]);

header("Location: organizer-list.php");
