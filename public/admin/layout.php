<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title><?= $title ?? "Dashboard Admin" ?></title>

    <!-- Tailwind Output -->
    <link rel="stylesheet" href="../assets/output.css">

</head>
<body class="flex bg-gray-100">

    <!-- SIDEBAR -->
    <?php include __DIR__ . '/sidebar.php'; ?>

    <!-- MAIN CONTENT -->
    <main class="flex-1 p-10">
        <?= $content ?>
    </main>

</body>
</html>
