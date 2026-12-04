
<?php

$resultado = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $texto = trim($_POST['texto'] ?? '');

    $analizar = isset($_POST['analizar']);

    $procesar = isset($_POST['procesar']);

    if ($analizar) {

        echo "<h2>Análisis del texto</h2>";
        $caracteres = strlen($texto);
        echo "<p>Número de caracteres: $caracteres</p>";


        $palabras = str_word_count($texto);
        echo "<p>Número de palabras: $palabras</p>";


        $reves = strrev($texto);
        echo "<p>Texto al revés: " . htmlspecialchars($reves) . "</p>";


        $textoLimpio = strtolower(
            str_replace(' ', '', $texto)
        );

        $textoInvertido = strrev($textoLimpio);

        if ($textoLimpio == $textoInvertido) {
            echo "<p>El texto es palíndromo.</p>";
        } else {
            echo "<p>El texto no es palíndromo.</p>";
        }

        $arrayPalabras = preg_split(
            '/\s+/',
            $texto,
            -1,
            PREG_SPLIT_NO_EMPTY
        );

        $palabraLarga = '';

        foreach ($arrayPalabras as $palabra) {
            if (strlen($palabra) > strlen($palabraLarga)) {
                $palabraLarga = $palabra;
            }
        }

        echo "<p>Palabra más larga: " . htmlspecialchars($palabraLarga) . "</p>";

    }

    if ($procesar) {
        echo "<h2>Lista de palabras procesadas</h2>";

        $palabras = explode(' ', $texto);
        $palabras = array_unique($palabras);
        $palabras = array_filter($palabras, function($palabra) {return strlen($palabra) > 4;}
        );


        $palabras = array_map(
            'strtoupper',
            $palabras
        );


        sort($palabras);

        echo "<ul>";
        foreach ($palabras as $palabra) {
            echo "<li>" . htmlspecialchars($palabra) . "</li>";
        }
        echo "</ul>";
    }
}
;?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Análisis de texto</title>
</head>
<body>

<h1>Formulario de análisis de texto</h1>

<form action="" method="POST">

    <label>Introduce una frase o párrafo:</label>

    <br><br>

    <textarea name="texto" required></textarea>

    <br><br>

    <input
        type="checkbox" name="analizar" value="1"
    >

    Analizar texto

    <br><br>

    <input type="checkbox" name="procesar" value="1"
    >

    Procesar lista de palabras

    <br><br>

    <input type="submit" value="Enviar">

</form>

</body>
</html>
