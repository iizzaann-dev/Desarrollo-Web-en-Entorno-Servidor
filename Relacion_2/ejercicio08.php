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

    <header class="bg-dark text-white py-4 shadow-sm">
        <div class="container">
            <h1 class="text-success mb-1">Relación 1</h1>
            <p class="text-secondary mb-1">Izan Rico Blanco</p>
            <h2 class="h5 mb-0">Ejercicio 01 | Calculadora</h2>
        </div>
    </header>

    <main class="container py-5">

        <div class="row justify-content-center">
            <div class="col-12 col-md-8 col-lg-6">

                <section class="card border-0 shadow">

                    <div class="card-header bg-success text-white py-3">
                        <h3 class="h5 mb-0">Calculadora básica</h3>
                    </div>

                    <div class="card-body p-4">

                        <p class="text-secondary mb-4">
                            Introduce dos números y selecciona la operación que deseas realizar.
                        </p>

                        <form method="POST" action="">

                            <div class="mb-3">
                                <label for="numero1" class="form-label fw-semibold">Primer número</label>
                                <input type="number" class="form-control form-control-lg"
                                    name="numero1" id="numero1" step="any"
                                    placeholder="Introduce el primer número" required>
                            </div>

                            <div class="mb-3">
                                <label for="numero2" class="form-label fw-semibold">Segundo número</label>
                                <input type="number" class="form-control form-control-lg"
                                    name="numero2" id="numero2" step="any"
                                    placeholder="Introduce el segundo número" required>
                            </div>

                            <div class="mb-4">
                                <label for="operacion" class="form-label fw-semibold">Operación matemática</label>

                                <select class="form-select form-select-lg" name="operacion" id="operacion" required>
                                    <option value="" selected disabled>Selecciona operación</option>
                                    <option value="sumar">Suma (+)</option>
                                    <option value="restar">Resta (-)</option>
                                    <option value="multiplicacion">Multiplicación (×)</option>
                                    <option value="division">División (÷)</option>
                                </select>
                            </div>

                            <button type="submit" class="btn btn-success btn-lg w-100" name="calcular">
                                Calcular resultado
                            </button>

                        </form>

                        <?php
                        if (isset($_POST["calcular"])) {
                            $num1 = (float) $_POST["numero1"];
                            $num2 = (float) $_POST["numero2"];
                            $operacion = $_POST["operacion"] ?? "";
                            $operacionesPermitidas = ["sumar", "restar", "multiplicacion", "division"];
                            $resultado = null;

                            if (!in_array($operacion, $operacionesPermitidas, true)) {
                                $resultado = "Selecciona una operación válida.";
                            } else switch ($operacion) {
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

                            echo '<div class="alert alert-success mt-4 mb-0 text-center" role="status">';
                            echo '<h4 class="alert-heading">Resultado</h4>';
                            echo '<h2 class="mb-0">' . htmlspecialchars((string)$resultado) . '</h2>';
                            echo '</div>';
                        }
                        ?>

                    </div>

                    <div class="card-footer bg-white text-center text-secondary py-3">
                        <small>Calculadora realizada con PHP y Bootstrap 5</small>
                    </div>

                </section>

            </div>
        </div>

    </main>

    <footer class="bg-dark text-white text-center py-3 mt-4">
        <p class="mb-0">Prácticas de programación PHP | Bootstrap 5</p>
    </footer>

</body>

</html>