<?php
session_start();
?>
<!DOCTYPE html>
<html>

<body>
    <?php
    // Echo variabel session yang sudah diatur pada halaman sebelumnya
    echo "Warna favorit adalah " . $_SESSION["warnaFav"] . ".<br>";
    echo "Hewan favorit adalah " . $_SESSION["hewanFav"] . ".";
    ?>
</body>

</html>