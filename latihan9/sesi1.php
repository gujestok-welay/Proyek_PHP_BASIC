<?php
// mulai session
session_start();
?>
<!DOCTYPE html>
<html>

<body>
    <?php
    // atur variabel session
    $_SESSION["warnaFav"] = "green";
    $_SESSION["hewanFav"] = "cat";
    echo "Session variables are set.";
    ?>
</body>

</html