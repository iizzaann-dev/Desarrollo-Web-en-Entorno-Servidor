<?php
function h($v)
{
    return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8');
}
if (!isset($_GET['nota1'], $_GET['nota2']) || !is_numeric($_GET['nota1']) || !is_numeric($_GET['nota2'])) {
    http_response_code(400);
    exit('Introduce dos notas válidas.');
}
$n1 = (float)$_GET['nota1'];
$n2 = (float)$_GET['nota2'];
if ($n1 < 0 || $n1 > 10 || $n2 < 0 || $n2 > 10) {
    http_response_code(400);
    exit('Las notas deben estar entre 0 y 10.');
}
$media = ($n1 + $n2) / 2;
?>
<!doctype html>
<html lang="es">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Resultado · Ejercicio 11</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">
    <main class="container py-5">
        <section class="alert <?= $media >= 5 ? 'alert-success' : 'alert-warning' ?>">
            <h1 class="h3">Resultado</h1>
            <p>Media: <strong><?= h(number_format($media, 1, ',', '.')) ?></strong></p>
            <p class="mb-0"><?= $media >= 5 ? 'Has aprobado.' : 'Has suspendido.' ?></p>
        </section><a class="btn btn-outline-primary" href="ejercicio11.php">Volver</a>
    </main>
</body>

</html>