<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ejercicio 01</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</head>

<body class="bg-light">
    <header class="container py-4">
        <h1 class="text-success">Relación 1</h1>
        <h2 class="h5">Izan Rico Blanco</h2>
        <h2 class="h4 titulo_ejercicios">Ejercicio 01</h2>
    </header>

    <main class="container pb-5">
        <div class="row justify-content-center">
            <div class="col-12 col-md-8 col-lg-6">
                <section class="card shadow-sm">
                    <div class="card-body p-4">
                        <h3 class="card-title mb-4">Calculadora</h3>

                        <form method="POST" action="">
                            <div class="mb-3">
                                <label for="numero1" class="form-label">Primer número</label>
                                <input type="number" class="form-control" name="numero1" id="numero1" step="any" required>
                            </div>

                            <div class="mb-3">
                                <label for="numero2" class="form-label">Segundo número</label>
                                <input type="number" class="form-control" name="numero2" id="numero2" step="any" required>
                            </div>

                            <div class="mb-4">
                                <label for="operacion" class="form-label">Operación</label>
                                <select class="form-select" name="operacion" id="operacion" required>
                                    <option value="sumar">Suma (+)</option>
                                    <option value="restar">Resta (-)</option>
                                    <option value="multiplicacion">Multiplicación (×)</option>
                                    <option value="division">División (÷)</option>
                                </select>
                            </div>

                            <button type="submit" class="btn btn-success w-100" name="calcular">
                                Calcular
                            </button>
                        </form>

                        <?php
                        if (isset($_POST["calcular"])) {
                            $num1 = (float) $_POST["numero1"];
                            $num2 = (float) $_POST["numero2"];
                            $operacion = $_POST["operacion"];
                            $resultado = 0;

                            switch ($operacion) {
                                case "sumar":
                                    $resultado = $num1 + $num2;
                                    break;
                                case "restar":
                                    $resultado = $num1 - $num2;
                                    break;
                                case "multiplicacion":
                                    $resultado = $num1 * $num2;
                                    break;
                                case "division":
                                    if ($num2 == 0) {
                                        $resultado = "No se puede dividir entre cero.";
                                    } else {
                                        $resultado = $num1 / $num2;
                                    }
                                    break;
                            }

                            echo '<div class="alert alert-success mt-4 mb-0" role="status">';
                            echo 'Resultado: <strong>' . htmlspecialchars((string)$resultado) . '</strong>';
                            echo '</div>';
                        }
                        ?>
                    </div>
                </section>
            </div>
        </div>
    </main>
</body>

</html>