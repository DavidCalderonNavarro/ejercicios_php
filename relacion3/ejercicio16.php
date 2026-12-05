<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ejercicio 16</title>
</head>

<body>


    <?php

    // Creo un array con los números del 1 al 100
    $numeros = range(1, 100);


    // 1) Compruebo si todos los números son positivos

    $resultado = array_all($numeros, function ($numero) {

        // Si el número es mayor que 0 devuelve true
        return $numero > 0;
    });

    echo "<h3>1. ¿Todos los números son positivos?</h3>";
    var_dump($resultado);


    // 2) Compruebo si hay algún múltiplo de 5

    $resultado = array_any($numeros, function ($numero) {

        // Si el resto de dividir entre 5 es 0 es múltiplo de 5
        return $numero % 5 == 0;
    });

    echo "<h3>2. ¿Hay algún múltiplo de 5?</h3>";
    var_dump($resultado);


    // 3) Extraigo los números primos del array

    $primos = array_filter($numeros, function ($numero) {

        // El número 1 no es primo
        if ($numero < 2) {
            return false;
        }

        // Compruebo si el número tiene algún divisor
        for ($i = 2; $i < $numero; $i++) {

            if ($numero % $i == 0) {
                return false;
            }
        }

        // Si no tiene divisores es primo
        return true;
    });

    echo "<h3>3. Números primos</h3>";
    print_r($primos);


    // 4) Busco el primer número que tenga dos cifras iguales

    $resultado = array_find($numeros, function ($numero) {

        // Convierto el número en texto para comparar sus cifras
        $texto = (string) $numero;

        // Compruebo que tenga dos cifras y que sean iguales
        return strlen($texto) == 2 && $texto[0] == $texto[1];
    });

    echo "<h3>4. Primer número con dos cifras idénticas</h3>";
    var_dump($resultado);


    // 5) Obtengo el cuadrado de cada número

    $cuadrados = array_map(function ($numero) {

        // Multiplico el número por sí mismo
        return $numero * $numero;
    }, $numeros);

    echo "<h3>5. Cuadrado de cada número</h3>";
    print_r($cuadrados);


    // 6) Multiplico cada número por 2

    array_walk($numeros, function (&$numero) {

        // Sustituyo cada número por su doble
        $numero = $numero * 2;
    });

    echo "<h3>6. Array con los números duplicados</h3>";
    print_r($numeros);

    ?>

</body>

</html>