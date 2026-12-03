<?php
function h($v)
{
    return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8');
}
$keys = ['inicial', 'primera', 'segunda', 'tercera'];
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit('Método no permitido.');
}
$pesos = [10, 20, 30, 40];
$nota = 0;
foreach ($keys as $i => $k) {
    $raw = str_replace(',', '.', trim($_POST[$k] ?? ''));
    if ($raw === '' || !is_numeric($raw) || (float)$raw < 0 || (float)$raw > 10) {
        http_response_code(400);
        exit('Cada nota debe ser numérica y estar entre 0 y 10.');
    }
    $nota += (float)$raw * $pesos[$i] / 100;
}
?>
<!doctype html>
<html lang="es">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Resultado · Ejercicio 13</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">
    <main class="container py-5">
        <div class="alert alert-success">
            <h1 class="h3">Calificación ponderada</h1>
            <p class="mb-0">Nota final: <strong><?= number_format($nota, 2, ',', '.') ?></strong></p>
        </div><a class="btn btn-outline-primary" href="ejercicio13.php">Volver</a>
    </main>
</body>

</html>