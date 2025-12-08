<?php 
require "../../src/utils/Auth.php";
Auth::admin();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Buat Penyelenggara</title>
</head>
<body>
    <h2>Buat akun penyelenggara</h2>

    <form action="organizer-create-process.php" method="POST">
        <label>Nama</label><br>
        <input type="text" name="name" required><br><br>

        <label>Email</label><br>
        <input type="email" name="email" required><br><br>

        <label>Password</label><br>
        <input type="password" name="password" required><br><br>

        <button>Buat</button>
    </form>
</body>
</html>
