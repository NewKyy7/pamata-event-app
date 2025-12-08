<?php
require "../src/config/env.php";
require "../src/config/Database.php";

$token = urldecode($_GET["token"]);

if (!$token) die("Invalid access");

$db = (new Database())->connect();

// CEK TOKEN VALID
$stmt = $db->prepare("SELECT * FROM password_resets WHERE token=? AND expires_at > NOW()");
$stmt->execute([$token]);
$data = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$data) {
    die("Token tidak valid atau sudah kadaluarsa.");
}

$email = $data["email"];
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>PAMATA - Reset Password</title>
    <link rel="stylesheet" href="./assets/output.css">
</head>

<body class="bg-[#F3F6FB] h-screen flex justify-center items-center">

    <div class="bg-white w-[380px] px-8 py-10 rounded-xl border border-[#E2E8F0]
                shadow-[0_4px_12px_rgba(0,0,0,0.08)]">

        <h1 class="text-xl font-semibold text-center text-[#1E293B] mb-4">Reset Password</h1>

        <form action="reset-password-process.php" method="POST" class="space-y-4">

            <input type="hidden" name="token" value="<?= $token ?>">

            <div>
                <label class="text-sm">Password Baru</label>
                <input type="password" name="password" required
                       class="w-full mt-1 p-3 rounded-full border border-[#E2E8F0]
                       focus:ring-2 focus:ring-[#4C6EF5] text-sm outline-none">
            </div>

            <div>
                <label class="text-sm">Konfirmasi Password</label>
                <input type="password" name="password_confirm" required
                       class="w-full mt-1 p-3 rounded-full border border-[#E2E8F0]
                       focus:ring-2 focus:ring-[#4C6EF5] text-sm outline-none">
            </div>

            <button
                class="w-full py-3 rounded-full text-white font-semibold text-sm
                       bg-gradient-to-b from-[#4C6EF5] to-[#7BA5F7] shadow-md
                       hover:opacity-90 transition">
                Simpan Password Baru
            </button>

        </form>
    </div>

</body>
</html>
