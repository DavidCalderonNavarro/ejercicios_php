<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ejercicio 18</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

    <div class="container mt-4">
        <!-- Aquí aparecerán los menús -->
    </div>

    <?php

    $n = 3;

    $menu = [
        'entrante' => array('Ensalada César', 'Hummus', 'Boquerones al natural'),
        'primero' => array('Gazpachuelo', 'Salmorejo', 'Ajo Blanco'),
        'segundo' => array('Fritura Malagueña', 'Conejo al ajillo', 'Pisto con huevo'),
        'postre' => array('Helado 3 sabores', 'Flan', 'Tarta de Queso')
    ];

    for ($i = 0; $i < $n; $i++) {

        $entrante = $menu["entrante"][array_rand($menu["entrante"])];
        $primero = $menu["primero"][array_rand($menu["primero"])];
        $segundo = $menu["segundo"][array_rand($menu["segundo"])];
        $postre = $menu["postre"][array_rand($menu["postre"])];

        echo '<div class="card mb-3 d-inline-block">';
        echo '<div class="card-body">';

        echo '<h5 class="card-title">Menú sugerido ' . ($i + 1) . '</h5>';

        echo '<p class="card-text">';
        echo "Entrante: $entrante <br>";
        echo "Primero: $primero <br>";
        echo "Segundo: $segundo <br>";
        echo "Postre: $postre";
        echo '</p>';

        echo '</div>';
        echo '</div>';
        
    }

    ?>

</body>

</html>