<?php
session_start(); // Inicia la sesión

// Verifica si el usuario ha iniciado sesión y obtiene el rol
$usuario_ha_iniciado_sesion = isset($_SESSION['u_usuario']);
$es_administrador = isset($_SESSION['u_rol']) && $_SESSION['u_rol'] == 1; 

// Contar cuántos productos hay en el carrito
$contador_carrito = 0;
if (isset($_SESSION['carrito'])) {
    foreach ($_SESSION['carrito'] as $producto) {
        $contador_carrito += $producto['cantidad']; 
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Anime-zi</title>
    <link rel="stylesheet" href="../css/productos.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css" integrity="sha512-Kc323vGBEqzTmouAECnVceyQqyqdsSiqLQISBL29aUW4U/M7pSPA/gEUZQqv1cwx4OnYxTxve5UMg5GT6L4JJg==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@10/swiper-bundle.min.css"/>
</head>
<body>
      <header>
        <div class="container-navbar">
            <nav class="navbar-container">
                <ul class="menu">
                    <li><a href="../index.php">inicio</a></li>
                    <?php if ($usuario_ha_iniciado_sesion): ?>
                    <li class="dropdown">
                        <a href="../paginas_php/product.php" class="dropbtn">Camisetas</a>
                        <div class="dropdown-content">
                            <a href="../paginas_php/product.php">Camisetas</a>
                            <a href="../paginas_php/pp.php">Camisetas Personalizadas</a>
                        </div>
                    </li>
                <?php endif; ?>
                   <li class="dropdown">
                        <a href="../paginas_php/quinesomos.php "class="dropbtn">Quiénes Somos</a>
                        <div class="dropdown-content">
                           <a href="../paginas_php/quinesomos.php ">Quiénes Somos</a>
                           <a href="../paginas_php/contacto.php">Contacto</a>

                        </div>
                    </li>
                     <li class="dropdown">
                        <a href="../paginas_php/faq.php" class="dropbtn">FAQ</a>
                        <div class="dropdown-content">
                            <a href="../paginas_php/FAQ.php" class="dropbtn">Devolución del producto</a>
                            <a href="../paginas_php/ar.php">Cómo funciona la realidad aumentada en Animezi?</a>
                            <a href="../paginas_php/pagos-envios.php">Pagos y Envíos?</a>
                            <a href="../paginas/registro.html">Registrate</a>
                        </div>
                    </li>

                    <?php if ($es_administrador): ?>
                    <li class="dropdown">
                        <a href="#" class="dropbtn">Listas</a>
                        <div class="dropdown-content">
                            <a href="../listas/listaregistro.php">Lista de clientes</a>
                            <a href="../listas/listaproductos.php">Lista de productos</a>
                        </div>
                    </li>
                    <?php endif; ?>
                     
                    <span class="titul">Anime</span><span class="titul2">-zi</span>

                    <li> <a href="../paginas_php/perfil.php"><i class="fa-solid fa-user"></i></a></li>
                    <li><a href="../paginas_php/recomp.php"><i class="fa-solid fa-gamepad"></i></a></li>

                     <!-- carrito -->
                    <a href="../carrito/ver_carrito.php">
                        <div class="carrito-container">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="icon-car">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 3h1.386c.51 0 .955.343 1.087.835l.383 1.437M7.5 14.25a3 3 0 00-3 3h15.75m-12.75-3h11.218c1.121-2.3 2.1-4.684 2.924-7.138a60.114 60.114 0 00-16.536-1.84M7.5 14.25L5.106 5.272M6 20.25a.75.75 0 11-1.5 0 .75.75 0 011.5 0zm12.75 0a.75.75 0 11-1.5 0 .75.75 0 011.5 0z" />
                            </svg>
                            <div class="count-products">
                                 <span id="contador-productos"><?= isset($_SESSION['carrito']) ? count($_SESSION['carrito']) : 0 ?></span>
                             </div>
        
                        </div>
    
                    </a>
    
</div>
                </div>
                
                

                   </div> 
                </ul>
            </nav>
        </div>
    </header>
    <div class="fondo">
        <section class="catalogo">
            <div class="contenedor-icon">
                <section class="container top-catalogo">
                    <h1><span class="titulo">GALERIA</span><span class="titulo2">PRODUCTOS</span></h1>
                    <div class="container-catalogo">
                        <div class="card-category category-galeria">
                            <p>Entra aquí</p>
                            <a href="../paginas_php/galeria_productos.php"><span>Ver más</span></a>
                        </div>
                    </div>
                </section>
            </div>
        </section>
    </div>

    <div class="search-container2">
        <input type="search" class="search-input2" placeholder="Buscar productos" oninput="filtrarProductos(this.value)">
    </div>
      <!-- Contenedor para mostrar detalles del producto seleccionado -->
      <div id="product-details" class="hidden">
        <h2 id="product-title"></h2>
        <img id="product-image" src="" alt="Product Image" >
        <div class="magnifier" id="magnifier"></div>
        <p id="product-description"></p>
        <p id="product-price"></p>
        <p id="product-size"></p>

    </div>

    <div class="container-items">
    
    <?php
include_once("../php/conex.php");


// Obtener productos
$sql = "SELECT idproductos, nombre, descripcion, precio, imagen, talla, valoracion FROM productos";
$result = $conn->query($sql);

// Mostrar productos
if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $valoracion = (int) $row["valoracion"];
        echo "<div class='item' data-title='" . htmlspecialchars($row["nombre"]) . "' data-description='" . htmlspecialchars($row["descripcion"]) . "' data-price='$" . number_format($row["precio"], 3) . "' data-image='img/" . htmlspecialchars($row["imagen"]) . "' data-talla='" . htmlspecialchars($row["talla"]) . "'>";
        echo "<figure class='container-img'>";
        echo "<img src='../img/" . htmlspecialchars($row["imagen"]) . "' alt='" . htmlspecialchars($row["nombre"]) . "'>";
        echo "<span class='discount'>15%</span>";
        echo "<div class='button-group'>";
        echo "<a href='#' class='remove-decoration view-product'><span><i class='fa-solid fa-eye'></i></span></a>";
        echo "<span><i class='fa-solid fa-heart'></i></span>";
        echo "<span class='show-reviews'><i class='fa-solid fa-comments'></i></span>";
        echo "</div>";
        echo "</figure>";
        echo "<div class='overlay hidden'></div>";
        echo "<div class='product-review-modal hidden'>";
        echo "<h3>Reseñas del Producto:</h3>";
        echo "<div class='review-list'></div>"; 
        echo "<div class='review-form'>";
        echo "<h3>Escribe una reseña</h3>";
        echo "<form class='review-form' method='POST'>"; 
        echo "<label for='username'>Correo:</label>";
        echo "<input type='email' class='username' name='username' required>"; 
        echo "<label for='rating'>Calificación:</label>";
        echo "<select class='rating' name='rating' required>"; 
        echo "<option value='5'>5 - Excelente</option>";
        echo "<option value='4'>4 - Muy bueno</option>";
        echo "<option value='3'>3 - Bueno</option>";
        echo "<option value='2'>2 - Regular</option>";
        echo "<option value='1'>1 - Malo</option>";
        echo "</select>";
        echo "<label for='review'>Reseña:</label>";
        echo "<textarea class='review color' name='review' rows='4' required></textarea>";
        echo "<button type='submit'>Enviar Reseña</button>";
        echo "</form>";
        echo "</div>";
        echo "<button class='close-modal'>Cerrar</button>";
        echo "</div>";
        echo "<div class='info-producto'>";

        // Mostrar estrellas basadas en la valoración
        echo "<div class='stars'>";
        for ($i = 1; $i <= 5; $i++) {
            if ($i <= $valoracion) {
                echo "<i class='fa-solid fa-star'></i>";
            } else {
                echo "<i class='fa-regular fa-star'></i>";
            }
        }
        echo "</div>";
        echo "<h2>" . htmlspecialchars($row["nombre"]) . "</h2>";
        echo "<p class='price'>$" . number_format($row["precio"], 3, '.', '') . "</p>";
        
        // Formulario para agregar al carrito con datos adicionales
        echo "<form action='../carrito/carrito.php' method='POST' class='form-agregar-carrito'>";
        echo "<input type='hidden' name='producto_id' value='" . htmlspecialchars($row["idproductos"]) . "'>";
        echo "<input type='hidden' name='nombre' value='" . htmlspecialchars($row["nombre"]) . "'>";
        echo "<input type='hidden' name='precio' value='" . number_format($row["precio"], 3, '.', '') . "'>";
        
        // Botón para agregar al carrito
        echo "<button type='submit' name='agregar_carrito' class='btn-comprar'><i class='fa-solid fa-basket-shopping'></i></button>";
        echo "</form>";
        
        echo "<p class='price2'><span>$" . number_format($row["precio"] * 1.20, 3, '.', '') . "</span></p>";
        echo "</div>";
        echo "</div>";
        

    }
} else {
    echo "<p>No hay productos disponibles</p>";
}

