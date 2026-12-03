<?php require_once __DIR__ . '/ejercicio04.php';; ?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ejercicio0 3</title>
    <link rel="stylesheet" href="estilos.css">
</head>

<body>
    <h1>Relacion_3</h1>
    <h2>Izan Rico Blanco</h2>
    <h2 class="titulo_ejercicios">Ejercicio 03</h2>

    <?php

    /*function mcd($num1 = 0, $num2 = 0)
    {
        $resultado = 1;

        for ($i = 1; $i <= min($num1, $num2); $i++) {
            if ($num1 % $i == 0 && $num2 % $i == 0) {
                $resultado = $i;
            }
        }
        return $resultado;
    }*/

    echo mcd(12, 18); ?>

</body>

</html>