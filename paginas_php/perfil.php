<?php
session_start();
include("../php/conex.php");

// Verifica si el usuario ha iniciado sesión
$usuario_ha_iniciado_sesion = isset($_SESSION['u_usuario']);
$rol = isset($_SESSION['u_rol']) ? $_SESSION['u_rol'] : null;
$es_administrador = isset($_SESSION['u_rol']) && $_SESSION['u_rol'] == 1;
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Perfil del Usuario</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@10/swiper-bundle.min.css"/>
    <link rel="stylesheet" href="../css/perfil.css">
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
                    <a href="../paginas_php/quinesomos.php " class="dropbtn">Quiénes Somos</a>
                    <div class="dropdown-content">
                        <a href="../paginas_php/quinesomos.php ">Quiénes Somos</a>
                        <a href="../paginas_php/contacto.php">Contacto</a>
                    </div>
                </li>

                <li class="dropdown">
                    <a href="../paginas_php/faq.php" class="dropbtn">FAQ</a>
                    <div class="dropdown-content">
                        <a href="../paginas_php/faq.php" class="dropbtn">Devolución del producto</a>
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

                <li><a href="../paginas_php/perfil.php"><i class="fa-solid fa-user"></i></a></li>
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
<div class="container2">
    <div class="header">
        <h1>Perfil del Usuario</h1>
    </div>
    <div class="profile-info text-center"> <!-- Added text-center class for centering -->
        <?php if ($usuario_ha_iniciado_sesion): ?>
            <img src="../img/perfil.jpg" alt="Imagen de perfil" class="img-fluid mb-3" style="max-width: 200px; height: auto;"><!-- Adjust max-width as needed -->
            <p>
                Bienvenido: <?php echo htmlspecialchars($_SESSION['u_usuario']); ?>
                <?php if ($rol == 1): ?>
                    (Administrador)
                <?php elseif ($rol == 2): ?>
                    (Cliente)
                <?php endif; ?>
            </p>
            <br>
            <a href='../login/controller_cerrar_sesion.php' class='btn-logout'>Cerrar sesión</a>
        <?php else: ?>
            <p>No existe sesión</p>
        <?php endif; ?>
    </div>
    <div class="footer">
        <p>&copy; 2024 Anime-ZI. Todos los derechos reservados.</p>
    </div>
</div>
</body>
</html>






