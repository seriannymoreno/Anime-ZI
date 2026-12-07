<?php

$total = isset($_GET['total']) ? number_format((float)$_GET['total'], 3) : 0;
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Compra Exitosa</title>
    <link rel="stylesheet" href="../css/compra_exitosa.css">
</head>
<body>
    <div class="success-message">
        <h1>Compra Procesada</h1>
        <p>Gracias por su compra. Recuerde que unos días antes se escribirá para confirmar la dirección para la entrega. Su total es: $<?php echo $total; ?> </p> 
        <a href="../paginas_php/product.php">Volver a la tienda</a>
    </div>
</body>
</html>
