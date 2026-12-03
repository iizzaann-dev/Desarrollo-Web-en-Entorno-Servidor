<?php
function h($v)
{
    return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8');
}
if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($_POST['numero1'], $_POST['numero2'], $_POST['operacion'])) {
    http_response_code(400);
    exit('Faltan datos.');
}
$a = (float)$_POST['numero1'];
$_POST['numero1'];
$b = (float)$_POST['numero2'];
$op = $_POST['operacion'];
$ops = ['sumar' => '+', 'restar' => '−', 'multiplicar' => '×', 'dividir' => '÷'];
if (!isset($ops[$op])) {
    http_response_code(400);
    exit('Operación no válida.');
}
if ($op === 'dividir' && $b == 0) {
    $resultado = 'No se puede dividir entre cero.';
} else {
    $resultado = match ($op) {
        'sumar' => $a + $b,
        'restar' => $a - $b,
        'multiplicar' => $a * $b,
        'dividir' => $a / $b
    };
}
?>
<!doctype html>
<html lang="es">

<head>
    <meta charset="utf-8">
    <title>Resultado · Ejercicio 10</title>
</head>

<body>
    <h1>Resultado</h1>
    <p><?= h($a . ' ' . $ops[$op] . ' ' . $b . ' = ' . (string)$resultado) ?></p><a href="ejercicio10.php">Volver</a>
</body>

</html>