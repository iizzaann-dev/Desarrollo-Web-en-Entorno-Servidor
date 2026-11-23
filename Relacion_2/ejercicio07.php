<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ejercicio 7</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

    <header class="bg-dark text-white py-4">
        <div class="container">
            <h1 class="mb-0">Ejercicio 7</h1>
            <p class="mb-0 text-secondary">Formulario de introducción de números</p>
        </div>
    </header>

    <main class="container mt-5">

        <div class="row justify-content-center">
            <div class="col-md-6">

                <div class="card shadow-sm">
                    <div class="card-body p-4">

                        <h2 class="card-title mb-4">Introduce dos números</h2>

                        <form method="POST" action="">

                            <div class="mb-3">
                                <label for="numero1" class="form-label">Primer número</label>
                                <input type="number" class="form-control" id="numero1" name="numero1" required>
                            </div>

                            <div class="mb-3">
                                <label for="numero2" class="form-label">Segundo número</label>
                                <input type="number" class="form-control" id="numero2" name="numero2" required>
                            </div>

                            <button type="submit" class="btn btn-primary w-100">
                                Enviar números
                            </button>

                        </form>

                        <?php
                        if ($_SERVER["REQUEST_METHOD"] == "POST") {

                            $numero1 = $_POST["numero1"];
                            $numero2 = $_POST["numero2"];

                            echo '<div class="alert alert-success mt-4 mb-0">';
                            echo "Primer número: " . htmlspecialchars($numero1) . "<br>";
                            echo "Segundo número: " . htmlspecialchars($numero2);
                            echo '</div>';
                        }
                        ?>

                    </div>
                </div>

            </div>
        </div>

    </main>

    <footer class="bg-dark text-white text-center py-3 mt-5">
        <p class="mb-0">Prácticas de programación PHP | Bootstrap 5</p>
    </footer>

</body>

</html>