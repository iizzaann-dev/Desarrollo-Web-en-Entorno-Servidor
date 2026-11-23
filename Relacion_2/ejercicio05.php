<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ejercicio 5</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

    <header class="bg-dark text-white py-4">
        <div class="container">
            <h1 class="mb-0">Ejercicio 5</h1>
            <p class="mb-0 text-secondary">Temperaturas máximas de la semana</p>
        </div>
    </header>

    <main class="container mt-4">

        <div class="card shadow-sm mb-4">
            <div class="card-body">

                <?php
                const dias = [
                    "Lunes" => 30,
                    "Martes" => 25,
                    "Miércoles" => 28,
                    "Jueves" => 32,
                    "Viernes" => 29,
                    "Sábado" => 31,
                    "Domingo" => 27
                ];

                print("La temperatura máxima del primer día de la semana es: " . dias["Lunes"] . "ºC." . "<br><br>");

                foreach (dias as $dia => $temperatura) {
                    echo "La temperatura máxima del día " . $dia . " es: " . $temperatura . "ºC.<br>";
                }
                ?>

            </div>
        </div>

        <h2 class="mb-3">Lista de temperaturas</h2>

        <ol class="list-group list-group-numbered shadow-sm mb-4">
            <?php
            foreach (dias as $dia => $temperatura) { ?>
                <li class="list-group-item">
                    <?php printf("El %s la temperatura máxima fue %dºC.", $dia, $temperatura); ?>
                </li>
            <?php } ?>
        </ol>

        <h2 class="mb-3">Tabla de temperaturas</h2>

        <div class="table-responsive shadow-sm">
            <table class="table table-striped table-hover table-bordered mb-0">
                <thead class="table-dark">
                    <tr>
                        <th>Día</th>
                        <th>Temperatura Máxima</th>
                    </tr>
                </thead>

                <tbody>
                    <?php
                    foreach (dias as $dia => $temperatura) { ?>
                        <tr>
                            <?php printf("<td>%s</td><td>%d ºC</td>", $dia, $temperatura); ?>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>

    </main>

    <footer class="bg-dark text-white text-center py-3 mt-5">
        <p class="mb-0">Prácticas de programación PHP | Bootstrap 5</p>
    </footer>

</body>

</html>