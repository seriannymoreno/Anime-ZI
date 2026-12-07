<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Carrito de Compras</title>
    <link rel="stylesheet" href="../css/ver_carrito.css">
</head>
<body>
    <!-- Botón para volver -->
    <div>
        <a href="../paginas_php/product.php" class="btn-volver">Volver</a>
    </div>

    <?php
    session_start();

    // Verificar si hay productos en el carrito
    if (!isset($_SESSION['carrito']) || empty($_SESSION['carrito'])) {
        echo "<div class='carrito-vacio'><p>El carrito está vacío</p></div>";
    } else {
        // Mostrar los productos en el carrito
        echo "<h2>Carrito de Compras</h2>";
        echo "<table>";
        echo "<tr><th>Producto</th><th>Precio</th><th>Cantidad</th><th>Total</th><th>Acciones</th></tr>";

        $total_carrito = 0;

        foreach ($_SESSION['carrito'] as $producto) {
            $nombre = $producto['nombre'];
            $precio = $producto['precio'];
            $cantidad = $producto['cantidad'];
            $total_producto = $precio * $cantidad;

            $total_carrito += $total_producto;

            echo "<tr>";
            echo "<td>" . htmlspecialchars($nombre) . "</td>";
            echo "<td>$" . number_format($precio, 3) . "</td>";
            echo "<td>" . $cantidad . "</td>";
            echo "<td>$" . number_format($total_producto, 3) . "</td>";
            echo "<td>";
            echo "<form method='POST' action='../carrito/actualizar_carrito.php'>";
            echo "<input type='hidden' name='producto_id' value='" . htmlspecialchars($producto['producto_id']) . "'>"; // Cambiar a 'producto_id'
            echo "<button type='submit' name='eliminar' class='btn-eliminar'>Eliminar</button>";
            echo "</form>";
            echo "</td>";
            echo "</tr>";
        }

        echo "<tr><td colspan='3'>Total</td><td>$" . number_format($total_carrito, 3) . "</td></tr>";
        echo "</table>";

        echo "<a href='../carrito/procesar_compra.php' class='btncomprar'>Proceder a la compra</a>";
    }
    ?>

</body>
</html>



