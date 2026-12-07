<?php
session_start(); // Inicia la sesión

// Verifica si el usuario ha iniciado sesión y obtiene el rol
$usuario_ha_iniciado_sesion = isset($_SESSION['u_usuario']);
$es_administrador = isset($_SESSION['u_rol']) && $_SESSION['u_rol'] == 1; // 1 para administrador
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pagos y Envíos - Anime-zi</title>
    <link rel="stylesheet" href="../css/pagos-envios.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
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
                <li><a href="../paginas_php/recomp.html"><i class="fa-solid fa-gamepad"></i></a></li>
                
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
    <div class="container2">
        <h1 class="titulo">Pagos y Envíos en Anime-zi</h1>
        <div class="content">
            <div class="section">
                <h2 class="titulo5"> Pagos Contra Entrega</h2>
                <div class="text-image">
                    <p>En Anime-zi, ofrecemos una opción de pago conveniente y segura: el pago contra entrega. Esto significa que puedes realizar tu pedido en nuestra tienda en línea y pagar cuando recibas el producto en tu domicilio.</p>
                    <img src="../img/chainsawman-img/Makima (3).png" alt="Pagos Contra Entrega">
                </div>
                <h3 class="titul">¿Cómo Funciona?</h3>
                <ol>
                    <li>Selecciona tus productos favoritos y añádelos al carrito.</li>
                    <li>Dirígete al checkout y elige "Pago Contra Entrega" como método de pago.</li>
                    <li>Completa la información de envío y confirma tu pedido.</li>
                    <li>Recibe tu pedido en la puerta de tu casa y realiza el pago en efectivo al mensajero.</li>
                </ol>
            </div>
            <div class="section">
                <div class="text-image">
                    <img src="../img/bluelock-img/Yoichi (5).png" alt="Envíos a Domicilio">
                    <p>En Anime-zi, nos aseguramos de que tus productos lleguen a tiempo y en perfectas condiciones.</p>
                </div>
                <h3 class="titul">Información de Envío</h3>
                <p>Ofrecemos envíos en la comuna 9 Sector loreto con tiempos de entrega que varían según tu ubicación. A continuación, te presentamos un resumen de los tiempos de envío:</p>
                <ul>
                    <li>Envíos locales: 3-7 días hábiles.</li>
                </ul>
                <img src="../img/tokyoreveng-img/manjiro5.png" alt="Rastreo de Envíos">
            </div>
        </div>
        <div class="cta">
            <h3 class="titul">¿Listo para tu próxima compra?</h3>
            <p>Explora nuestra tienda y descubre nuestras increíbles camisetas de anime </p>
            <a href="../paginas_php/product.php">Ir a la Tienda</a>
        </div>
    </div>
</main>

</body>
</html>
