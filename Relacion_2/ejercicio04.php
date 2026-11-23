<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ejercicio 4</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

    <header class="bg-dark text-white py-4">
        <div class="container">
            <h1 class="mb-0">Ejercicio 4</h1>
            <p class="mb-0 text-secondary">Días de la semana</p>
        </div>
    </header>

    <main class="container mt-4">

        <?php
        const dias = ["Lunes", "Martes", "Miércoles", "Jueves", "Viernes", "Sábado", "Domingo"];

        printf("El primer día de la semana es: %s.<br><br>", dias[0]);

        print("Los días de la semana son: ");

        // Por cada elemento de dias, guarda su índice en $indice y su valor en $dia.
        foreach (dias as $indice => $dia) {
            if ($indice == count(dias) - 1) {
                echo $dia . ".";
            } else {
                echo $dia . ", ";
            }
        }
        ?>

        <h2 class="mt-4 mb-3">Lista de días</h2>

        <ol class="list-group list-group-numbered shadow-sm">
            <?php foreach (dias as $dia) { ?>
                <li class="list-group-item"><?= $dia ?></li>
            <?php } ?>
        </ol>

    </main>

    <footer class="bg-dark text-white text-center py-3 mt-5">
        <p class="mb-0">Prácticas de programación PHP | Bootstrap 5</p>
    </footer>

</body>

</html>