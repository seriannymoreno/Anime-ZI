<?php
session_start();

// Initialize the cart session variable if it doesn't exist
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// Calculate the total items in the cart
$cartCount = 0;
foreach ($_SESSION['cart'] as $item) {
    $cartCount += $item['cantidad']; 
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Carrito de Compras</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" integrity="sha512-z3gLpd7yknf1YoNbCzqRKc4qyor8gaKU1qmn+CShxbuBusANI9QpRohGBreCFkKxLhei6S9CQXFEbbKuqLg0DA==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="../css/carrito_galeria.css">
</head>
<body>
    <div class="container">
        <h1>Tu Carrito de Compras</h1>
        <div class="cart-items">
            <?php if (empty($_SESSION['cart'])): ?>
                <p>Tu carrito está vacío.</p>
            <?php else: ?>
                <table>
                    <thead>
                        <tr>
                            <th>Imagen</th>
                            <th>Producto</th>
                            <th>Precio</th>
                            <th>Cantidad</th>
                            <th>Total</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($_SESSION['cart'] as $index => $item): ?>
                            <tr>
                                <td>
                                    <img src="<?php echo htmlspecialchars($item['imagen']); ?>" alt="<?php echo htmlspecialchars($item['nombre']); ?>" style="max-width: 100px;">
                                </td>
                                <td><?php echo htmlspecialchars($item['nombre']); ?></td>
                                <td>$<?php echo number_format((float)$item['precio'], 3); ?></td>
                                <td>
                                    <form action="../carrito_galeria/actualizar.php" method="POST">
                                        <input type="hidden" name="index" value="<?php echo $index; ?>">
                                        <input type="number" name="cantidad" value="<?php echo $item['cantidad']; ?>" min="1">
                                        <button type="submit">Actualizar</button>
                                    </form>
                                </td>
                                <td>$<?php echo number_format((float)$item['precio'] * (int)$item['cantidad'], 3); ?></td>
                                <td>
                                    <form action="../carrito_galeria/remove.php" method="POST">
                                        <input type="hidden" name="index" value="<?php echo $index; ?>">
                                        <button type="submit">Eliminar</button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
                <div class="total">
                    <?php 
                    // Asegúrate de que cada precio y cantidad sean numéricos antes de calcular el total
                    $total = 0;
                    foreach ($_SESSION['cart'] as $item) {
                        if (isset($item['precio']) && is_numeric($item['precio']) && isset($item['cantidad']) && is_numeric($item['cantidad'])) {
                            $total += (float)$item['precio'] * (int)$item['cantidad'];
                        }
                    }
                    ?>
                    <h3>Total: $<?php echo number_format($total, 3); ?></h3>
                </div>
                <a href="../carrito_galeria/procesar_compra2.php"><button class="btn-proceder">Proceder a Pagar</button></a>
            <?php endif; ?>
        </div>
        <a href="../paginas_php/galeria_productos.php"><button class="volver-btn"><i class="fas fa-chevron-left"></i> Volver a la Tienda</button></a>
    </div>
</body>
</html>





