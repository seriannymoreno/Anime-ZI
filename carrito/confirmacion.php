<!DOCTYPE html>
<html>
<head>
    <link rel="stylesheet" href="../css/confirmar.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css" integrity="sha512-Kc323vGBEqzTmouAECnVceyQqyqdsSiqLQISBL29aUW4U/M7pSPA/gEUZQqv1cwx4OnYxTxve5UMg5GT6L4JJg==" crossorigin="anonymous" referrerpolicy="no-referrer" />

    <title>Confirmación de Pedido</title>
</head>
<body>
    <div class="container">
        <h1>¡Gracias por tu compra!</h1>

        <?php
        if (isset($_GET['id_pedido'])) {
            $id_pedido = htmlspecialchars($_GET['id_pedido']); // Sanear el valor para evitar problemas de seguridad
            echo "<p>Hemos recibido tu pedido y será procesado pronto.</p>";
            echo "<p>Número de Pedido: " . $id_pedido . "</p>";
        } else {
            echo "<p>Error: No se recibió el número de pedido.</p>";
        }
        ?>
         <!-- Botón para volver -->
         <a href="../paginas_php/product.php" class="btn-volver">Volver a la tienda</a>
    </div>

    <!-- Contenedor para las estrellas -->
    <div class="stars"></div>
    <script src="../js/stars.js"></script> 
</body>
</html>



