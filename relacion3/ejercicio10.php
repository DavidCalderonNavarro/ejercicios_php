<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Ejercicio 10</title>
</head>

<body>
    <h1>Invertir orden de las palabras</h1>

    <form method="get">
        <label for="texto">Introduce un texto:</label><br>
        <textarea id="texto" name="texto" rows="4" cols="50" required></textarea><br>
        <input type="submit" name="submit" value="Enviar">
    </form>

    <?php

        if(isset($_GET["submit"])){

        $texto = $_GET["texto"];
    
        $palabras = explode(" ", $texto);

        $invertido = array_reverse($palabras);

        $final = implode(" ", $invertido);

        echo $final;

        }

    ?>


</body>

</html>
