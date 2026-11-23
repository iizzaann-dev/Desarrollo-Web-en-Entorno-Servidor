<?php
function h($v)
{
    return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8');
}
$resultado = null;
$error = '';
$a = '';
$b = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $a = trim($_POST['a'] ?? '');
    $b = trim($_POST['b'] ?? '');
    if (!ctype_digit($a) || !ctype_digit($b) || (int)$a < 1 || (int)$b < 1) {
        $error = 'Introduce dos enteros positivos.';
    } else {
        $x = (int)$a;
        $y = (int)$b;
        $originalA = $x;
        $originalB = $y;
        while ($y !== 0) {
            $r = $x % $y;
            $x = $y;
            $y = $r;
        }
        $resultado = ($originalA * $originalB) / $x;
    }
}
?>
<!doctype html>
<html lang="es">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Ejercicio 18 · Mínimo común múltiplo</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">
    <main class="container py-5">
        <section class="card mx-auto shadow-sm" style="max-width:38rem">
            <div class="card-body">
                <h1 class="h3">Mínimo común múltiplo</h1>
                <form method="post">
                    <div class="mb-3"><label class="form-label" for="a">Primer entero positivo</label><input class="form-control" id="a" name="a" type="number" min="1" step="1" value="<?= h($a) ?>" required></div>
                    <div class="mb-3"><label class="form-label" for="b">Segundo entero positivo</label><input class="form-control" id="b" name="b" type="number" min="1" step="1" value="<?= h($b) ?>" required></div><button class="btn btn-primary w-100">Calcular MCM</button>
                </form><?php if ($error): ?><div class="alert alert-danger mt-3"><?= h($error) ?></div><?php elseif ($resultado !== null): ?><div class="alert alert-success mt-3">MCM de <?= h($a) ?> y <?= h($b) ?>: <strong><?= h($resultado) ?></strong></div><?php endif ?>
            </div>
        </section>
    </main>
</body>

</html>