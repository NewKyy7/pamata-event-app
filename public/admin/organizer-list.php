<?php
require "../../src/utils/Auth.php";
require "../../src/config/Database.php";

Auth::admin();

$db = (new Database())->connect();
$stmt = $db->query("SELECT * FROM users WHERE role='organizer'");
$data = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<h2>Daftar Penyelenggara</h2>

<table border="1">
<tr>
    <th>Nama</th>
    <th>Email</th>
    <th>Aksi</th>
</tr>

<?php foreach ($data as $row): ?>
<tr>
    <td><?= $row["full_name"] ?></td>
    <td><?= $row["email"] ?></td>
    <td>
        <a href="organizer-delete.php?id=<?= $row['id'] ?>">Hapus</a>
    </td>
</tr>
<?php endforeach; ?>
</table>
