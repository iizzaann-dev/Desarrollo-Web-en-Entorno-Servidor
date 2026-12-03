<?php
function h($v)
{
    return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8');
}
$keys = ['inicial', 'primera', 'segunda', 'tercera'];
if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($_POST['nombre'], $_POST['correo'])) {
    http_response_code(400);
    exit('Faltan datos.');
}
$nombre = trim($_POST['nombre']);
$correo = trim($_POST['correo']);
if ($nombre === '' || !filter_var($correo, FILTER_VALIDATE_EMAIL)) {
    http_response_code(400);
    exit('Nombre o correo no válido.');
}
$pesos = [10, 20, 30, 40];
$nota = 0;
foreach ($keys as $i => $k) {
    if (!isset($_POST[$k]) || !is_numeric($_POST[$k]) || $_POST[$k] < 0 || $_POST[$k] > 10) {
        http_response_code(400);
        exit('Cada nota debe estar entre 0 y 10.');
    }
    $nota += (float)$_POST[$k] * $pesos[$i] / 100;
}
?>
<!doctype html>
<html lang="es">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Resultado · Ejercicio 12</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">
    <main class="container py-5">
        <div class="alert alert-success">
            <h1 class="h3">Calificación de <?= h($nombre) ?></h1>
            <p>Correo: <?= h($correo) ?></p>
            <p class="mb-0">Nota final ponderada: <strong><?= number_format($nota, 2, ',', '.') ?></strong></p>
        </div><a class="btn btn-outline-primary" href="ejercicio12.php">Volver</a>
    </main>
</body>

</html>