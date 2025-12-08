<?php
$title = "Dashboard Admin";

require_once __DIR__ . "/../../src/services/AdminService.php";

$admin = new AdminService();

$totalEvents     = $admin->getTotalEvents();
$pendingEvents   = $admin->getTotalPendingEvents();
$approvedEvents  = $admin->getTotalApprovedEvents();

ob_start();
?>

<h1 class="text-3xl font-bold mb-6 text-[#1E293B]">Dashboard</h1>

<!-- STAT CARDS -->
<div class="grid grid-cols-3 gap-6">

    <div class="bg-white p-6 rounded-xl shadow border border-[#E2E8F0]">
        <p class="text-[#64748B]">Total Event</p>
        <p class="text-3xl font-bold text-[#1E293B] mt-2"><?= $totalEvents ?></p>
    </div>

    <div class="bg-white p-6 rounded-xl shadow border border-[#E2E8F0]">
        <p class="text-[#64748B]">Event Pending</p>
        <p class="text-3xl font-bold text-yellow-600 mt-2"><?= $pendingEvents ?></p>
    </div>

    <div class="bg-white p-6 rounded-xl shadow border border-[#E2E8F0]">
        <p class="text-[#64748B]">Event Approved</p>
        <p class="text-3xl font-bold text-green-600 mt-2"><?= $approvedEvents ?></p>
    </div>

</div>

<!-- CHART CARD -->
<div class="bg-white rounded-xl shadow p-6 mt-10 border border-[#E2E8F0]">
    <h2 class="text-xl font-semibold text-[#1E293B] mb-4">Grafik Statistik Event</h2>
    <canvas id="eventChart" class="w-full"></canvas>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
new Chart(document.getElementById("eventChart"), {
    type: "line",
    data: {
        labels: ["Jan","Feb","Mar","Apr","May","Jun"],
        datasets: [{
            label: "Event dibuat",
            data: [5, 10, 7, 14, 9, 16],
            borderColor: "#1E3A8A",
            backgroundColor: "rgba(30, 58, 138, 0.2)",
            borderWidth: 2
        }]
    },
    options: {
        scales: {
            y: { ticks: { color: "#64748B" } },
            x: { ticks: { color: "#64748B" } }
        },
        plugins: {
            legend: { labels: { color: "#1E293B" } }
        }
    }
});
</script>

<?php
$content = ob_get_clean();
include __DIR__ . "/layout.php";
?>
