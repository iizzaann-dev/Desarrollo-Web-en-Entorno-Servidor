<!doctype html>
<html lang="es">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Ejercicio 17 · División y MCD</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">
    <main class="container py-5">
        <section class="card mx-auto" style="max-width:38rem">
            <div class="card-body">
                <h1 class="h3">División entera y MCD</h1>
                <form action="ejercicio17_procesar.php" method="post">
                    <div class="mb-3"><label class="form-label" for="a">Primer entero positivo</label><input class="form-control" id="a" name="a" type="number" min="1" step="1" required></div>
                    <div class="mb-3"><label class="form-label" for="b">Segundo entero positivo</label><input class="form-control" id="b" name="b" type="number" min="1" step="1" required></div>
                    <fieldset class="mb-3">
                        <legend class="h6">Operaciones (elige al menos una)</legend>
                        <div class="form-check"><input class="form-check-input" id="division" name="operaciones[]" value="division" type="checkbox"><label class="form-check-label" for="division">Cociente y resto de la división entera</label></div>
                        <div class="form-check"><input class="form-check-input" id="mcd" name="operaciones[]" value="mcd" type="checkbox"><label class="form-check-label" for="mcd">Máximo común divisor</label></div>
                    </fieldset><button class="btn btn-primary w-100">Calcular</button>
                </form>
                <script>
                    document.querySelector('form').addEventListener('submit', e => {
                        if (!document.querySelector('[name="operaciones[]"]:checked')) {
                            e.preventDefault();
                            alert('Selecciona al menos una operación.')
                        }
                    });
                </script>
            </div>
        </section>
    </main>
</body>

</html>