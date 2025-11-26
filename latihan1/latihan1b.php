<?php
$mahasiswa = [
    ["Ongen", "123456789", "Ambon", "10-10-2003", "2023", "Informatika"],
    ["Rudy", "123456790", "Ambon", "11-11-2003", "2023", "Informatika"],
    ["Piter", "123456791", "Ambon", "12-12-2003", "2023", "Informatika"]
];
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>latihan1b</title>
</head>

<body>
    <h1>Data Mahasiswa</h1>
    <hr>
    <ul>
        <?php foreach ($mahasiswa as $mhs) : ?>
            <li> <?= $mhs[0] ?> </li>
            <li> <?= $mhs[1] ?> </li>
            <li> <?= $mhs[2] ?> </li>
            <li> <?= $mhs[3] ?> </li>
            <li> <?= $mhs[4] ?> </li>
            <li> <?= $mhs[5] ?> </li>
            <br>
        <?php endforeach ?>
    </ul>
</body>

</html>