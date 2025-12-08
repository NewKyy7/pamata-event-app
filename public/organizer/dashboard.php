<?php 
require "../../src/utils/Auth.php";

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

Auth::organizer();

$name = $_SESSION["user_name"];
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Organizer Dashboard - PAMATA</title>
    <link rel="stylesheet" href="../assets/output.css">
</head>

<body class="bg-[#F3F6FB] h-screen flex justify-center items-center">

    <div class="bg-white w-[450px] p-8 rounded-xl shadow-lg border border-[#E2E8F0]">
        <h1 class="text-xl font-semibold text-[#1E293B] mb-3">
            Selamat datang, <?= $name ?>
        </h1>

        <p class="text-[#64748B] text-sm mb-6">
            Anda login sebagai <b>Penyelenggara Event</b>.
        </p>

        <div class="space-y-3">

            <a href="event-create.php"
               class="block bg-[#4C6EF5] text-white text-center py-3 rounded-full shadow hover:opacity-90">
               Buat Event Baru
            </a>

            <a href="event-list.php"
               class="block bg-[#E2E8F0] text-[#1E293B] text-center py-3 rounded-full hover:bg-[#CBD5E1]">
               Lihat Semua Event Saya
            </a>

            <a href="../logout.php"
               class="block text-center text-red-500 mt-2 hover:underline">
               Logout
            </a>
        </div>
    </div>

</body>
</html>
