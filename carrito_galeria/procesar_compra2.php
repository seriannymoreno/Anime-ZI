<?php
session_start();

// Check if there are items in the cart
if (empty($_SESSION['cart'])) {
    echo "<h1>No hay productos en el carrito.</h1>";
    exit();
}

// Total calculation
$total = 0;
foreach ($_SESSION['cart'] as $item) {
    $total += $item['precio'] * $item['cantidad'];
}

// Check if the form is submitted
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!isset($_SESSION['u_id'])) {
        echo "<!DOCTYPE html><html lang='es'><head><meta charset='UTF-8'><link rel='stylesheet' href='../css/procesar_compra.css'></head><body>";
        echo "<div class='container'><h1>Inicia sesión</h1><p>Debes iniciar sesión para completar la compra.</p>";
        echo "<p><a href='../paginas/registro.html'>Ir a iniciar sesión</a></p></div></body></html>";
        exit();
    }
    $codigo_descuento = !empty($_POST['codigo_descuento']) ? $_POST['codigo_descuento'] : '';
    $direccion = $_POST['direccion'];
    $id_usuario = $_SESSION['u_id'];

    // Database connection
    include_once("../php/conex.php");

    $sql = "INSERT INTO galeria_pedido (id_usuario, total, descuento, direccion) VALUES (?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    if (!$stmt) {
        die("Error en la preparación de la consulta: " . $conn->error);
    }

    // Bind parameters and execute
    $stmt->bind_param("idss", $id_usuario, $total, $codigo_descuento, $direccion);
    if (!$stmt->execute()) {
        die("Error al insertar en galeria_pedido: " . $stmt->error);
    }
    $id_pedido = $stmt->insert_id; 

    // Insert order details into galeria_detalles_pedidos table
    foreach ($_SESSION['cart'] as $item) {
        // Prepare the SQL statement
        $sql = "INSERT INTO galeria_detalles_pedidos (id_pedido, id_producto, precio, cantidad) VALUES (?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);
        
        // Check for preparation error
        if (!$stmt) {
            die("Error en la preparación de la consulta: " . $conn->error);
        }

        // Ensure the item variables are of the correct type
        $id_producto = (int)$item['id'];
        $precio = (float)$item['precio'];
        $cantidad = (int)$item['cantidad'];

        // Bind parameters
        $stmt->bind_param("iidi", $id_pedido, $id_producto, $precio, $cantidad);
        
        // Execute the statement
        if (!$stmt->execute()) {
            die("Error al insertar en galeria_detalles_pedidos: " . $stmt->error);
        }
    }

    // Clear the cart after processing
    unset($_SESSION['cart']);

    // Redirect to a thank you page
    header("Location: ../carrito_galeria/compra_exitosa.php?total=" . urlencode($total));
    exit();
}
?>


<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Procesar Compra</title>
    <link rel="stylesheet" href="../css/procesar_compra.css">
</head>
<body>
    <div class="container">
        <h1>Completa tu compra</h1>
        <form method="POST" action="">
            <label for="codigo_descuento">Código de Descuento:</label>
            <input type="text" id="codigo_descuento" name="codigo_descuento">
            <br>
            <label for="direccion">Dirección:</label>
            <input type="text" id="direccion" name="direccion" required>
            <br>
            <button type="submit">Confirmar Compra</button>
        </form>
    </div>
</body>
</html>




