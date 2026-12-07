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
    <title>Listado de Productos</title>
    <link rel="stylesheet" href="../css/listproduct.css">
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>

<link rel="stylesheet"href="https://cdn.jsdelivr.net/npm/swiper@10/swiper-bundle.min.css"/>
</head>
<body>
    <header>
        <div class="container-navbar">
             <nav class="navbar-container">
                 <!-- <i class="fa-solid fa-bars menu-toggle" id="menu-toggle" ></i>  -->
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
                            <a href="../paginas/registro.html">Cómo me registro?</a>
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
    <div class="container">
        <a href="../forms/agregarproduct.php" class="btn add-btn"><i class="fa-solid fa-user-plus"></i></a>
    </div>
    <br>
    <div class="container2 product-list">
        <h1 class="title">Lista de Productos</h1>
        <table class="table">
            <thead  class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>Nombre</th>
                    <th>Descripción</th>
                    <th>Precio</th>
                    <th>Cantidad</th>
                    <th>Imagen</th>
                    <th>Valoración</th>
                    <th>Talla</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
        <?php
        include("../php/conex.php");

        $sql = "SELECT * FROM productos";
        $query = mysqli_query($conn, $sql);

        while ($producto = mysqli_fetch_assoc($query)) {
        ?>
            <tr>
                <td><?php echo htmlspecialchars($producto["idproductos"]); ?></td>
                <td><?php echo htmlspecialchars($producto["nombre"]); ?></td>
                <td><?php echo htmlspecialchars($producto["descripcion"]); ?></td>
                <td><?php echo htmlspecialchars($producto["precio"]); ?></td>
                <td><?php echo htmlspecialchars($producto["stock"]); ?></td>
                <td>
        <?php 
            // Verificar si hay una imagen y mostrarla
            if (!empty($producto['imagen'])) {
                echo '<img src="../img/' . htmlspecialchars($producto['imagen']) . '" alt="Imagen del producto" class="product-image">';
            } else {
                echo '<p>No hay imagen disponible</p>'; // Mensaje si no hay imagen
            }
        ?>
    </td>
                <td><?php echo htmlspecialchars($producto["valoracion"]); ?> ⭐</td>
                <td><?php echo htmlspecialchars($producto["talla"]); ?></td>
                <td>
                    <a href="../forms/editarproducto.php?idproductos=<?php echo $producto['idproductos']; ?>" class="btn edit-btn"><i class="fa-solid fa-pen-to-square"></i></a>
                    <a href="../CRUD/eliminarproduct.php?id=<?php echo $producto["idproductos"]; ?>"class="btn delete-btn"><i class="fa-solid fa-trash"></i></a>
                </td>
            </tr>
        <?php
        }
        ?>
            </tbody>
        </table>
    </div>
</body>
</html>


