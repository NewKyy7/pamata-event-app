<div class="w-64 bg-gray-200 min-h-screen p-6">

    <div class="flex items-center mb-10">
        <div class="bg-blue-500 w-10 h-10 rounded-lg flex items-center justify-center text-white text-xl font-bold">💎</div>
        <h1 class="text-xl font-bold ml-3">PAMATA</h1>
    </div>

    <ul class="space-y-3 text-gray-700">

        <li><a href="/event-app/public/admin/dashboard.php" class="block p-2 rounded hover:bg-gray-300">Dashboard</a></li>

        <li><a href="/event-app/public/admin/organizers/index.php" class="block p-2 rounded hover:bg-gray-300">Akun Penyelenggara</a></li>

        <li><a href="/event-app/public/admin/events/index.php" class="block p-2 rounded hover:bg-gray-300">Events</a></li>

        <li>
            <details class="group">
                <summary class="p-2 rounded hover:bg-gray-300 cursor-pointer">
                    Verifikasi Event
                </summary>

                <ul class="ml-4 mt-2 space-y-2">
                    <li><a href="/event-app/public/admin/verification/add.php" class="block p-2 rounded hover:bg-gray-300">Penambahan Event</a></li>
                    <li><a href="/event-app/public/admin/verification/delete.php" class="block p-2 rounded hover:bg-gray-300">Penghapusan Event</a></li>
                </ul>
            </details>
        </li>

        <li>
            <details>
                <summary class="p-2 rounded hover:bg-gray-300 cursor-pointer">Users</summary>

                <ul class="ml-4 mt-2 space-y-2">
                    <li><a href="/event-app/public/admin/users/index.php" class="block p-2 rounded hover:bg-gray-300">Daftar Peserta</a></li>
                    <li><a href="/event-app/public/admin/users/chart.php" class="block p-2 rounded hover:bg-gray-300">Grafik Peserta</a></li>
                </ul>
            </details>
        </li>

        <li><a href="/event-app/public/admin/analytics/index.php" class="block p-2 rounded hover:bg-gray-300">Analitik</a></li>

        <li><a href="/event-app/public/admin/notifications/index.php" class="block p-2 rounded hover:bg-gray-300">Notifikasi</a></li>

        <li class="pt-10">
            <a href="/event-app/public/logout.php" class="block p-2 text-red-600 font-bold rounded hover:bg-gray-300">Log Out</a>
        </li>

    </ul>

</div>
