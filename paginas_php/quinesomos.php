<?php
session_start(); // Inicia la sesión

// Verifica si el usuario ha iniciado sesión y obtiene el rol
$usuario_ha_iniciado_sesion = isset($_SESSION['u_usuario']);
$es_administrador = isset($_SESSION['u_rol']) && $_SESSION['u_rol'] == 1; // 1 para administrador
?><!DOCTYPE html>
<html>

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Quiénes Somos</title>
  <link rel="stylesheet" href="../css/quiensomos.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>

  <link rel="stylesheet"href="https://cdn.jsdelivr.net/npm/swiper@10/swiper-bundle.min.css"/>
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
              <a href="../paginas_php/FAQ.php">Devolución del producto</a>
              <a href="../paginas_php/ar.php">Cómo funciona la realidad aumentada en Animezi?</a>
              <a href="../paginas_php/pagos-envios.php">Pagos y Envíos</a>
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

          <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"
            class="icon-car">
            <path stroke-linecap="round" stroke-linejoin="round"
              d="M2.25 3h1.386c.51 0 .955.343 1.087.835l.383 1.437M7.5 14.25a3 3 0 00-3 3h15.75m-12.75-3h11.218c1.121-2.3 2.1-4.684 2.924-7.138a60.114 60.114 0 00-16.536-1.84M7.5 14.25L5.106 5.272M6 20.25a.75.75 0 11-1.5 0 .75.75 0 011.5 0zm12.75 0a.75.75 0 11-1.5 0 .75.75 0 011.5 0z" />
          </svg>
          <?php if ($usuario_ha_iniciado_sesion && !$es_administrador): ?>
              <div class="count-products">
                <span id="contador-productos">0</span>
              </div>
           <?php endif; ?>
                    
        
        </ul>
      </nav>
    </div>
  </header>
 
  <main>
        <section class="intro">
            <div class="intro-content">
                <h1>Bienvenido a ANIME-ZI</h1>
                <p>Somos una tienda online especializada en camisetas y diseños personalizados. Nuestra misión es ofrecer a nuestros clientes productos únicos que combinan pasión por el anime y tecnología avanzada para una experiencia inigualable.</p>
                <img src="../img/logorojo.jpg" alt="Logo Anime-Zi" class="intro-img">
            </div>
        </section>

        <section class="team">
            <h2>Conoce a Nuestro Equipo</h2>
            <div class="team-members">
                <div class="member">
                    <img src="../img/seridmin (2).jpeg" alt="Serianny Moreno">
                    <h3>Serianny Moreno</h3>
                </div>
                <div class="member">
                    <img src="../img/mariaadmin (3).jpeg" alt="Maria Clara González">
                    <h3>Maria Clara González</h3>
                </div>
                <div class="member">
                    <img src="../img/luceritoadmin (1).jpeg" alt="Lucerito Cadavid">
                    <h3>Lucerito Cadavid</h3>
                </div>
            </div>
        </section>

        <section class="about">
            <h2>¿Qué Hacemos?</h2>
            <p>En ANIME-ZI, no solo vendemos camisetas con temáticas de anime, sino que también ofrecemos opciones de personalización únicas, incluyendo estampados personalizados y una experiencia de realidad aumentada.</p>
            <img src="../img/pp.quienessomos.png" alt="Personalización de camisetas" class="about-img img-1">
            <img src="../img/RA-quienesomos.png" alt="Personalización de camisetas" class="about-img">
        </section>

        <section class="unique">
            <h2>¿Qué Nos Hace Especiales?</h2>
            <p>Nos destacamos por permitir a nuestros clientes personalizar camisetas en detalle, desde el color hasta el estampado, y ofrecer una experiencia de realidad aumentada mediante códigos QR que revelan tus personajes favoritos.</p>
            <img src="https://wallpapercave.com/wp/wp11719525.png" alt="Ejemplo de camiseta personalizada" class="unique-img img-1">
            <img src="https://static3.cbrimages.com/wordpress/wp-content/uploads/2018/08/my-hero-academia-feature.jpg" alt="Ejemplo de camiseta personalizada" class="unique-img">
        </section>

    </main>


        <div class="animated-box"><a href="../paginas/registro.html">¡Registrate ahora!</a></div>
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
    

  <script src="../js/quiensomos.js"></script>
</body>

</html>

