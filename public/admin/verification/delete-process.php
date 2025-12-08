<?php
require_once __DIR__ . "/../../../src/config/Database.php";
$db = new Database();
$pdo = $db->connect();

$id       = $_POST['id'];
$event_id = $_POST['event_id'];
$action   = $_POST['action'];

if ($action === "approve") {
    
    // hapus event
    $stmt = $pdo->prepare("DELETE FROM events WHERE id=?");
    $stmt->execute([$event_id]);

    // update request
    $stmt = $pdo->prepare("UPDATE event_deletion_requests SET status='approved' WHERE id=?");
    $stmt->execute([$id]);

} else {

    $stmt = $pdo->prepare("UPDATE event_deletion_requests SET status='rejected' WHERE id=?");
    $stmt->execute([$id]);

}

header("Location: delete.php");
exit;
?>
