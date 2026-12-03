<?php require_once __DIR__ . '/ejercicio04.php';; ?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ejercicio0 2</title>
    <link rel="stylesheet" href="estilos.css">
</head>

<body>
    <h1>Relacion_3</h1>
    <h2>Izan Rico Blanco</h2>
    <h2 class="titulo_ejercicios">Ejercicio 02</h2>

    <form method="post" action="<?php echo $_SERVER['PHP_SELF']; ?>">
        <label for="numero">Número natural</label>
        <input type="number" name="numero" id="numero" min="1" required>
        <button type="submit">Mostrar primos</button>
        <button><a href="">Limpiar pantalla</a></button>
    </form>


    <?php
    /*function obtenerPrimos(int $numero): bool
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
    }*/

    if (isset($_POST['numero'])) {
        $limite = $_POST['numero'];

        for ($i = 1; $i <= $limite; $i++) {
            if (obtenerPrimos($i)) {
                echo $i . " ";
            }
        }
    }; ?>



</body>

</html>