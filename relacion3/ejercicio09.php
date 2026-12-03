<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Ejercicio 9</title>
</head>

<body>
    <h1>Encontrar la palabra más larga</h1>

    <form method="get">
        <label for="texto">Introduce un texto:</label><br>
        <textarea id="texto" name="texto" required rows="4" cols="50"></textarea><br>
        <input type="submit" name="submit" value="Enviar">
    </form>

    <?php
    
        $masLarga = "";

        if (isset($_GET["submit"])) {

            $texto = $_GET["texto"];

            $palabras = explode(" ", $texto);

            foreach($palabras as $palabra){

                if(strlen($palabra) > strlen($masLarga)){

                    $masLarga = $palabra;

                }

            }

            echo "Palabra mas larga: " . $masLarga;

        }

    ?>

</body>

</html>
