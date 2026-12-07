<?php
session_start();

// Verificar si se está enviando una solicitud POST para agregar un producto al carrito
if (isset($_POST['agregar_carrito']) || isset($_POST['producto_id'])) {
    // Obtener la información del producto desde el formulario
    $producto_id = isset($_POST['producto_id']) ? $_POST['producto_id'] : '';
    $nombre = isset($_POST['nombre']) ? $_POST['nombre'] : '';
    $precio = isset($_POST['precio']) ? $_POST['precio'] : 0;

    // Inicializar el carrito si no existe
    if (!isset($_SESSION['carrito'])) {
        $_SESSION['carrito'] = [];
    }

    // Verificar si el producto ya está en el carrito
    $producto_encontrado = false;
    foreach ($_SESSION['carrito'] as &$producto) {
        if ($producto['producto_id'] == $producto_id) {  // Usar 'producto_id'
            // Si ya está en el carrito, aumentar la cantidad
            $producto['cantidad']++;
            $producto_encontrado = true;
            break;
        }
    }
    unset($producto);

    // Si el producto no está en el carrito, agregarlo
    if (!$producto_encontrado) {
        $_SESSION['carrito'][] = [
            'producto_id' => $producto_id,  // Asegúrate de usar 'producto_id'
            'nombre' => $nombre,
            'precio' => $precio,
            'cantidad' => 1
        ];
    }

    $total_productos = 0;
    foreach ($_SESSION['carrito'] as $p) {
        $total_productos += $p['cantidad'];
    }

    $isAjax = (!empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest')
        || (isset($_SERVER['HTTP_ACCEPT']) && strpos($_SERVER['HTTP_ACCEPT'], 'application/json') !== false);
    if ($isAjax) {
        header('Content-Type: application/json');
        echo json_encode(['ok' => true, 'total_productos' => $total_productos]);
        exit();
    }

    // Redirigir de vuelta a la página de productos o carrito
    header('Location: ../paginas_php/product.php');
    exit();
}
?>




