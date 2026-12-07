<?php
session_start();

// Initialize the cart session variable if it doesn't exist
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// Handle adding a product to the cart
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id_producto2'])) {
    $producto = [
        'id' => $_POST['id_producto2'],
        'nombre' => $_POST['nombre'],
        'precio' => (float)$_POST['precio'], 
        'imagen' => $_POST['imagen'],
        'cantidad' => 1 
    ];

    // Check if the product is already in the cart
    $found = false;
    foreach ($_SESSION['cart'] as &$item) {
        if ($item['id'] === $producto['id']) {
            $item['cantidad']++;
            $found = true;
            break;
        }
    }
    unset($item);

    // If the product is not found, add it
    if (!$found) {
        $_SESSION['cart'][] = $producto; // Agregar el producto al carrito
    }

    // Return a response (optional)
    echo json_encode(['status' => 'success', 'message' => 'Producto agregado al carrito']);
    exit();
}
