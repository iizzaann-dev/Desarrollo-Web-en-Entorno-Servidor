<?php
function h($v)
{
    return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8');
}
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit('Método no permitido.');
}
$raw = str_replace(',', '.', trim($_POST['nota'] ?? ''));
if ($raw === '' || !is_numeric($raw) || (float)$raw < 0 || (float)$raw > 10) {
    http_response_code(400);
    exit('Nota no válida.');
}
$nota = (float)$raw;
$clasificacion = match ((int)$nota) {
    0, 1, 2, 3, 4 => 'Suspenso',
    5 => 'Suficiente',
    6 => 'Bien',
    7, 8 => 'Notable',
    9, 10 => 'Sobresaliente',
    default => $nota < 5 ? 'Suspenso' : ($nota < 6 ? 'Suficiente' : ($nota < 7 ? 'Bien' : ($nota < 9 ? 'Notable' : 'Sobresaliente')))
};
$porcentaje = $nota * 10;
$color = $nota < 5 ? 'bg-danger' : ($nota < 7 ? 'bg-warning' : ($nota < 9 ? 'bg-info' : 'bg-success'));
?>
<!doctype html>
<html lang="es">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Resultado · Ejercicio 14</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">
    <main class="container py-5">
        <section class="card mx-auto shadow-sm" style="max-width:40rem">
            <div class="card-body">
                <h1 class="h3">Resultado</h1>
                <p>Nota: <strong><?= h($raw) ?></strong> · <?= h($clasificacion) ?></p>
                <div class="progress" role="progressbar" aria-label="Nota sobre diez" aria-valuenow="<?= h($porcentaje) ?>" aria-valuemin="0" aria-valuemax="100">
                    <div class="progress-bar <?= $color ?>" style="width: <?= $porcentaje ?>%"> <?= h($porcentaje) ?>%</div>
                </div><a class="btn btn-outline-primary mt-4" href="ejercicio14.php">Volver</a>
            </div>
        </section>
    </main>
</body>

</html>