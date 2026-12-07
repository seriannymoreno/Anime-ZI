<?php
session_start();

// Verificar si el carrito existe y si se han enviado los datos necesarios
if (isset($_SESSION['cart']) && isset($_POST['index']) && isset($_POST['cantidad'])) {
    $index = (int)$_POST['index']; // Índice del producto a actualizar
    $cantidad = (int)$_POST['cantidad'];

    // Comprobar si el índice es válido y la cantidad es mayor que cero
    if (isset($_SESSION['cart'][$index]) && $cantidad > 0) {
        $_SESSION['cart'][$index]['cantidad'] = $cantidad; // Actualizar la cantidad
    } elseif ($cantidad <= 0) {
        // Si la cantidad es cero o negativa, eliminar el producto del carrito
        unset($_SESSION['cart'][$index]);
        $_SESSION['cart'] = array_values($_SESSION['cart']); 
    }

    // Redirigir de vuelta al carrito
    header('Location: ../carrito_galeria/cart.php');
    exit();
} else {
    // Si no hay carrito o datos no válidos, redirigir a la página principal o mostrar un error
    header('Location: ../carrito_galeria/cart.php');
    exit();
}
