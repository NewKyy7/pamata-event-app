<?php
$title = "Penambahan Event";

require_once __DIR__ . "/../../../src/services/VerificationService.php";
$events = VerificationService::getAllEventsForAdmin(); // sesuaikan dengan servicemu

ob_start();
?>

<h1 class="text-2xl font-bold mb-8 text-[#1E293B]">Penambahan Event</h1>

<div class="w-full bg-white rounded-xl overflow-hidden shadow border border-[#E2E8F0]">
    <table class="w-full text-left">
        <thead class="bg-[#EAE0C8]">
            <tr class="text-[#1E293B]">
                <th class="px-6 py-4 font-semibold">Nama Event</th>
                <th class="px-6 py-4 font-semibold">Penyelenggara</th>
                <th class="px-6 py-4 font-semibold">Status</th>
                <th class="px-6 py-4 font-semibold">Aksi</th>
            </tr>
        </thead>

        <tbody>
            <?php foreach($events as $e): ?>
            <tr class="odd:bg-[#FAF5E6] even:bg-[#F2E7CD]">
                <td class="px-6 py-4"><?= htmlspecialchars($e["title"]) ?></td>
                <td class="px-6 py-4"><?= htmlspecialchars($e["organizer_name"]) ?></td>
                <td class="px-6 py-4">
                    <?php if ($e["status"] === "approved"): ?>
                        <span class="bg-green-600 text-white px-4 py-1 rounded-xl text-sm">Diterima</span>
                    <?php elseif ($e["status"] === "rejected"): ?>
                        <span class="bg-red-600 text-white px-4 py-1 rounded-xl text-sm">Ditolak</span>
                    <?php else: ?>
                        <span class="bg-yellow-400 text-[#1E293B] px-4 py-1 rounded-xl text-sm">Menunggu</span>
                    <?php endif; ?>
                </td>
                <td class="px-6 py-4">
                    <a href="add-detail.php?id=<?= $e['id'] ?>" 
                        class="px-4 py-1 bg-gray-300 rounded-lg hover:bg-gray-400">
                        View Detail
                    </a>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php
$content = ob_get_clean();
include __DIR__ . "/../layout.php";
?>
