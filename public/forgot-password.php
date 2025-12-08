<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>PAMATA - Lupa Password</title>
    <link rel="stylesheet" href="./assets/output.css">
</head>

<body class="bg-[#F3F6FB] h-screen flex justify-center items-center">

    <div class="bg-white w-[380px] px-8 py-10 rounded-xl border border-[#E2E8F0]
                shadow-[0_4px_12px_rgba(0,0,0,0.08)]">

        <h1 class="text-xl font-semibold text-center text-[#1E293B] mb-2">Lupa Password</h1>
        <p class="text-sm text-[#64748B] text-center mb-6">
            Masukkan email yang terdaftar untuk mengatur ulang password.
        </p>

        <?php if (isset($_GET["error"]) && $_GET["error"] === "not_found"): ?>
            <p class="text-red-500 text-sm mb-3">Email tidak terdaftar.</p>
        <?php endif; ?>

        <?php if (isset($_GET["success"]) && $_GET["success"] === "sent"): ?>
            <p class="text-green-600 text-sm mb-3">
                Link reset password telah dikirim ke email Anda.
            </p>
        <?php endif; ?>

        <form action="forgot-password-process.php" method="POST" class="space-y-4">

            <div>
                <label class="text-sm font-medium text-[#64748B]">Email</label>
                <input 
                    type="email" 
                    name="email" 
                    placeholder="Masukkan email"
                    required
                    class="w-full mt-1 p-3 rounded-full border border-[#E2E8F0]
                           focus:ring-2 focus:ring-[#4C6EF5] text-sm text-[#1E293B] outline-none">
            </div>

            <button 
                class="w-full py-3 rounded-full text-white font-semibold text-sm
                       bg-gradient-to-b from-[#4C6EF5] to-[#7BA5F7]
                       shadow-[0_3px_6px_rgba(76,110,245,0.25)]
                       hover:opacity-90 transition">
                Kirim Link Reset
            </button>

        </form>

        <p class="text-center text-sm mt-4">
            <a href="login.php" class="text-[#4C6EF5]">Kembali ke login</a>
        </p>

    </div>

</body>
</html>
