<?php
function h($v)
{
    return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8');
}
if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($_POST['a'], $_POST['b'])) {
    http_response_code(400);
    exit('Faltan números.');
}
foreach (['a', 'b'] as $k) if (!ctype_digit((string)$_POST[$k]) || (int)$_POST[$k] < 1) {
    http_response_code(400);
    exit('Los dos valores deben ser enteros positivos.');
}
$a = (int)$_POST['a'];
$b = (int)$_POST['b'];
$ops = $_POST['operaciones'] ?? [];
if (!is_array($ops) || !$ops || array_diff($ops, ['division', 'mcd'])) {
    http_response_code(400);
    exit('Selecciona una operación válida.');
}
$c = intdiv($a, $b);
$r = $a % $b;
$x = $a;
$y = $b;
while ($y !== 0) {
    $t = $x % $y;
    $x = $y;
    $y = $t;
}
$gcd = $x;
?>
<!doctype html>
<html lang="es">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Resultado · Ejercicio 17</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">
    <main class="container py-5">
        <div class="card mx-auto" style="max-width:38rem">
            <div class="card-body">
                <h1 class="h3">Resultados</h1><?php if (in_array('division', $ops, true)): ?><p><?= $a ?> ÷ <?= $b ?>: cociente <strong><?= $c ?></strong>, resto <strong><?= $r ?></strong>.</p><?php endif ?><?php if (in_array('mcd', $ops, true)): ?><p>MCD de <?= $a ?> y <?= $b ?>: <strong><?= $gcd ?></strong>.</p><?php endif ?><a class="btn btn-outline-primary" href="ejercicio17.php">Volver</a>
            </div>
        </div>
    </main>
</body>

</html>