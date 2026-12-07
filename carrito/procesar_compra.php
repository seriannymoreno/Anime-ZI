<?php
session_start();
include '../php/conex.php';

// Verificar si hay productos en el carrito
if (!isset($_SESSION['carrito']) || empty($_SESSION['carrito'])) {
    echo "<!DOCTYPE html><html lang='es'><head><meta charset='UTF-8'><link rel='stylesheet' href='../css/p_compra.css'></head><body>";
    echo "<p style='color:#fff;text-align:center;margin-top:40px;font-size:18px;'>No hay productos en tu carrito.</p>";
    echo "<p style='text-align:center;'><a class='btn2' href='../paginas_php/product.php'>Ir a productos</a></p>";
    echo "</body></html>";
    exit();
}


// Verificar si se ha enviado el formulario
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (!isset($_SESSION['u_id'])) {
        echo "<!DOCTYPE html><html lang='es'><head><meta charset='UTF-8'><link rel='stylesheet' href='../css/p_compra.css'></head><body>";
        echo "<p style='color:#fff;text-align:center;margin-top:40px;font-size:18px;'>Debes iniciar sesión para completar la compra.</p>";
        echo "<p style='text-align:center;'><a class='btn2' href='../paginas/registro.html'>Ir a iniciar sesión</a></p>";
        echo "</body></html>";
        exit();
    }
    $direccion = $_POST['direccion'];
    $codigo_descuento = !empty($_POST['codigo_descuento']) ? $_POST['codigo_descuento'] : '';

    // Comprobar la conexión
    if ($conn->connect_error) {
        die("Error de conexión: " . $conn->connect_error);
    }

    // Obtener el ID del usuario de la sesión
    $usuario_id = $_SESSION['u_id'];

    // Insertar el pedido en la tabla de pedidos, incluyendo el ID del usuario
    $sql = "INSERT INTO pedido (usuario_id, direccion, codigo_descuento) VALUES (?, ?, ?)";
    $stmt = $conn->prepare($sql);

    // Verificar si la consulta se preparó correctamente
    if (!$stmt) {
        die("Error al preparar la consulta: " . $conn->error);
    }
    $stmt->bind_param("iss", $usuario_id, $direccion, $codigo_descuento);

    if ($stmt->execute()) {
        // Obtener el ID del pedido recién creado
        $pedido_id = $stmt->insert_id;

        // Insertar detalles del pedido en la tabla de detalles_pedido
        foreach ($_SESSION['carrito'] as $producto) {
            $producto_id  = $producto['producto_id']; 
            $nombre_producto = $producto['nombre'];
            $precio = $producto['precio'];
            $cantidad = $producto['cantidad'];

            $sql_detalle = "INSERT INTO detalles_pedidos (pedido_id, producto_id, nombre_producto, precio, cantidad) VALUES (?, ?, ?, ?, ?)";
            $stmt_detalle = $conn->prepare($sql_detalle);

            // Verificar si la consulta de detalles se preparó correctamente
            if (!$stmt_detalle) {
                die("Error al preparar la consulta de detalles: " . $conn->error);
            }

            // Vincular los parámetros
            $stmt_detalle->bind_param("iissi", $pedido_id, $producto_id, $nombre_producto, $precio, $cantidad);
            
            // Ejecutar la declaración
            if (!$stmt_detalle->execute()) {
                echo "Error al insertar detalle del pedido: " . $stmt_detalle->error; // Mensaje de error
            }

            $stmt_detalle->close(); // Cerrar la declaración
        }

        // Limpiar el carrito después de procesar la compra
        unset($_SESSION['carrito']);

        // Redirigir a la página de confirmación
        header('Location: ../carrito/confirmacion.php?id_pedido=' . $pedido_id);
        exit();
    } else {
        echo "Error al procesar el pedido: " . $stmt->error;
    }

    $stmt->close(); // Cerrar la declaración
}

$conn->close(); // Cerrar la conexión

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Procesar Compra</title>
    <link rel="stylesheet" href="../css/p_compra.css">
</head>
<body>

<!-- Botón Volver -->
<a href="../carrito/ver_carrito.php" class="btn2">Volver al Carrito</a> 

<form action="../carrito/procesar_compra.php" method="post">
    <label>Dirección:</label>
    <input type="text" name="direccion" required>

    <label>Código de Descuento:</label>
    <input type="text" name="codigo_descuento" maxlength="50"> 

    <button type="submit" class="btn1">Comprar</button>
</form>

</body>
</html>


