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
    <title>PAMATA - Login</title>
    <link rel="stylesheet" href="./assets/output.css">
</head>

<body class="bg-[#F3F6FB] w-full h-screen flex justify-center items-center">

    <!-- CARD -->
    <div class="bg-white w-[380px] py-10 px-8 rounded-xl 
                shadow-[0_4px_12px_rgba(0,0,0,0.08)]
                border border-[#E2E8F0]">

        <!-- TITLE -->
        <h1 class="text-center text-xl font-semibold tracking-wide mb-8 text-[#1E293B]">
            Masuk Akun
        </h1>

        <!-- FORM -->
        <form action="login-process.php" method="POST" class="space-y-4">

            <!-- Email -->
            <div>
                <label class="text-sm font-medium text-[#64748B]">Email</label>
                <input 
                    placeholder="Email"
                    type="email"
                    name="email"
                    required
                    class="w-full mt-1 p-3 bg-white rounded-full border border-[#E2E8F0]
                           focus:ring-2 focus:ring-[#4C6EF5] outline-none text-sm text-[#1E293B]"
                >
            </div>

            <!-- Password -->
            <div>
                <label class="text-sm font-medium text-[#64748B]">Kata Sandi</label>
                <div class="relative">
                    <input 
                        placeholder="Kata Sandi"
                        type="password"
                        name="password"
                        required
                        class="w-full mt-1 p-3 bg-white rounded-full border border-[#E2E8F0]
                               focus:ring-2 focus:ring-[#4C6EF5] outline-none text-sm text-[#1E293B]"
                    >
                    <!-- Eye Icon (placeholder icon) -->
                    <span class="absolute right-4 top-4 text-[#94A3B8] cursor-pointer text-lg">👁️</span>
                </div>
            </div>

            <!-- Remember + Forgot -->
            <div class="flex items-center justify-between text-xs mt-1">
                <label class="flex items-center gap-2 text-[#1E293B]">
                    <input type="checkbox" class="w-4 h-4">
                    Ingat saya!
                </label>
                <a href="forgot-password.php" class="text-[#4C6EF5] hover:underline">Lupa kata sandi?</a>
            </div>

            <!-- Login Button -->
            <button class="
                w-full py-3 rounded-full font-semibold text-white text-sm
                bg-gradient-to-b from-[#4C6EF5] to-[#7BA5F7]
                shadow-[0_3px_6px_rgba(76,110,245,0.25)]
                hover:opacity-90 transition mt-2
            ">
                Masuk
            </button>
        </form>

        <!-- Divider OR -->
        <div class="flex items-center gap-4 my-6">
            <span class="h-px bg-[#E2E8F0] flex-1"></span>
            <span class="text-xs text-[#64748B]">Atau</span>
            <span class="h-px bg-[#E2E8F0] flex-1"></span>
        </div>

        <!-- Google Button -->
        <a href="<?= $google_url ?>"
           class="w-full py-3 rounded-full font-medium text-[#1E293B] text-sm
                  bg-white border border-[#E2E8F0] flex items-center justify-center gap-2
                  shadow-[0_3px_6px_rgba(0,0,0,0.08)]
                  hover:bg-[#F8FAFC] transition">

            <img src="https://www.svgrepo.com/show/475656/google-color.svg" class="w-5" alt="google">
            Masuk dengan Google
        </a>

        <!-- SIGNUP LINK -->
        <p class="text-center text-xs text-[#64748B] mt-4">
            Tidak memiliki akun? 
            <a href="register.php" class="text-[#4C6EF5] font-medium hover:underline">Buat akun</a>
        </p>

        <!-- ERROR MESSAGE SLOT (optional) -->
        <?php if(!empty($_GET['error'])): ?>
            <p class="text-center text-xs text-red-600 mt-2">
                <?= htmlspecialchars($_GET['error']) ?>
            </p>
        <?php endif; ?>

    </div>

</body>
</html>
