<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ejercicio 1</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>
    <h1>C:\xampp\htdocs\Ejercicios_PHP\examen\ejercicio1</h1>
    <h2>Izan Rico Blanco</h2>
    <h2 class="titulo_ejercicios">Ejercicio 1</h2>
    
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
    ; ?>

        <table>
            <tr>
                <th>Nombre</th>
                <th>Precio</th>
                <th>Stock</th>
                <th>Valor total</th>
            </tr>
            <?php for($i = 0; $i < $precios; $i++) { ?>
                <tr>
                    <td>$precios[$i]</td>
                    <td></td>
                    <td></td>
                    <td></td>
                </tr>
            <?php } ?>
        </table>

        
    
    
</body>
</html>
