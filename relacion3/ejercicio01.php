<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ejercicio 1</title>
</head>

<body>

    <form method="get">
        <label for="numero">Introduce un número: </label>
        <input type="number" id="numero" name="numero">
        <button type="submit">Mandar</button>
    </form>

    <?php

    if (isset($_GET["numero"])) {

        $n = (int) $_GET["numero"];

        //1) Funcion para saber si es primo o no

        function esPrimo($n)
        {

            $divisible = 0;

            //Recorro desde 1 hasta el numero para saber cuantos divisores tiene

            for ($i = 1; $i <= $n; $i++) {

            //Si tiene un divisor se suma a la variable

                if ($n % $i == 0) {

                    $divisible++;
                }
            }

            //Si tiene 2 divisores si es primo

            if ($divisible == 2) {

                return true;
            } else {

            //Si tiene mas de 2 divisores no es primo

                return false;
            }
        }

        //2) Funcion para mostrar los primos desde 1 hasta el numero pasado

        function mostrarPrimos($n){

            for($i = 1; $i <= $n; $i++){

                if(esPrimo($i)){

                    print($i. " ");

                }

            }

        }

        mostrarPrimos($n);

    }

    ?>

</body>

</html>
