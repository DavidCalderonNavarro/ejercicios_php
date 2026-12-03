<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Ejercicio 12</title>
</head>

<body>
    <h1>Ordenación por burbuja</h1>

    <?php

    function ordenarBurbuja($array)
    {

        $n = count($array);

        for ($i = 0; $i < $n - 1; $i++) {

            $huboCambio = false;

            for ($j = 0; $j < $n - $i - 1; $j++) {

                if ($array[$j] > $array[$j + 1]) {

                    $aux = $array[$j];
                    $array[$j] = $array[$j + 1];
                    $array[$j + 1] = $aux;
                    $huboCambio = true;

                }

            }

            if (!$huboCambio) break;
            
        }

        return $array;
    }

    $datos = ['Pérez', 'García', 'López', 'Márquez', 'Alvarez', 'Domínguez', 'Ruíz', 'Díaz'];
    $numeros = [8, 3, 10, 1, 6, 2];
    $nuevo1 = ordenarBurbuja($datos);
    $nuevo2 = ordenarBurbuja($numeros);
    ?>

    <p>Nombres ordenados: <?= htmlspecialchars(implode(", ", $nuevo1), ENT_QUOTES, 'UTF-8') ?></p>
    <p>Números ordenados: <?= htmlspecialchars(implode(", ", $nuevo2), ENT_QUOTES, 'UTF-8') ?></p>

</body>

</html>
