<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ejercicio 6</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

    <header class="bg-dark text-white py-4">
        <div class="container">
            <h1 class="mb-0">Ejercicio 6</h1>
            <p class="mb-0 text-secondary">Listado de personas</p>
        </div>
    </header>

    <main class="container mt-4">

        <?php
        const personas = [
            [
                "nombre" => "Carlos",
                "apellido" => "García López",
                "correo" => "carlos@gmail.com",
                "telefono" => "612345678",
                "edad" => 25
            ],
            [
                "nombre" => "Lucía",
                "apellido" => "Martínez Ruiz",
                "correo" => "lucia@gmail.com",
                "telefono" => "623456789",
                "edad" => 22
            ],
            [
                "nombre" => "David",
                "apellido" => "Fernández Sánchez",
                "correo" => "david@gmail.com",
                "telefono" => "634567890",
                "edad" => 30
            ],
            [
                "nombre" => "María",
                "apellido" => "López Romero",
                "correo" => "maria@gmail.com",
                "telefono" => "645678901",
                "edad" => 27
            ],
            [
                "nombre" => "Pablo",
                "apellido" => "Sánchez Moreno",
                "correo" => "pablo@gmail.com",
                "telefono" => "656789012",
                "edad" => 24
            ]
        ];
        ?>

        <div class="card shadow-sm mb-4">
            <div class="card-body">
                <h2 class="card-title">Personas registradas</h2>
                <p class="card-text text-secondary">
                    Listado de personas con sus datos personales y de contacto.
                </p>
                <span class="badge text-bg-primary">
                    Total de personas: <?= count(personas) ?>
                </span>
            </div>
        </div>

        <div class="table-responsive shadow-sm">
            <table class="table table-striped table-hover table-bordered align-middle mb-0">

                <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th>Nombre</th>
                        <th>Apellido</th>
                        <th>Correo electrónico</th>
                        <th>Teléfono</th>
                        <th>Edad</th>
                    </tr>
                </thead>

                <tbody>
                    <?php
                    foreach (personas as $indice => $persona) { ?>
                        <tr>
                            <td><?= $indice + 1 ?></td>
                            <td><?= $persona["nombre"] ?></td>
                            <td><?= $persona["apellido"] ?></td>
                            <td><?= $persona["correo"] ?></td>
                            <td><?= $persona["telefono"] ?></td>
                            <td><?= $persona["edad"] ?> años</td>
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