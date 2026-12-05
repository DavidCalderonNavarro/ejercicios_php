<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ejercicio 4</title>
</head>

<body>

    <form action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>" method="get">

        <label for="num">Dime un numero: </label><br>
        <input type="number" name="num" id="num"><br><br>
        <button type="submit" name="submit">Calcular</button><br><br>

    </form>

    <?php

    require 'relacion3.php';

    if (isset($_GET["submit"])) {

        $n = (int) $_GET["num"];

        mostrarPrimos($n);
        echo "<br>";
        echo factorial($n);
    }

    ?>

</body>

</html>