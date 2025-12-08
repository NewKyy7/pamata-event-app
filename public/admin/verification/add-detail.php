<?php
$title = "Detail Penghapusan Event";

require_once __DIR__ . "/../../../src/config/Database.php";
$db = new Database();
$pdo = $db->connect();

$id = $_GET['id'];

$stmt = $pdo->prepare("
    SELECT r.*, e.title AS event_name, o.name AS organizer_name
    FROM event_deletion_requests r
    JOIN events e ON r.event_id = e.id
    JOIN organizers o ON r.organizer_id = o.id
    WHERE r.id = ?
");
$stmt->execute([$id]);

$data = $stmt->fetch(PDO::FETCH_ASSOC);

ob_start();
?>

<h1 class="text-2xl font-bold mb-6">Penghapusan Event</h1>

<div class="bg-white p-6 rounded-xl shadow border w-1/2">

    <h2 class="font-semibold text-xl mb-4">Detail Pengajuan</h2>

    <p><b>Event:</b> <?= $data['event_name'] ?></p>
    <p><b>Penyelenggara:</b> <?= $data['organizer_name'] ?></p>
    <p class="mt-2"><b>Alasan:</b><br><?= nl2br($data['reason']) ?></p>

    <form method="POST" action="delete-process.php" class="mt-6">
        <input type="hidden" name="id" value="<?= $data['id'] ?>">
        <input type="hidden" name="event_id" value="<?= $data['event_id'] ?>">

        <div class="flex gap-4">
            <button name="action" value="approve" class="bg-red-600 text-white px-4 py-2 rounded">Hapus Event</button>
            <button name="action" value="reject" class="bg-gray-400 text-white px-4 py-2 rounded">Tolak</button>
        </div>
    </form>

</div>

<?php
$content = ob_get_clean();
include __DIR__ . "/../layout.php";
?>
