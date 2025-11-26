<?php
$mahasiswa = ["Ongen", "123456789", "Ambon", "10-10-2003", 2023, "Informatika"];
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    <h1>Data Mahasiswa</h1>
    <hr>
    <ul>
        <?php foreach ($mahasiswa as $mhs) { ?>
            <li> <?= $mhs ?> </li>
        <?php } ?>
    </ul>
</body>

</html>