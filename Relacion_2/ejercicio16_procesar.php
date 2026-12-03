<?php
function h($v)
{
    return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8');
}
if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($_POST['numero'], $_POST['opcion'])) {
    http_response_code(400);
    exit('Completa todos los campos.');
}
$raw = $_POST['numero'];
if (!ctype_digit((string)$raw) || (int)$raw < 1) {
    http_response_code(400);
    exit('El número debe ser entero positivo.');
}
$n = (int)$raw;
$op = $_POST['opcion'];
if (!in_array($op, ['primo', 'divisores'], true)) {
    http_response_code(400);
    exit('Opción inválida.');
}
$primo = $n > 1;
for ($i = 2; $i * $i <= $n; $i++) {
    if ($n % $i === 0) {
        $primo = false;
        break;
    }
}
$divs = [];
if ($op === 'divisores') {
    for ($i = 1; $i <= $n; $i++) if ($n % $i === 0) $divs[] = $i;
}
?>
<!doctype html>
<html lang="es">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Resultado · Ejercicio 16</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">
    <main class="container py-5">
        <div class="card mx-auto" style="max-width:38rem">
            <div class="card-body">
                <h1 class="h3">Resultado para <?= h($n) ?></h1><?php if ($op === 'primo'): ?><p><?= $primo ? 'Es primo.' : 'No es primo.' ?></p><?php else: ?><p>Divisores: <?= h(implode(', ', $divs)) ?></p><?php endif ?><a class="btn btn-outline-primary" href="ejercicio16.php">Volver</a>
            </div>
        </div>
    </main>
</body>

</html>