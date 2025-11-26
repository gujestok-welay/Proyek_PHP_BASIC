<?php

// cek koneksi
require 'functions.php';
// cek tombol submit
if (isset($_POST["submit"])) {
    // cek data berhasil ditambahkan atau tidak
    if (tambah($_POST) > 0) {
        echo "<script>alert('Data ditambahkan!' );document.location.href = 'index.php';</script>";
    } else {
        echo "<script> alert('Data gagal ditambahkan!' ); document.location.href = 'index.php'; </script>";
    }
}
?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Data</title>
</head>

<body>
    <h1>Tambah Data</h1>
    <hr>
    <form action="" method="post">
        <pre>
            <label for="nama">Masukan Nama: </label>
            <input type="text" name="nama" id="nama" required>
            <label for="nim">NIM: </label>
            <input type="text" name="nim" id="nim" required>
            <label for="jurusan">Jurusan</label>
            <input type="text" name="jurusan" id="jurusan" required>
            <label for="gambar">Gambar</label>
            <input type="text" name="gambar" id="gambar" required><br>
            <button type="submit" name="submit">Tambah</button>
        </pre>
    </form>
</body>

</html>