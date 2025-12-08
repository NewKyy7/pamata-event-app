<?php
require_once __DIR__ . "/../../../src/config/Database.php";
$db = new Database();
$pdo = $db->connect();

$id = $_POST['id'];
$action = $_POST['action'];
$reason = $_POST['reason'] ?? null;

if ($action === "approve") {

    $stmt = $pdo->prepare("UPDATE events SET status='approved', rejection_reason=NULL WHERE id=?");
    $stmt->execute([$id]);

} else {

    $stmt = $pdo->prepare("UPDATE events SET status='rejected', rejection_reason=? WHERE id=?");
    $stmt->execute([$reason, $id]);
}

header("Location: add.php");
exit;
?>
