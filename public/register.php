<?php 
require "../src/config/env.php";
require "../src/auth/GoogleAuth.php";

$client = GoogleAuth::getClient();
$google_url = $client->createAuthUrl();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>PAMATA - Register</title>
    <link rel="stylesheet" href="./assets/output.css">
</head>

<body class="bg-[#F3F6FB] w-full h-screen flex justify-center items-center">

    <!-- CARD -->
    <div class="bg-white w-[380px] py-10 px-8 rounded-xl shadow-[0_4px_12px_rgba(0,0,0,0.08)] border border-[#E2E8F0]">

        <!-- TITLE -->
        <h1 class="text-center text-xl font-semibold tracking-wide mb-8 text-[#1E293B]">
            Buat Akun
        </h1>

        <!-- FORM -->
        <form action="register-process.php" method="POST" class="space-y-4">

            <!-- NAMA -->
            <div>
                <label class="text-sm font-medium text-[#64748B]">Nama Lengkap</label>
                <input 
                    placeholder="Nama Lengkap"
                    type="text"
                    name="name"
                    required
                    class="w-full mt-1 p-3 bg-white rounded-full border border-[#E2E8F0]
                           focus:ring-2 focus:ring-[#4C6EF5] outline-none text-sm text-[#1E293B]"
                >
            </div>

            <!-- EMAIL -->
            <div>
                <label class="text-sm font-medium text-[#64748B]">Email</label>

                <!-- ERROR EMAIL SUDAH TERDAFTAR -->
                <?php if (isset($_GET["error"]) && $_GET["error"] === "email_used"): ?>
                    <p class="text-red-500 text-sm font-medium mb-1">
                        Email ini sudah terdaftar.
                    </p>
                <?php endif; ?>

                <input 
                    placeholder="Email"
                    type="email"
                    name="email"
                    required
                    class="w-full mt-1 p-3 bg-white rounded-full border border-[#E2E8F0]
                           focus:ring-2 focus:ring-[#4C6EF5] outline-none text-sm text-[#1E293B]"
                >
            </div>

            <!-- KATA SANDI -->
            <div>
                <label class="text-sm font-medium text-[#64748B]">Kata Sandi</label>
                <input 
                    placeholder="Kata Sandi"
                    type="password"
                    name="password"
                    required
                    class="w-full mt-1 p-3 bg-white rounded-full border border-[#E2E8F0]
                           focus:ring-2 focus:ring-[#4C6EF5] outline-none text-sm text-[#1E293B]"
                >
            </div>

            <!-- KONFIRMASI PASSWORD -->
            <div>
                <label class="text-sm font-medium text-[#64748B]">Konfirmasi Kata Sandi</label>
                <input 
                    placeholder="Konfirmasi Kata Sandi"
                    type="password"
                    name="password_confirm"
                    required
                    class="w-full mt-1 p-3 bg-white rounded-full border border-[#E2E8F0]
                           focus:ring-2 focus:ring-[#4C6EF5] outline-none text-sm text-[#1E293B]"
                >
            </div>

            <!-- NOMOR HP -->
            <div>
                <label class="text-sm font-medium text-[#64748B]">Nomor Handphone</label>
                <input 
                    placeholder="Nomor Handphone"
                    type="text"
                    name="phone"
                    required
                    class="w-full mt-1 p-3 bg-white rounded-full border border-[#E2E8F0]
                           focus:ring-2 focus:ring-[#4C6EF5] outline-none text-sm text-[#1E293B]"
                >
            </div>

            <!-- BUTTON -->
            <button class="
                w-full py-3 rounded-full font-semibold text-white text-sm 
                bg-gradient-to-b from-[#4C6EF5] to-[#7BA5F7]
                shadow-[0_3px_6px_rgba(76,110,245,0.25)]
                hover:opacity-90 transition mt-4
            ">
                Buat Akun
            </button>

        </form>

        <!-- LINK SUDAH PUNYA AKUN -->
        <p class="text-center text-sm mt-4 text-[#64748B]">
            Sudah punya akun?
            <a href="login.php" class="text-[#4C6EF5] font-medium">Masuk disini</a>
        </p>

        <!-- Divider -->
        <div class="flex items-center gap-4 my-6">
            <span class="h-px bg-[#E2E8F0] flex-1"></span>
            <span class="text-xs text-[#64748B]">Atau</span>
            <span class="h-px bg-[#E2E8F0] flex-1"></span>
        </div>

        <!-- GOOGLE BUTTON -->
        <a href="<?= $google_url ?>"
           class="w-full py-3 rounded-full font-medium text-[#1E293B] text-sm 
                  bg-white border border-[#E2E8F0] flex items-center justify-center gap-2
                  shadow-[0_3px_6px_rgba(0,0,0,0.08)]
                  hover:bg-[#F8FAFC] transition">

            <img src="https://www.svgrepo.com/show/475656/google-color.svg" class="w-5" alt="google">
            Daftar dengan Google
        </a>

    </div>

</body>
</html>