$conn->close();
?>
</div>
<button id="floating-button"><i class="fa-solid fa-medal"></i></button>

<div id="points-message" class="modal2 hidden">
    <div class="modal-content2">
        <span class="close-button2"><i class="fa-solid fa-x"></i></span>
        <p id="points-text"></p>
    </div>
</div>

      <!-- Footer -->
<footer class="bg-light py-4">
    <div class="container">
        <div class="row">
            <div class="col-md-4">
                <h5>Anime-zi</h5>
                <p>Tu tienda de camisetas personalizadas de anime.</p>
                <ul class="list-unstyled d-flex">
                <li><a href="https://www.facebook.com/profile.php?id=61562268047312" class="text-dark me-2"><i class="fab fa-facebook-f"></i></a></li>
                <li><a href="https://www.instagram.com/animezi_2024?igsh=MWxzYjBieHZ1Z3doeQ==" class="text-dark me-2"><i class="fab fa-instagram"></i></a></li>
                </ul>
            </div>
            <div class="col-md-4">
                <h5>Enlaces útiles</h5>
                <ul class="list-unstyled">
                    <li><a href="../index.php">inicio</a></li>
                    <?php if ($usuario_ha_iniciado_sesion): ?>
                    <li><a href="../paginas_php/product.php">Camisetas</a></li>
                    <li><a href="../paginas_php/pp.php">camisetas-Personalizadas</a></li>
                    <?php endif; ?>
                    <li><a href="/paginas/registro.html">Registrate</a></li>
                </ul>
            </div>
            <div class="col-md-4">
                <h5>Contáctanos</h5>
                <p><i class="fas fa-map-marker-alt me-2"></i>Loreto-Comuna-9</p>
                <p><i class="fas fa-phone me-2"></i>3005054246</p>
                <p><i class="fas fa-envelope me-2"></i>animezi@gmail.com</p>
            </div>
            
        </div>
        <div class="text-center mt-3">
            <p>&copy; 2024 Anime-zi</p>
        </div>
    </div>
   </footer>

    <script src="https://cdn.jsdelivr.net/npm/swiper@10/swiper-bundle.min.js"></script>
    <script src="../js/productos.js"></script>
    <script>
    // Asegurarse de que la cantidad es un número, incluso si es 0
    var carritoCantidad = <?= (int)$contador_carrito ?>;

    document.addEventListener('DOMContentLoaded', function() {
        // Selecciona el elemento del contador
        const contadorElement = document.getElementById('contador-productos');
        
        // Actualiza el contador con la cantidad actual de productos en el carrito
        contadorElement.textContent = carritoCantidad;
    });


   
</script>
</body>
</html>


