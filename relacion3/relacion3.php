
<?php

// EJERCICIO 1: COMPROBAR SI UN NUMERO ES PRIMO

function esPrimo($n)
{
    $divisible = 0;

    for ($i = 1; $i <= $n; $i++) {

        if ($n % $i == 0) {
            $divisible++;
        }
    }

    if ($divisible == 2) {
        return true;
    } else {
        return false;
    }
}


// Mostrar los números primos desde 1 hasta n

function mostrarPrimos($n)
{
    for ($i = 1; $i <= $n; $i++) {

        if (esPrimo($i)) {
            print($i . " ");
        }
    }
}


// EJERCICIO 2: FACTORIAL CON BUCLE

function factorial(int $num)
{
    $suma = 1;

    if ($num > 0 && $num <= 10) {

        for ($i = 1; $i <= $num; $i++) {
            $suma *= $i;
        }

    } else {
        $suma = 0;
    }

    return $suma;
}


// EJERCICIO 2: FACTORIAL RECURSIVO

function factorialRecursivo(int $num)
{
    if ($num < 1 || $num > 10) {
        return "Numero incorrecto";
    }

    if ($num == 1) {
        return 1;
    }

    return $num * factorialRecursivo($num - 1);
}


// EJERCICIO 3: MAXIMO COMUN DIVISOR RECURSIVO

function mcd(int $n1, int $n2): int
{
    if ($n1 == $n2) {
        return $n1;
    }

    if ($n1 > $n2) {
        return mcd($n1 - $n2, $n2);
    }

    return mcd($n1, $n2 - $n1);
}


// EJERCICIO 3: DIVISION RECURSIVA

function division(int $dividendo, int $divisor, int $cociente = 0): array
{
    if ($dividendo < $divisor) {

        return [
            "cociente" => $cociente,
            "resto" => $dividendo
        ];
    }

    return division($dividendo - $divisor, $divisor, $cociente + 1);
}

?>
