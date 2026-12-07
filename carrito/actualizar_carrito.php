<?php
session_start(); // Iniciar sesión

// Verificar si se ha solicitado eliminar un producto del carrito
if (isset($_POST['eliminar'])) {
    $producto_id  = $_POST['producto_id']; 

    // Recorrer el carrito y buscar el producto por su 'producto_id'
    foreach ($_SESSION['carrito'] as $indice => $producto) {
        if ($producto['producto_id'] ==  $producto_id ) { 
            // Eliminar el producto del carrito
            unset($_SESSION['carrito'][$indice]);
            break; 
        }
    }

    // Reindexar el carrito para evitar huecos
    $_SESSION['carrito'] = array_values($_SESSION['carrito']);

    // Redirigir de nuevo al carrito
    header('Location: ../carrito/ver_carrito.php');
    exit();
}
?>

