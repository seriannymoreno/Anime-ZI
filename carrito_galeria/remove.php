<?php
session_start();

// Check if the cart exists
if (isset($_SESSION['cart']) && isset($_POST['index'])) {
    $index = (int)$_POST['index'];

    // Remove the item if the index is valid
    if (isset($_SESSION['cart'][$index])) {
        unset($_SESSION['cart'][$index]); // Remove the product
        $_SESSION['cart'] = array_values($_SESSION['cart']); 
    }

    // Redirect back to the cart
    header('Location: ../carrito_galeria/cart.php');
    exit();
}

