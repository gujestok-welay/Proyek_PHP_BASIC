<?php
require 'functions.php';
$mahasiswa = query("SELECT * FROM mahasiswa_ukim");

if (isset($_POST["cari"])) {
    $mahasiswa = cari($_POST["keyword"]);
}

?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Mahasiswa</title>
</head>

<body>
    <h1>Daftar Mahasiswa</h1>
    <hr>
    <form action="index.php" method="post">
        <input type="text" name="keyword" size="40" autofocus placeholder="🔎 Masukkan keyword pencarian...">
        <button type="submit" name="cari">Cari!</button>
    </form>
    <a href="insert.php">Tambah Data</a>
    <table border="1" cellpadding="10" cellspacing="0">
        <tr>
            <th>No.</th>
            <th>Nama</th>
            <th>NIRM</th>
            <th>Jurusan</th>
            <th>Gambar</th>
            <th>Action</th>
        </tr>
        <?php $i = 1; ?>
        <?php foreach ($mahasiswa as $mhs): ?>
            <tr>
                <td><?= $i; ?></td>
                <td><?= $mhs["nama"]; ?></td>
                <td><?= $mhs["NPM"]; ?></td>
                <td><?= $mhs["Prodi"]; ?></td>
                <td>
                    <img src="gambar/<?= $mhs["Gambar"]; ?>" alt="" max-width="100px" height="100px">
                </td>
                <td>
                    <a href="update.php?id=<?= $mhs["id"]; ?>">Edit</a> |
                    <a href="delete.php?id=<?= $mhs["id"]; ?>" onclick="return confirm('Apakah anda yakin?');">Hapus</a>
                </td>
            </tr>
            <?php $i++; ?>
        <?php endforeach; ?>
    </table>
</body>

</html>