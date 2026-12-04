<?php require_once "prueba.php";

$cadena1 = $_POST["cadena1"];
$cadena2 = $_POST["cadena2"];

$resultado1 = distanciaHamming($cadena1, $cadena2, false);
$resultado2 = distanciaHamming($cadena1, $cadena2);; ?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>prueba</title>
    <link rel="stylesheet" href="estilos.css">
</head>

<body>
    <h1>/Applications/XAMPP/xamppfiles/htdocs/Ejercicios_PHP</h1>
    <h2>Izan Rico Blanco</h2>
    <h2 class="titulo_ejercicios">Ejercicio prueba</h2>


    <form method="post" action="prueba.php">
        <div>
            <h3>Introduce dos cadenas y te calculo la distancia Hamming entre ellas </h3>
            <label for="cadenal">Cadena 1:</label>
            <input type="text" id="cadena1" name="cadena1" required>
        </div>
        <div>
            <label for="cadena2">Cadena 2:</label>
            <input type="text" id="cadena2" name="cadena2" required>
        </div>
        <div>
            <button type="submit">Enviar</button>
        </div>
    </form>

    <?php

    if (isset($resultado1) and isset($resultado2)) {

        echo "<h3>Resultado case-insensitive:</h3>";

        if ($resultado1 == -1) {
            echo "Error: las cadenas tienen distinta longitud.";
        } else {
            echo $resultado1;
        }

        echo "<h3>Resultado case-sensitive:</h3>";

        if ($resultado2 == -1) {
            echo "Error: las cadenas tienen distinta longitud.";
        } else {
            echo $resultado2;
        }

        echo "<h3>Cadenas introducidas:</h3>";

        echo htmlspecialchars($cadena1, ENT_QUOTES, "UTF-8");
        echo " - ";
        echo htmlspecialchars($cadena2, ENT_QUOTES, "UTF-8");
    }; ?>
</body>

</html>