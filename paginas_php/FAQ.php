<?php
session_start(); // Inicia la sesión

// Verifica si el usuario ha iniciado sesión y obtiene el rol
$usuario_ha_iniciado_sesion = isset($_SESSION['u_usuario']);
$es_administrador = isset($_SESSION['u_rol']) && $_SESSION['u_rol'] == 1; 
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Preguntas Frecuentes</title>
    <link rel="stylesheet" href="../css/FAQ.css">
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@10/swiper-bundle.min.css"/>
</head>
<body>
    <header>
        <div class="container-navbar">
             <nav class="navbar-container">
                 <ul class="menu">  
                     <li><a href="../index.php">Inicio</a></li>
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
                    
                    
 
                     <span class="titulo3">Anime</span><span class="titulo2">-zi</span>
 
                     <li> <a href="../paginas_php/perfil.php"><i class="fa-solid fa-user"></i></a></li>
                     <li><a href="../paginas_php/recomp.php"><i class="fa-solid fa-gamepad"></i></a></li>
 
                       <!-- carrito -->
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="icon-car">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 3h1.386c.51 0 .955.343 1.087.835l.383 1.437M7.5 14.25a3 3 0 00-3 3h15.75m-12.75-3h11.218c1.121-2.3 2.1-4.684 2.924-7.138a60.114 60.114 0 00-16.536-1.84M7.5 14.25L5.106 5.272M6 20.25a.75.75 0 11-1.5 0 .75.75 0 011.5 0zm12.75 0a.75.75 0 11-1.5 0 .75.75 0 011.5 0z" />
                        </svg> 
                    <?php if ($usuario_ha_iniciado_sesion && !$es_administrador): ?>
                       <div class="count-products">
                           <span id="contador-productos">0</span>
                        </div>
                        <!-- Fin Carrito -->
                    <?php endif; ?>
                    
 
                 </ul>
             </nav>
         </div>
     </header>
   

    <main>
        <section class="faq">
            <h1>Preguntas Frecuentes:</h1>
            <div class="faq-item bg-image1">
                <div class="faq-content">
                    <h2>¿Cómo puedo realizar un pedido?</h2>
                    <p>Para realizar un pedido, primero debes llenar el formulario de pago y envío en nuestra tienda online. Luego, añade los productos deseados al carrito y selecciona la opción de pago contra entrega al finalizar tu pedido.</p>
                </div>
            </div>
            <div class="faq-item bg-image2">
                <div class="faq-content">
                    <h2>¿Cuánto tiempo tarda la entrega?</h2>
                    <p>El tiempo de entrega varía según tu ubicación. Generalmente, nuestros envíos tardan entre 3 y 7 días hábiles. Te enviaremos una notificación unos días antes de la entrega para mantenerte informado sobre el estado de tu pedido.</p>
                </div>
            </div>
            <div class="faq-item bg-image3">
                <div class="faq-content">
                    <h2>¿Puedo devolver un producto?</h2>
                    <p>Sí, aceptamos devoluciones dentro de los 30 días posteriores a la compra, siempre y cuando el producto se encuentre en su estado original. Contáctanos para iniciar el proceso de devolución.</p>
                </div>
            </div>
        </section>
        
        
        
        

      
    </main>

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
                    <li><a href="../index.php">Inicio</a></li>
                    <?php if ($usuario_ha_iniciado_sesion): ?>
                    <li><a href="../paginas_php/product.php">Camisetas</a></li>
                    <li><a href="../paginas_php/pp.php">camisetas-Personalizadas</a></li>
                    <?php endif; ?>
                    <li><a href="../paginas/registro.html">Registrate</a></li>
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

  
</body>
</html>

