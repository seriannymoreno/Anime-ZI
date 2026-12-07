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
    <title>Anime-zi</title>
    <link rel="stylesheet" href="../css/ar.css">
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
                       <a href="../paginas/faq.php" class="dropbtn">FAQ</a>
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
    <section class="content">
        <div class="text-with-image">
            <img src="../img/chainsawman-img/angeldevil (1).png" alt="Realidad Aumentada" class="animated-image">
            <div>
                <h3>¿Qué es la Realidad Aumentada?</h3>
                <p class="parrafo">La Realidad Aumentada (AR) es una tecnología que superpone elementos virtuales en el mundo real a través de dispositivos como celulares y tablets. Esta tecnología permite crear experiencias interactivas y envolventes para los usuarios.</p>
            </div>
        </div>
        
        <div class="text-with-image">
            <img src="../img/noragami-img/hiyori (3).png" alt="AR en Animezi" class="animated-image">
            <div>
                <h3>¿Cómo Funciona en Animezi?</h3>
                <p class="parrafo">En nuestra tienda online, utilizamos un sitio web especializado para generar la Realidad Aumentada. Esta tecnología se integra a través de una imagen QR que contiene toda la información necesaria. Solo lo usamos en las camisetas personalizadas, permitiéndote visualizar los tipos de animación disponibles y agregarlos a tu camiseta.</p>
                <p class="parrafo">Una vez aplicada la animación a tu camiseta personalizada, al escanear el código QR con la cámara de tu dispositivo, podrás disfrutar de la animación en tiempo real.</p>
            </div>
        </div>

        <div class="text-with-image">
            <img src="../img/redzero-img/Echidna (5).png" alt="Beneficios de AR" class="animated-image">
            <div>
                <h3>Beneficios de la Realidad Aumentada en Nuestras Camisetas</h3>
                <ul>
                    <li class="parrafo"><strong>Interactividad:</strong> Experimenta tus personajes de anime favoritos de una manera totalmente nueva y emocionante.</li>
                    <li class="parrafo"><strong>Innovación:</strong> Sé parte de la última tendencia en tecnología y moda.</li>
                    <li class="parrafo"><strong>Personalización:</strong> Agrega tus propios diseños y textos personalizados y visualízalos en AR antes de realizar tu compra.</li>
                </ul>
            </div>
        </div>

        <div class="text-with-image">
            <img src="../img/tokyoreveng-img/manjiro4.png" alt="Uso de AR" class="animated-image">
            <div>
                <h3>Cómo Usar Nuestra Aplicación de AR</h3>
                <ol>
                    <li class="parrafo">Escanea la camiseta con la cámara de tu dispositivo utilizando la imagen QR proporcionada.</li>
                    <li class="parrafo">Disfruta de la experiencia interactiva y comparte tus momentos favoritos en redes sociales.</li>
                </ol>
            </div>
        </div>
    </section>

    <section class="cta">
        <h3>¡Prueba Ahora!</h3>
        <p class="parrafo">Visita nuestra seccion de camisetas personalizadas y elige tu camiseta de anime favorita con realidad aumentada.</p>
        <a href="../paginas_php/pp.php" class="button">¡Prueba Ahora!</a>
    </section>
</main>

</body>
</html>


