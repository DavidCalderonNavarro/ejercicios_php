<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Ejercicio 13</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="container py-4">
    <h1>Funciones de cadenas</h1>

    <form method="get" class="mb-4">
        <label for="texto" class="form-label">Introduce una cadena:</label>
        <textarea class="form-control" id="texto" name="texto" rows="3" required></textarea>
        <button class="btn btn-primary mt-3" type="submit" name="submit">Procesar</button>
    </form>

    <?php

    if (isset($_GET["submit"])) {


        $texto = $_GET["texto"];

        //Al reves y si es palindroma o no
        $alReves = strrev($texto);
        $palindromo = false;

        if ($texto == $alReves) {

            $palindromo = true;
        }
    ?>

        <div class="alert alert-primary">
            Cadena al reves: <?= $alReves; ?> <br>
            ¿Es palidromo?: <?= $palindromo ?>
        </div>

    <?php

    }

    ?>

    <?php

    if (isset($_GET["submit"])) {


        $texto = $_GET["texto"];

        //Invierto la cadena de texto

        $separada = explode(" ", $texto);
        $invertida = array_reverse($separada);
        $fraseFinal = implode(" ", $invertida);

    ?>

        <div class="alert alert-success">
            Frase invertida: <?= $fraseFinal ?>
        </div>

    <?php

    }

    ?>

    <?php

    if (isset($_GET["submit"])) {


        $texto = $_GET["texto"];

        //Mayuscula y minuscula

        $mayusculas = strtoupper($texto);
        $minusculas = strtolower($texto);

    ?>

        <div class="alert alert-warning">
            Frase en mayusculas: <?= $mayusculas ?> <br>
            Frase en minusculas: <?= $minusculas ?>
        </div>

    <?php

    }

    ?>

    <?php

    if (isset($_GET["submit"])) {


        $texto = $_GET["texto"];

        //Mayuscula y minuscula

        $caracteres = mb_strlen($texto);
        $palabras = str_word_count($texto);

    ?>

        <div class="alert alert-primary">
            Recuento de caracteres: <?= $caracteres ?> <br>
            Recuento de palabras: <?= $palabras ?>
        </div>

    <?php

    }

    ?>

    <?php

    if (isset($_GET["submit"])) {


        $texto = $_GET["texto"];

        //Mayuscula y minuscula

        $md5 = md5($texto);
        $sha1 = sha1($texto);
        $crypt = 	crypt($texto, "sal123");

    ?>

        <div class="alert alert-success">
            MD5: <?= $md5 ?> <br>
            SHA1: <?= $sha1 ?> <br>
            CRYPT: <?= $crypt ?>
        </div>

    <?php

    }

    ?>

</body>

</html>
