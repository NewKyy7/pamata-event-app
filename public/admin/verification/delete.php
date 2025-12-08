<?php
$title = "Penghapusan Event";

require_once __DIR__ . "/../../../src/config/Database.php";
$db = new Database();
$pdo = $db->connect();

$stmt = $pdo->prepare("
    SELECT r.*, e.title AS event_name, o.name AS organizer_name
    FROM event_deletion_requests r
    JOIN events e ON r.event_id = e.id
    JOIN organizers o ON r.organizer_id = o.id
    WHERE r.status='pending'
");
$stmt->execute();

$requests = $stmt->fetchAll(PDO::FETCH_ASSOC);

ob_start();
?>

<h1 class="text-2xl font-bold mb-6">Penghapusan Event</h1>

<table class="w-full border-collapse">
<thead>
<tr class="bg-gray-200">
    <th class="p-3">Nama Event</th>
    <th class="p-3">Penyelenggara</th>
    <th class="p-3">Alasan</th>
    <th class="p-3">Aksi</th>
</tr>
</thead>

<tbody>
<?php foreach ($requests as $r): ?>
<tr class="border-b">
    <td class="p-3"><?= $r['event_name'] ?></td>
    <td class="p-3"><?= $r['organizer_name'] ?></td>
    <td class="p-3"><?= $r['reason'] ?></td>
    <td class="p-3">
        <a href="delete-detail.php?id=<?= $r['id'] ?>" class="px-3 py-1 bg-gray-300 rounded">View Detail</a>
    </td>
</tr>
<?php endforeach; ?>
</tbody>
</table>

<?php
$content = ob_get_clean();
include __DIR__ . "/../layout.php";
?>
