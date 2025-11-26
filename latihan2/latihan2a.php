<?php
$mahasiswa = [
    [
        "nama" => "Ongen",
        "gambar" => "ongen.png",
        "npm" => "123456789",
        "tpt_lahir" => "Ambon",
        "tgl_lahir" => "10-10-2003",
        "angkatan" => 2023,
        "prodi" => "Informatika"
    ],
    [
        "nama" => "Rudy",
        "npm" => "123456790",
        "tpt_lahir" => "Ambon",
        "tgl_lahir" => "11-11-2003",
        "angkatan" => 2023,
        "prodi" => "Informatika"
    ],
    [
        "nama" => "Piter",
        "npm" => "123456791",
        "tpt_lahir" => "Ambon",
        "tgl_lahir" => "12-12-2003",
        "angkatan" => 2023,
        "prodi" => "Informatika"
    ]
];


?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>latihan1c</title>
</head>

<body>
    <h1>Data Mahasiswa</h1>
    <hr>
    <ul>
        <?php foreach ($mahasiswa as $mhs) : ?>
            <li><a href="detail.php?nama=<?= $mhs["nama"]; ?> &nirm=<?= $mhs["nirm"]; ?>&tpt_lahir=<?= $mhs["tpt_lahir"]; ?>&tgl_lahir=<?= $mhs["tgl_lahir"]; ?>&angkatan=<?= $mhs["angkatan"]; ?>&jurusan=<?= $mhs["jurusan"]; ?>&gambar=<?= $mhs["gambar"]; ?>"><?= $mhs['nama'] ?></a></li>
        <?php endforeach ?>
    </ul>
</body>

</html>