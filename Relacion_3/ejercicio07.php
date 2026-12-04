<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ejercicio0 7</title>
    <link rel="stylesheet" href="estilos.css">
</head>

<body>
    <h1>/Applications/XAMPP/xamppfiles/htdocs/Ejercicios_PHP/Relacion_3</h1>
    <h2>Izan Rico Blanco</h2>
    <h2 class="titulo_ejercicios">Ejercicio 07</h2>

    <?php

    date_default_timezone_set("Europe/Madrid");

    function horas()
    {

        return date("H, i, s"); # H(24h), h(12h), i(mins), s(segundos)
    }

    function dia()
    {
        return date("d");
    }

    function mes()
    {
        return date("M");
    }


    echo horas();
    echo "<br>";
    echo dia();
    echo "<br>";
    echo mes();; ?>
</body>

</html>