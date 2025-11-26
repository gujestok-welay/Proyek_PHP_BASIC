<?php
$mahasiswa = [
    [
        "nama" => "Ongen",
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

$mahasiswa2 = array("NPM"=> "353535","nama"=> "andi","alamat"=> "kudamati","angkatan"=> "2030") ;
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
            <li> <?= $mhs["nama"] ?> </li>
            <li> <?= $mhs["npm"] ?> </li>
            <li> <?= $mhs["tpt_lahir"] ?> </li>
            <li> <?= $mhs["tgl_lahir"] ?> </li>
            <li> <?= $mhs["angkatan"] ?> </li>
            <li> <?= $mhs["prodi"] ?> </li>
            <br>
        <?php endforeach ?>

        <?php foreach ($mahasiswa2 as $mhs2) : ?>
            <li><?= $mhs2?></li>

            <?php endforeach ?>
    </ul>
</body>

</html>