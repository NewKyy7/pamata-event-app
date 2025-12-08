<?php
require "../src/config/env.php";
require "../src/services/Session.php";
SessionService::start();
if(!SessionService::check()){
    header("Location: login.php");
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
    <link rel="stylesheet" href="./assets/output.css">
</head>
<body class="bg-gray-50 min-h-screen p-8">
  <div class="max-w-3xl mx-auto">
    <div class="flex justify-between items-center mb-6">
      <h1 class="text-2xl font-bold">Dashboard</h1>
      <a href="logout.php" class="text-sm text-red-600">Logout</a>
    </div>

    <div class="bg-white p-6 rounded shadow">
      <p>Welcome, <strong><?= htmlspecialchars($_SESSION['user_name'] ?? $_SESSION['user_email']) ?></strong></p>
      <p class="mt-4 text-sm text-gray-600">Di sini nanti akan muncul ringkasan event, grafik, dan analitik.</p>
    </div>
  </div>
</body>
</html>
