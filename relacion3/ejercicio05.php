
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Arrays asociativos notas</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet">

    <script>

        // Validar formulario con JavaScript
        function validarFormulario() {

            let correo = document.getElementById("correo").value;
            let tipo = document.getElementById("tipo").value;
            let documento = document.getElementById("documento").value.toUpperCase();
            let soporte = document.getElementById("soporte").value.toUpperCase();

            // Validar email
            let patronEmail = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

            if (!patronEmail.test(correo)) {
                alert("El correo electrónico no es válido");
                return false;
            }

            // Validar DNI
            if (tipo == "dni") {

                let patronDNI = /^[0-9]{8}[A-Z]$/;

                if (!patronDNI.test(documento)) {
                    alert("El formato del DNI no es válido");
                    return false;
                }

                let letras = "TRWAGMYFPDXBNJZSQVHLCKE";
                let numero = parseInt(documento.substring(0, 8));

                if (documento.charAt(8) != letras.charAt(numero % 23)) {
                    alert("La letra del DNI es incorrecta");
                    return false;
                }
            }

            // Validar NIE
            if (tipo == "nie" || tipo == "tie") {

                let patronNIE = /^[XYZ][0-9]{7}[A-Z]$/;

                if (!patronNIE.test(documento)) {
                    alert("El formato del NIE no es válido");
                    return false;
                }

                let letras = "TRWAGMYFPDXBNJZSQVHLCKE";

                let numeroNIE = documento.substring(0, 8);
                numeroNIE = numeroNIE.replace("X", "0");
                numeroNIE = numeroNIE.replace("Y", "1");
                numeroNIE = numeroNIE.replace("Z", "2");

                let numero = parseInt(numeroNIE);

                if (documento.charAt(8) != letras.charAt(numero % 23)) {
                    alert("La letra del NIE es incorrecta");
                    return false;
                }
            }

            // Validar número de soporte del TIE
            if (tipo == "tie") {

                let patronSoporte = /^E[0-9]{8}$/;

                if (!patronSoporte.test(soporte)) {
                    alert("El número de soporte debe empezar por E y tener 8 dígitos");
                    return false;
                }
            }

            return true;
        }

        // Mostrar u ocultar el campo de soporte
        function mostrarSoporte() {

            let tipo = document.getElementById("tipo").value;
            let campo = document.getElementById("campoSoporte");

            if (tipo == "tie") {
                campo.style.display = "block";
            } else {
                campo.style.display = "none";
            }
        }

    </script>

</head>

