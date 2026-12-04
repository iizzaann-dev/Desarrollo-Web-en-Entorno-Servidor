<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ejercicio0 6</title>
    <link rel="stylesheet" href="estilos.css">
</head>

<body>
    <h1>/Applications/XAMPP/xamppfiles/htdocs/Ejercicios_PHP/Relacion_3</h1>
    <h2>Izan Rico Blanco</h2>
    <h2 class="titulo_ejercicios">Ejercicio 06</h2>

    <form action="" method="get">
        <label for="tiradas">Ingresa la cantidad de tiradas del dado</label>
        <input type="number" id="tiradas" name="tiradas" min="1" value="1000" required>
        <input type="submit" value="enviar">
    </form>

    <?php

    if (isset($_GET['tiradas'])) { #Comprobamos si la variable está declarada y no tiene valor null (isset)
        $tiradas = (int) $_GET['tiradas'];

        $frecuenciasNormal = [1 => 0, 2 => 0, 3 => 0, 4 => 0, 5 => 0, 6 => 0];
        $frecuenciasTrucado = [1 => 0, 2 => 0, 3 => 0, 4 => 0, 5 => 0, 6 => 0];

        for ($i = 0; $i < $tiradas; $i++) {
            $dado1 = rand(1, 6);
            $dado2 = rand(1, 8);

            $frecuenciasNormal[$dado1]++;

            if ($dado2 > 5) {
                $dado2 = 6;
            }

            $frecuenciasTrucado[$dado2]++;
        }


        foreach ($frecuenciasNormal as $clave => $valor) {
            echo "Cara $clave: $valor; ";
        }

        echo "<br>";

        foreach ($frecuenciasTrucado as $clave => $valor) {
            echo "Cara $clave: $valor; ";
        }
    }; ?>
</body>

</html>