<?php
$mahasiswa = ["Gujestok J. Welay", 12155201230050, "Mesiang", "15 Juni 2007", 2023, "Informatikaa" ];
?>



<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Array</title>
</head>
<body>
    <h1>Data Mahasiswa</h1>
    <hr>
    <?php for ($i = 0; $i < count($mahasiswa); $i++) { ?>
        <li><?= $mahasiswa[$i]?></li>
        <?php } ?>

        
</body>
</html>