<body class="bg-light">

    <div class="container mt-5">

        <h1 class="text-center mb-4">Calificación del alumno</h1>

        <div class="card shadow p-4">

            <form action="" method="POST" onsubmit="return validarFormulario()">

                <div class="mb-3">
                    <label for="nombre" class="form-label">Nombre del alumno</label>
                    <input type="text" class="form-control" id="nombre"
                        name="nombre" required>
                </div>

                <div class="mb-3">
                    <label for="correo" class="form-label">Correo electrónico</label>
                    <input type="email" class="form-control" id="correo"
                        name="correo" required>
                </div>

                <!-- Tipo de documento -->

                <div class="mb-3">
                    <label for="tipo" class="form-label">Tipo de documento</label>

                    <select class="form-select" id="tipo" name="tipo"
                        onchange="mostrarSoporte()" required>

                        <option value="">Selecciona un documento</option>
                        <option value="dni">DNI</option>
                        <option value="nie">NIE</option>
                        <option value="tie">TIE</option>

                    </select>
                </div>

                <!-- Número de DNI o NIE -->

                <div class="mb-3">
                    <label for="documento" class="form-label">Número de documento</label>

                    <input type="text" class="form-control" id="documento"
                        name="documento" required>
                </div>

                <!-- Número de soporte del TIE -->

                <div class="mb-3" id="campoSoporte" style="display:none">

                    <label for="soporte" class="form-label">Número de soporte</label>

                    <input type="text" class="form-control" id="soporte"
                        name="soporte" placeholder="E00235566">

                </div>

                <hr>

                <div class="mb-3">
                    <label for="inicial" class="form-label">Nota inicial</label>
                    <input type="number" class="form-control" id="inicial"
                        name="inicial" min="0" max="10" step="0.01" required>
                </div>

                <div class="mb-3">
                    <label for="primera" class="form-label">Primera nota</label>
                    <input type="number" class="form-control" id="primera"
                        name="primera" min="0" max="10" step="0.01" required>
                </div>

                <div class="mb-3">
                    <label for="segunda" class="form-label">Segunda nota</label>
                    <input type="number" class="form-control" id="segunda"
                        name="segunda" min="0" max="10" step="0.01" required>
                </div>

                <div class="mb-3">
                    <label for="tercera" class="form-label">Tercera nota</label>
                    <input type="number" class="form-control" id="tercera"
                        name="tercera" min="0" max="10" step="0.01" required>
                </div>

                <button type="submit" name="enviar"
                    class="btn btn-primary w-100">

                    Calcular calificación

                </button>

            </form>

        </div>

        <?php

        if (isset($_POST["enviar"])) {

            // Recoger datos del formulario

            $nombre = $_POST["nombre"];
            $correo = $_POST["correo"];
            $tipo = $_POST["tipo"];
            $documento = strtoupper($_POST["documento"]);
            $soporte = strtoupper($_POST["soporte"] ?? "");

            // Validar email

            if (!filter_var($correo, FILTER_VALIDATE_EMAIL)) {

                echo "El correo no es válido";

            } else {

                // Validar DNI

                $valido = false;

                if ($tipo == "dni") {

                    if (preg_match("/^[0-9]{8}[A-Z]$/", $documento)) {

                        $letras = "TRWAGMYFPDXBNJZSQVHLCKE";

                        $numero = (int) substr($documento, 0, 8);

                        if ($documento[8] == $letras[$numero % 23]) {
                            $valido = true;
                        }
                    }

                }

                // Validar NIE o TIE

                if ($tipo == "nie" || $tipo == "tie") {

                    if (preg_match("/^[XYZ][0-9]{7}[A-Z]$/", $documento)) {

                        $letras = "TRWAGMYFPDXBNJZSQVHLCKE";

                        $numeroNIE = substr($documento, 0, 8);

                        $numeroNIE = str_replace(
                            ["X", "Y", "Z"],
                            ["0", "1", "2"],
                            $numeroNIE
                        );

                        $numero = (int) $numeroNIE;

                        if ($documento[8] == $letras[$numero % 23]) {
                            $valido = true;
                        }
                    }

                    // Si es TIE también comprobamos el soporte

                    if ($tipo == "tie") {

                        if (!preg_match("/^E[0-9]{8}$/", $soporte)) {
                            $valido = false;
                        }
                    }
                }

                if ($valido) {

                    // Declaro los arrays asociativos

                    $rubrica = [
                        "inicial" => 0,
                        "primera" => 0,
                        "segunda" => 0,
                        "tercera" => 0
                    ];

                    $notasalumno = [
                        "inicial" => $_POST["inicial"],
                        "primera" => $_POST["primera"],
                        "segunda" => $_POST["segunda"],
                        "tercera" => $_POST["tercera"]
                    ];

                    // Copiar las notas

                    foreach ($rubrica as $tipoNota => $nota) {

                        $rubrica[$tipoNota] = $notasalumno[$tipoNota];
                    }

                    // Mostrar datos

                    echo "<div class='alert alert-success mt-4'>";

                    echo "<h3>Datos del alumno</h3>";

                    echo "<p>Nombre: " . htmlspecialchars($nombre) . "</p>";

                    echo "<p>Correo: " . htmlspecialchars($correo) . "</p>";

                    echo "<p>Documento: " . htmlspecialchars($documento) . "</p>";

                    if ($tipo == "tie") {
                        echo "<p>Número de soporte: " . htmlspecialchars($soporte) . "</p>";
                    }

                    foreach ($rubrica as $tipoNota => $nota) {

                        echo "En la nota " . $tipoNota . " sacó un " . $nota . "<br>";
                    }

                    echo "</div>";

                } else {

                    echo "<div class='alert alert-danger mt-4'>";
                    echo "El documento de identidad no es válido.";
                    echo "</div>";

                }
            }
        }

        ?>

    </div>

</body>
</html>
