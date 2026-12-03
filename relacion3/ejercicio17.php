<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ejercicio 17</title>
</head>

<body>


    <?php

    // Crear los dos arrays utilizando range()
    $pares = range(1, 20, 2);
    $multiplosDeTres = range(3, 39, 3);

    echo "<h3>Arrays originales</h3>";
    print_r($pares);
    echo "<br>";
    print_r($multiplosDeTres);


    // 1. Contar cuántos números pares hay
    $numeroPares = count(array_filter($multiplosDeTres, function ($n) {
        return $n % 2 == 0;
    }));

    echo "<h3>1. Cantidad de números pares</h3>";
    echo $numeroPares;


    // 2. Comprobar si hay algún múltiplo de 5
    $hayMultiploDeCinco = count(array_filter($multiplosDeTres, function ($n) {
        return $n % 5 == 0;
    })) > 0;

    echo "<h3>2. ¿Hay algún múltiplo de 5?</h3>";
    var_dump($hayMultiploDeCinco);

    // 3. Extraer los números primos
    $primos = array_filter($multiplosDeTres, function ($n) {
        if ($n < 2) return false;

        for ($i = 2; $i <= sqrt($n); $i++) {
            if ($n % $i == 0) return false;
        }

        return true;
    });

    echo "<h3>3. Números primos</h3>";
    print_r($primos);


    // 4. Buscar el primer número con dos cifras idénticas
    $numeroEncontrado = null;

    foreach ($multiplosDeTres as $n) {
        if ($n >= 10 && $n <= 99 && intval($n / 10) == $n % 10) {
            $numeroEncontrado = $n;
            break;
        }
    }

    echo "<h3>4. Número con dos cifras idénticas</h3>";
    var_dump($numeroEncontrado);


    // 5. Obtener el cuadrado de cada valor
    $cuadrados = array_map(function ($n) {
        return $n * $n;
    }, $multiplosDeTres);

    echo "<h3>5. Cuadrados</h3>";
    print_r($cuadrados);


    // 6. Sustituir cada valor por su doble
    $dobles = $multiplosDeTres;

    array_walk($dobles, function (&$n) {
        $n = $n * 2;
    });

    echo "<h3>6. Valores duplicados</h3>";
    print_r($dobles);


    // 7. Encontrar los valores que están en ambos arrays
    $comunes = array_intersect($pares, $multiplosDeTres);

    echo "<h3>7. Valores comunes</h3>";
    print_r($comunes);

    ?>


</body>

</html>