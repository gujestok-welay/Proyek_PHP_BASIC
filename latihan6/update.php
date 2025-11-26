<?php
// cek koneksi
require 'functions.php';

// ambil data dari URL dan validasi
$id = isset($_GET["id"]) ? intval($_GET["id"]) : 0;

// Cek apakah ID valid
if ($id <= 0) {
    die("ID tidak valid!");
}

// query data mhs based on id
$mhs = getById("$id");



// Cek tombol submit
if (isset($_POST["submit"])) {
    if (update($_POST) > 0) {
        echo "<script> alert('Data diubah!'); document.location.href = 'index.php'; </script>";
    } else {
        echo "<script> alert('Data gagal diubah!'); document.location.href = 'index.php'; </script>";
    }
}
?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update Data</title>
</head>

<body>
    <h1>Update Data</h1>
    <hr>
    <form action="" method="POST">
        <pre>
            <input type="hidden" name="id" value="<?= $mhs["id"]; ?>">
            <label for="nama">Masukan Nama: </label>
            <input type="text" name="nama" id="nama" value="<?= $mhs["nama"]; ?>" required>
            <label for="nim">NIM: </label>
            <input type="text" name="NPM" id="NPM" value="<?= $mhs["NPM"]; ?>" required>
            <label for="jurusan">Jurusan</label>
            <input type="text" name="Prodi" id="Prodi" value="<?= $mhs["Prodi"]; ?>" required>
            <label for="gambar">Gambar</label>
            <input type="text" name="Gambar" id="Gambar" value="<?= $mhs["Gambar"]; ?>" required><br>
            <button type="submit" name="submit">Update</button>
        </pre>
    </form>
</body>

</html>