<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ejercicio0 4</title>
    <link rel="stylesheet" href="estilos.css">
</head>

<body>
    <h1>/Applications/XAMPP/xamppfiles/htdocs/Ejercicios_PHP/Relacion_3</h1>
    <h2>Izan Rico Blanco</h2>
    <h2 class="titulo_ejercicios">Ejercicio 04</h2>
    <?php

    function mcd($num1 = 0, $num2 = 0)
    {
        $resultado = 1;

        for ($i = 1; $i <= min($num1, $num2); $i++) {
            if ($num1 % $i == 0 && $num2 % $i == 0) {
                $resultado = $i;
            }
        }
        return $resultado;
    }

    function factorial($numero)
    {
        if ($numero == 1 || $numero == 0) {
            return 1;
        } else {
            return $numero * factorial($numero - 1);
        }
    }

    function obtenerPrimos(int $numero): bool
    {
        if ($numero < 2) {
            return false;
        }

        for ($i = 2; $i < $numero; $i++) {
            if ($numero % $i == 0) {
                return false;
            }
        }

        return true;
    }; ?>
</body>

</html>