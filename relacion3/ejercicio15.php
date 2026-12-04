<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ejercicio 15</title>
</head>

<body>

    <h1>Ejercicio 15</h1>

    <form method="get">
        <label for="radio">Radio (real positivo):</label>
        <input type="number" id="radio" name="radio" step="any" required>
        <button type="submit" name="submit">Calcular</button>
    </form>

    <?php

        //Funciones flecha:

        $circunferencia = fn($r) => 2 * pi() * $r;
        $circulo = fn($r) => pi() * $r * $r;
        $esfera = fn($r) => (4 / 3) * pi() * $r * $r * $r;

        if (isset($_GET["submit"])) {

        $radio = $_GET["radio"];

        if (is_numeric($radio) && $radio > 0) {

        $resultados = [

            "Longitud: " => $circunferencia($radio),
            "Area: " => $circulo($radio),
            "Volumen: " => $esfera($radio)

        ];

        echo "Resultados: <br>";

        foreach($resultados as $nombre => $valor){

            echo $nombre . $valor . "<br>";

        }

        }else{

            echo "Introduce un numero real positivo";

        }

    }

    ?>

</body>

</html>