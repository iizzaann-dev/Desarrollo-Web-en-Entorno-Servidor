<?php function h($v)
{
    return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8');
} ?>
<!doctype html>
<html lang="es">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Ejercicio 20 · Conversor</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">
    <main class="container py-5">
        <section class="card mx-auto" style="max-width:36rem">
            <div class="card-body">
                <h1 class="h3">Conversor de bases</h1>
                <form method="post">
                    <div class="mb-3"><label class="form-label" for="numero">Número decimal no negativo</label><input class="form-control" id="numero" name="numero" type="number" min="0" step="1" required></div>
                    <div class="mb-3"><label class="form-label" for="base">Convertir a</label><select class="form-select" id="base" name="base" required>
                            <option value="0" selected disabled>Selecciona operación</option>
                            <option value="2">Binario</option>
                            <option value="8">Octal</option>
                            <option value="16">Hexadecimal</option>
                        </select></div><button class="btn btn-primary w-100">Convertir</button>
                </form><?php if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                            $raw = $_POST['numero'] ?? '';
                            $base = $_POST['base'] ?? '';
                            $allowed = ['2', '8', '16'];
                            $ok = ctype_digit((string)$raw) && in_array((string)$base, $allowed, true);
                            if (!$ok) {
                                $error = 'Selecciona una base permitida y escribe un entero decimal no negativo.';
                            } else {
                                $out = match ((string)$base) {
                                    '2' => decbin((int)$raw),
                                    '8' => decoct((int)$raw),
                                    '16' => strtoupper(dechex((int)$raw))
                                };
                                $names = ['2' => 'binario', '8' => 'octal', '16' => 'hexadecimal'];
                            }
                        } ?>
                <?php if (isset($error)): ?>
                    <div class="alert alert-danger mt-3">
                        <?= h($error) ?>
                    </div><?php elseif (isset($out)): ?>
                    <div class="alert alert-success mt-3">
                        <?= h($raw) ?> en <?= $names[$base] ?>: <strong><?= h($out) ?>
                        </strong>
                    </div>
                <?php endif ?>
            </div>
        </section>
    </main>
</body>

</html>