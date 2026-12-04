
<?php

// FUNCION 1: SUMA DE LOS PRIMEROS N NUMEROS PARES

function sumaPares($n) {

    $suma = 0;

    for ($i = 1; $i <= $n; $i++) {

        $suma += $i * 2;

    }

    return $suma;
}



function potenciaRecursiva($base, $exponente) {

    if ($exponente == 0) {
        return 1;
    }

    return $base * potenciaRecursiva($base, $exponente - 1);
}



function esPrimo($n) {

    if ($n < 2) {
        return false;
    }

    for ($i = 2; $i < $n; $i++) {

        if ($n % $i == 0) {
            return false;
        }

    }

    return true;
}



if ($_SERVER['REQUEST_METHOD'] == 'POST') { 

    $codigo = trim($_POST['codigo'] ?? '');

    $numero = $_POST['numero'] ?? '';

    $operacion = $_POST['operacion'] ?? '0';


    // VALIDAR CODIGO

    if (!preg_match('/^[A-Z]{2}-[0-9]{4}$/', $codigo)) {

        die("Error: El código debe tener formato XX-0000.");

    }


    // VALIDAR NUMERO

    $numeroValidado = filter_var(
        $numero,
        FILTER_VALIDATE_INT
    );

    if (
        $numeroValidado === false ||
        $numeroValidado < 1 ||
        $numeroValidado > 20
    ) {

        die("Error: El número debe ser un entero entre 1 y 20.");

    }


    // VALIDAR OPERACION

    if (!in_array($operacion, ['1', '2', '3'], true)) {

        die("Error: Debes seleccionar una operación válida.");

    }


    // REALIZAR OPERACION CON MATCH

    $resultado = match ($operacion) {

        '1' => sumaPares($numeroValidado),

        '2' => potenciaRecursiva(2, $numeroValidado),

        '3' => esPrimo($numeroValidado)
            ? "Es un número primo"
            : "No es un número primo"

    };


    // MOSTRAR RESULTADO

    $codigoSeguro = htmlspecialchars($codigo);

    echo "<h1>Resultado de la operación</h1>";

    echo "<p>Código: $codigoSeguro</p>";

    echo "<p>Número introducido: $numeroValidado</p>";

    echo "<p>Resultado: $resultado</p>";

} else {

    echo "Acceso no permitido. Utiliza el formulario.";

}

?>
