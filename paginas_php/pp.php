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
    <link rel="stylesheet" href="../css/pp.css">
    <title>Camisetas Personalizadas </title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400&display=swap" rel="stylesheet">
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
                    
                    <span class="titul">Anime</span><span class="titul2">-zi</span>

                    <li> <a href="../paginas_php/perfil.php"><i class="fa-solid fa-user"></i></a></li>
                    <li><a href="../paginas_php/recomp.php"><i class="fa-solid fa-gamepad"></i></a></li>

                   
                     <!-- carrito -->
                     <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="icon-car" onclick="toggleForm()">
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
         <!-- Área del carrito -->
    <div  id="cartContainer" class="container-car-products hidden-cars">
        <!-- Formulario -->
        <form id="purchase-form" action="../php/formupp.php" method="POST" enctype="multipart/form-data">
              <input type="hidden" name="id_usuario" value="<?php echo $_SESSION['u_id']; ?>">
            <h2>Complete su compra:</h2>
            
            <div class="form-group">
                <label for="address">Dirección:</label>
                <input type="text" id="address" name="address" required>
            </div>
            
            <div class="form-group">
                <label for="design">Diseño seleccionado:</label>
                <input type="text" id="design" name="design" readonly>
            </div>
            
            <div class="form-group">
                <label for="custom-text">Texto personalizado:</label>
                <input type="text" id="custom-text" name="custom-text">
            </div>
            <div class="form-group">
                <label for="fuetetext">Texto fuente:</label>
                <input type="text" id="fuentetext" name="fuentetext">
            </div>
            <div class="form-group">
                <label for="qr">QR-animacion:</label>
                <input type="number" id="qr-number" name="qr-number" min="1" max="3">
            </div>
            
            <div class="form-group">
                <label for="size">Talla:</label>
                <select id="size" name="size" required>
                    <option value="S">S</option>
                    <option value="M">M</option>
                    <option value="L">L</option>
                    <option value="XL">XL</option>
                </select>
            </div>
            <div class="form-group" id="additional-sizes-container">
               <!-- Aquí se añadirán dinámicamente los campos de talla adicionales -->
            </div>
            <div class="form-group">
                <label for="product_image">Subir imagen del producto: Por favor tomar captura de patanlla (su camiseta personalizada) y subirla aqui. </label>
                <input type="file" id="product_image" name="product_image" accept="image/*" required>
            </div>
            
            <div class="form-group">
                <label for="codigoDescuento">Código de Descuento:</label>
                <input type="text" id="codigoDescuento" name="codigoDescuento">

            </div>
            <div class="form-group">
                <label for="quantity">Cantidad:</label>
                <input type="number" id="quantity" name="quantity" min="1" required>
            </div> 

            <div class="form-group">
               <label for="total-price">Precio Total:</label>
                <input type="text" id="total-price" name="total-price" readonly>
            </div>

            
            <div class="form-group text-pago">
                <label for="payment-method" class="text-pago">Pago contra entrega:</label>
                <input type="checkbox" id="payment-method"class="btn-pago" name="payment-method">
            </div>
            
            <input type="submit" value="comprar" class="button" name="btncomprar">
        </form>
        

    </div>

    <!-- Area de personalizacion -->
    <div class="container2">
        <div id="canvas-container" class="flex-container">
            <div class="images">
                <div id="imageSelect" class="image-menu">
                    <label for="imageSearch" class="buscador">Buscar imágenes:</label>
                    <input type="text" id="imageSearch" class="buscador2" onkeyup="filterImages()" placeholder="Escribe para buscar...">
                    <div class="image-options">
                        <!-- Agrega las imágenes aquí -->
                        <?php
                         include_once("../php/conex.php");
                         $sql = "SELECT * FROM imagenes";
                         $result = $conn->query($sql);
                         if ($result->num_rows > 0) {
                            while($row = $result->fetch_assoc()) {
                            echo '<img src="' . $row['imagen_url'] . '" alt="' . $row['alt_text'] . '" class="designOverlay" data-name="' . $row['data_name'] . '" onclick="changeImage(this)">';
                          }
                        } else {
                            echo "No images found.";
                        }
                         ?>
                        <!-- Más imágenes -->
                    </div>
                    <input type="file" id="uploadImage" accept="image/*" class="subir-img">

                    <!-- Añade un botón para cargar la imagen -->
                    <button onclick="uploadImage()" class="btn1">Subir Imagen</button>


        
                    
                </div>
                
            </div>
            <div class="tshirt-container">
                <canvas id="tshirt-canvas" class="dentro draggable-image "></canvas>
                <img src="../img/pp-img/blanco.jpg" id="imgchange" alt="color-camiseta" class="color-camiseta "> 
            </div>
             <!-- Menú de imágenes a la derecha -->
            <div class="image-menu-right">
                <h3>Selecciona una animación:</h3>
                <div class="image-options2 ">
                   <!-- Aquí van las miniaturas de las imágenes -->
                    <span class="qr-number">1</span>

                   <img src="../img/RA-anime-zi/imagen-qr.png" alt="imagen"class="draggable-image"  >

                   <span class="qr-number">2</span>

                   <img src="../img/RA-anime-zi/modelo3d-qr.png" alt="modelo 3d"class="draggable-image ">

                   <span class="qr-number">3</span>

                   <img src="../img/RA-anime-zi/video-qr-kimetsu.png" alt="video"class="draggable-image ">
                </div>
           </div>

            
        </div>
        <div class="menu-select">
            <div class="color-select">
                <h3 class="text2">Selecciona un color: cuello redondo</h3>
                <div id="blanco" class="blanco"></div>
                <div id="negro" class="negro"></div>
                <div id="amarillo" class="amarillo"></div>
                <div id="naranja" class="naranja"></div>
                <div id="rojo" class="rojo"></div>
                <div id="rosa" class="rosa"></div>
                <div id="violeta" class="violeta"></div>
                <div id="azul" class="azul"></div>
                <div id="verde" class="verde"></div>
            </div>
            <div class="color-select">
                <h3 class="text2 text">Selecciona un color: cuello en V</h3>
                <div id="blanco2" class="blanco"></div>
                <div id="negro2" class="negro"></div>
                <div id="amarillo2" class="amarillo"></div>
                <div id="naranja2" class="naranja"></div>
                <div id="rojo2" class="rojo"></div>
                <div id="rosa2" class="rosa"></div>
                <div id="violeta2" class="violeta"></div>
                <div id="azul2" class="azul"></div>
                <div id="verde2" class="verde"></div>
            </div>
            <button class="add-text-btn"  onclick="addText()">Agregar Texto</button>

        <form id="textOptions" style="display: none;">
            <label for="textInput" class="textformu">Texto:</label>
            <input type="text" id="textInput" name="text">

            <label for="colorSelect"class="textformu">Color del texto:</label>
            <select id="colorSelect" name="color">
                <option value="black">Negro</option>
                <option value="white">Blanco</option>
                <option value="yellow">Amarillo</option>
                <option value="red">Rojo</option>
                <option value="green">Verde</option>
                <option value="blue">Azul</option>
                <option value="cyan">Cyan</option>
                <option value="gray">Gris</option>
                <option value="purple">Morado</option>
                <option value="black">Fuchsia</option>
               <!-- Añade más opciones de color según sea necesario -->
          </select>

           <label for="fontSizeSelect"class="textformu">Tamaño de la fuente:</label>
           <select id="fontSizeSelect" name="fontSize">
               <option value="1.5rem">Pequeño</option>
               <option value="2rem">Mediano</option>
               <option value="3rem">Grande</option>
               <!-- Añade más opciones de tamaño de fuente según sea necesario -->
           </select>

            <label for="fontSelect" class="textformu">Fuente del texto:</label>
            <select id="fontSelect" name="font">
               <option value="Arial">Arial</option>
               <option value="Helvetica">Helvetica</option>
               <option value="sans-serif">Sans-serif</option>
               <option value="fantasy">Fantasy</option>
               <option value="Monospace">Monospace</option>
               <option value="franklin gothic medium">franklin gothic medium</option>
               <option value="georgina">georgina</option>
               <!-- Añade más opciones de fuente según sea necesario -->
           </select>

                <button type="button" class="apply-btn" onclick="applyTextOptions()">Aplicar</button>
        </form>

            <div class="overlay" id="textOverlay" style="display: none;"></div>
            <i class="fas fa-qrcode qr-icon" onclick="toggleFrontSection()"></i>
            <p class="textqr">¡Escanea aquí tu animación!</p>


              <!-- Nueva sección con imagen y video -->
           <div class="front-section" id="frontSection">
                <div class="carousel-controls">
                    <button onclick="prevSlide()"><i class="fa-solid fa-arrow-left"></i></button>
                    <button onclick="nextSlide()"><i class="fa-solid fa-arrow-right"></i></button>
               </div>
               <img src="../img/RA-anime-zi/imagen-qr.png" alt="Imagen" id="previewImage" class="imagen-carrusel">
               <video controls id="previewVideo" class="video-carrusel">
                    <source src="" type="video/mp4" id="videoSource">
               </video>
          </div>
    </div>


    <script src="https://cdn.jsdelivr.net/npm/interactjs/dist/interact.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/resizablejs/dist/resizable.min.js"></script>

    <script src="../js/pp.js"></script>
</body>
</html>