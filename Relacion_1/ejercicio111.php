
<?php

$precios = [
    'Procesador' => 240.50,
    'Placa Base' => 135.00,
    'Memoria RAM' => 85.90,
    'Tarjeta Gráfica' => 450.00,
    'Disco SSD' => 75.00
];

$stock = [
    'Procesador' => 4,
    'Placa Base' => 0,
    'Memoria RAM' => 12,
    'Tarjeta Gráfica' => 2,
    'Disco SSD' => 9
];

$totalAlmacen = 0;

?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Inventario</title>
</head>
<body>

<h1>Inventario de la tienda</h1>

<table border="1" cellpadding="10">
    <tr>
        <th>Componente</th>
        <th>Precio</th>
        <th>Stock</th>
        <th>Valor total</th>
    </tr>

    <?php foreach ($precios as $componente => $precio): ?>

        <?php
        $unidades = $stock[$componente];
        $valor = $precio * $unidades;
        $totalAlmacen += $valor;
        ?>

        <tr>
            <td><?= htmlspecialchars($componente) ?></td>

            <td><?= number_format($precio, 2) ?> €</td>

            <td>
                <?php
                if ($unidades == 0) {
                    echo '<span style="color:red;">Sin existencias</span>';
                } else {
                    echo $unidades;
                }
                ?>
            </td>

            <td><?= number_format($valor, 2) ?> €</td>
        </tr>

    <?php endforeach; ?>

    <tr>
        <th colspan="3">TOTAL DEL ALMACÉN</th>
        <th><?= number_format($totalAlmacen, 2) ?> €</th>
    </tr>

</table>

<h1>Sorteo de lotes promocionales</h1>

<?php

// Memoria RAM aparece tres veces
// Los demás componentes aparecen una vez.

$componentes = [
    'Procesador',
    'Placa Base',
    'Memoria RAM',
    'Memoria RAM',
    'Memoria RAM',
    'Tarjeta Gráfica',
    'Disco SSD'
];

for ($i = 1; $i <= 3; $i++) {

    $posicion = array_rand($componentes);

    $ganador = $componentes[$posicion];

    echo "<p>Lote $i: " .
         htmlspecialchars($ganador) .
         "</p>";
}

?>

</body>
</html>
