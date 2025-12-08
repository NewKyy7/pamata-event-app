<?php 
$email = $_GET["email"] ?? null;
$error = $_GET["error"] ?? null;
$success = $_GET["success"] ?? null;
$wait = $_GET["wait"] ?? null;

if (!$email) die("Invalid access");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>PAMATA - Verifikasi OTP</title>
    <link rel="stylesheet" href="./assets/output.css">
</head>

<body class="bg-[#5A7DBE] w-full h-screen flex justify-center items-center">

    <div class="bg-[#F8F5EF] w-[440px] py-10 px-10 rounded-lg shadow-lg border border-[#E2E2E2]">

        <!-- TITLE -->
        <h1 class="text-lg font-semibold text-[#1E293B] mb-1">Verisikasi code</h1>

        <!-- SUBTEXT -->
        <p class="text-sm text-[#64748B] mb-6 leading-tight">
            Kami telah mengirimkan kode verifikasi <br>
            ke alamat email Anda.
        </p>

        <!-- ERROR & SUCCESS -->
        <?php if ($error === "wrong_otp"): ?>
            <p class="text-red-500 text-sm mb-3">Kode OTP salah / kadaluarsa.</p>
        <?php endif; ?>

        <?php if ($success === "resend_sent"): ?>
            <p class="text-green-600 text-sm mb-3">Kode baru telah dikirim ke email Anda.</p>
        <?php endif; ?>

        <?php if ($error === "cooldown"): ?>
            <p class="text-red-500 text-sm mb-3">Tunggu <?= $wait ?> detik untuk mengirim ulang OTP.</p>
        <?php endif; ?>

        <?php if ($error === "limit_reached"): ?>
            <p class="text-red-500 text-sm mb-3">Batas pengiriman ulang OTP tercapai.</p>
        <?php endif; ?>

        <!-- FORM -->
        <form action="verify-otp-process.php" method="POST" class="flex flex-col items-center">
            <input type="hidden" name="email" value="<?= $email ?>">

            <!-- OTP INPUTS -->
            <div class="flex gap-3 mb-8">
                <?php for ($i = 0; $i < 6; $i++): ?>
                    <input maxlength="1" name="otp[]" 
                        class="otp-input w-[42px] h-[50px] rounded-md border border-[#2E2E2E] 
                               text-center text-lg font-medium text-[#1E293B]
                               focus:outline-none focus:ring-2 focus:ring-orange-300 focus:border-orange-400"
                        required>
                <?php endfor; ?>
            </div>

            <!-- BUTTON -->
            <button class="
                w-full py-3 rounded-full font-semibold text-[#1E293B] text-sm
                bg-[#7B9FD3]
                shadow-[0_4px_10px_rgba(0,0,0,0.1)]
                hover:opacity-90 transition
            ">
                Kirim
            </button>
        </form>

    </div>

<script>
const inputs = document.querySelectorAll(".otp-input");

inputs.forEach((input, index) => {
    input.addEventListener("input", () => {
        input.value = input.value.replace(/[^0-9]/g, "");
        if (input.value && index < inputs.length - 1) inputs[index + 1].focus();
    });

    input.addEventListener("keydown", (e) => {
        if (e.key === "Backspace" && !input.value && index > 0) {
            inputs[index - 1].focus();
            inputs[index - 1].value = "";
        }
    });
});
</script>

</body>
</html>
