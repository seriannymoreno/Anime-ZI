<?php
session_start();
// Initialize the cart session variable if it doesn't exist
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// Calculate the total items in the cart
$cartCount = 0;
foreach ($_SESSION['cart'] as $item) {
    $cartCount += $item['cantidad']; // Sum the quantities of each product in the cart
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Galería de Productos</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" integrity="sha512-z3gLpd7yknf1YoNbCzqRKc4qyor8gaKU1qmn+CShxbuBusANI9QpRohGBreCFkKxLhei6S9CQXFEbbKuqLg0DA==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@10/swiper-bundle.min.css"/>
    <link rel="stylesheet" href="../css/galeria.css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script> <!-- Asegúrate de incluir jQuery -->
</head>
<body>
    <div class="container">
        <a href="../paginas_php/product.php"><button class="volver-btn"><i class="fas fa-chevron-left"></i> Volver</button></a>

        <!-- Cart icon and count -->
        <a href="../carrito_galeria/cart.php">
            <div class="contenedor-icon">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="icon-car">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 3h1.386c.51 0 .955.343 1.087.835l.383 1.437M7.5 14.25a3 3 0 00-3 3h15.75m-12.75-3h11.218c1.121-2.3 2.1-4.684 2.924-7.138a60.114 60.114 0 00-16.536-1.84M7.5 14.25L5.106 5.272M6 20.25a.75.75 0 11-1.5 0 .75.75 0 011.5 0zm12.75 0a.75.75 0 11-1.5 0 .75.75 0 011.5 0z" />
                </svg>
                <div class="count-products">
                    <span id="contador-productos"><?php echo $cartCount; ?></span> <!-- Display cart count from PHP -->
                </div>
            </div>
        </a>

        <!-- Swiper Container -->
        <div class="swiper mySwiper">
            <div class="swiper-wrapper">
                <?php
                include_once("../php/conex.php");

                // Fetch products
                $sql = "SELECT id, nombre, descripcion, precio, imagen, talla FROM galeria";
                $result = $conn->query($sql);

                if ($result && $result->num_rows > 0) {
                    while ($row = $result->fetch_assoc()) {
                        echo '<div class="swiper-slide">';
                        echo '<div class="icons">';
                        echo '<i class="fas fa-circle-arrow-left"></i>';
                        echo '<img src="../img/logorojo.jpg" alt="logo">';
                        echo '<i class="far fa-heart"></i>';
                        echo '</div>';
                        echo '<div class="product-content">';
                        $img = $row["imagen"];
                        $imgSrc = (strpos($img, '../img/') === 0 || strpos($img, 'http') === 0) ? $img : '../img/' . ltrim($img, '/');
                        echo '<div class="product-img">';
                        echo '<img src="' . htmlspecialchars($imgSrc) . '" alt="' . htmlspecialchars($row["nombre"]) . '">';
                        echo '</div>';
                        echo '<div class="product-txt">';
                        echo '<span class="price">$' . number_format((float)$row["precio"], 3) . '</span>';
                        echo '<h3>' . htmlspecialchars($row["nombre"]) . '</h3>';
                        echo '<div class="fixed-size">';
                        echo '<span>Talla: ' . htmlspecialchars($row["talla"]) . '</span>';
                        echo '</div>';
                        echo '<div class="description">';
                        echo '<h4>Descripción del Producto</h4>';
                        echo '<p>' . htmlspecialchars($row["descripcion"]) . '</p>';
                        echo '</div>';
                        // Botón de agregar al carrito
                        echo '<button class="btn-comprar" data-id="' . $row["id"] . '" data-nombre="' . htmlspecialchars($row["nombre"]) . '" data-precio="' . $row["precio"] . '" data-imagen="' . htmlspecialchars($imgSrc) . '"><i class="fas fa-shopping-basket"></i> </button>';
                        echo '</div>'; // Closing product-txt
                        echo '</div>'; // Closing product-content
                        echo '</div>'; // Closing swiper-slide
                    }
                } else {
                    echo '<div>No hay productos disponibles.</div>';
                }

                // Close connection
                $conn->close();
                ?>
            </div>
        </div>
    </div>

    <!-- Swiper Script -->
    <script src="https://cdn.jsdelivr.net/npm/swiper@10/swiper-bundle.min.js"></script>
    <script src="../js/galeria.js"></script>
    <script>
        $(document).ready(function() {
            // Handle add to cart button click
            $('.btn-comprar').on('click', function() {
                const producto = {
                    id_producto2: $(this).data('id'),
                    nombre: $(this).data('nombre'),
                    precio: $(this).data('precio'),
                    imagen: $(this).data('imagen')
                };

                // AJAX request to add product to the cart
                $.ajax({
                    url: '../carrito_galeria/agregar_al_carrito.php', // URL del archivo PHP que maneja la adición al carrito
                    type: 'POST',
                    data: producto,
                    success: function(response) {
                        // Actualizar contador de productos en el carrito
                        $('#contador-productos').text(parseInt($('#contador-productos').text()) + 1);
                        alert('Producto agregado al carrito'); // Notificación al usuario
                    },
                    error: function() {
                        alert('Error al agregar el producto al carrito'); // Manejo de errores
                    }
                });
            });
        });
    </script>
</body>
</html>





