<?php
$title = "Detail Pengajuan Event";

require_once __DIR__ . "/../../../src/services/VerificationService.php";
$event = VerificationService::getEventDetail($_GET["id"]);

ob_start();
?>

<h1 class="text-2xl font-bold text-[#1E293B] mb-8">Penambahan Event</h1>

<div class="bg-[#D9D9D9] w-[450px] p-8 rounded-2xl shadow border border-[#C4C4C4]">
    <h2 class="text-xl font-semibold text-[#1E293B] mb-4">Form Pengajuan Event</h2>

    <p class="font-semibold text-[#1E293B]">Nama event</p>
    <p class="mb-4"><?= htmlspecialchars($event["title"]) ?></p>

    <p class="font-semibold text-[#1E293B]">Deskripsi</p>
    <p class="mb-4"><?= nl2br(htmlspecialchars($event["description"])) ?></p>

    <p class="font-semibold text-[#1E293B]">Alasan penolakan</p>

    <form action="add-process.php" method="POST">
        <textarea name="reason"
            class="w-full h-32 bg-[#F9F6EB] border border-[#E0DCC7] rounded-xl p-3 mt-2"
            placeholder="Tuliskan alasan jika menolak event..."></textarea>

        <input type="hidden" name="id" value="<?= $event['id'] ?>">

        <div class="flex justify-center gap-6 mt-6">
            <button name="action" value="approve"
                class="bg-green-500 text-white px-8 py-2 rounded-full font-semibold hover:bg-green-600 transition">
                Terima
            </button>

            <button name="action" value="reject"
                class="bg-red-600 text-white px-8 py-2 rounded-full font-semibold hover:bg-red-700 transition">
                Tolak
            </button>
        </div>
    </form>
</div>

<?php
$content = ob_get_clean();
include __DIR__ . "/../layout.php";
?>
