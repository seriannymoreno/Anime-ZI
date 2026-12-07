<?php
session_start();

// Verifica si el usuario ha iniciado sesión y obtiene el rol
$usuario_ha_iniciado_sesion = isset($_SESSION['u_usuario']);
$es_administrador = isset($_SESSION['u_rol']) && $_SESSION['u_rol'] == 1;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Anime-zi</title>
    <link rel="stylesheet" href="css/home.css"> 
    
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
                    <li><a href="index.php">inicio</a></li>
                    <?php if ($usuario_ha_iniciado_sesion): ?>
                    <li class="dropdown">
                        <a href="paginas_php/product.php" class="dropbtn">Camisetas</a>
                        <div class="dropdown-content">
                            <a href="paginas_php/product.php">Camisetas</a>
                            <a href="paginas_php/pp.php">Camisetas Personalizadas</a>
                        </div>
                    </li>
                <?php endif; ?>
                     <li class="dropdown">
                        <a href="paginas_php/quinesomos.php "class="dropbtn">Quiénes Somos</a>
                        <div class="dropdown-content">
                           <a href="paginas_php/quinesomos.php ">Quiénes Somos</a>
                           <a href="paginas_php/contacto.php">Contacto</a>

                        </div>
                    </li>


                    <li class="dropdown">
                        <a href="paginas_php/faq.php" class="dropbtn">FAQ</a>
                        <div class="dropdown-content">
                            <a href="paginas_php/FAQ.php">Devolución del producto</a>
                            <a href="paginas_php/ar.php">Cómo funciona la realidad aumentada en Animezi?</a>
                            <a href="paginas_php/pagos-envios.php">Pagos y Envíos</a>
                            <a href="paginas/registro.html">Registrate</a>
                        </div>
                    </li>
                    
                    <?php if ($es_administrador): ?>
                    <li class="dropdown">
                        <a href="#" class="dropbtn">Listas</a>
                        <div class="dropdown-content">
                            <a href="listas/listaregistro.php">Lista de clientes</a>
                            <a href="listas/listaproductos.php">Lista de productos</a>
                        </div>
                    </li>
                    <?php endif; ?>

                    <span class="titulo3">Anime</span><span class="titulo2">-zi</span>

                    <li> <a href="paginas_php/perfil.php"><i class="fa-solid fa-user"></i></a></li>
                    <li><a href="paginas_php/recomp.php"><i class="fa-solid fa-gamepad"></i></a></li>

                    <!-- Carrito -->
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" class="icon-car">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 3h1.386c.51 0 .955.343 1.087.835l.383 1.437M7.5 14.25a3 3 0 00-3 3h15.75m-12.75-3h11.218c1.121-2.3 2.1-4.684 2.924-7.138a60.114 60.114 0 00-16.536-1.84M7.5 14.25L5.106 5.272M6 20.25a.75.75 0 11-1.5 0 .75.75 0 011.5 0zm12.75 0a.75.75 0 11-1.5 0 .75.75 0 011.5 0z" />
                       </svg>
                       <!-- Mostrar carrito solo si el usuario ha iniciado sesión y no es administrador -->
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
    <div class="inicio-informativo">
        <div class="texto-informativo">
            <h2 class="titulo">¡Bienvenido a Anime-zi!    <img src="img/logorojo.jpg" alt="logo animezi" class="logo"></h2>
                <p>Sumérgete en el vibrante universo del anime con nuestra colección exclusiva de camisetas personalizadas. <br>En ANIME-ZI, fusionamos la pasión por el anime con el arte de la moda para ofrecerte piezas únicas que reflejan tu estilo y amor por este fascinante mundo. Nuestros productos abarcan desde la A a la Z, asegurando que siempre encontrarás algo que se adapte perfectamente a tu gusto y personalidad. Explora y descubre cómo cada pieza puede convertirse en una expresión de tu pasión por el anime.</p>
    
            <div class="collage">
                <div class="imagen">
                  <img src="img/izukocami.jpg" alt="Imagen 2">
                </div>
                <div class="imagen">
                  <img src="img/estamapos/diseñ (5).png" alt="Imagen 3">
                </div>
                <div class="imagen">
                  <img src="img/gokucami.jpg" alt="Imagen 4">
                </div>
                <div class="imagen">
                  <img src="img/estamapos/diseñ (12).png" alt="Imagen 5">
                </div>
            </div>
            
        </div> 


    </div>
        <h1 class="texto2">ANIMEZI TE OFRECE :</h1>
        <p class="descripcion-tienda">Animezi te brinda una experiencia única con camisetas personalizadas que capturan la esencia de tus animes favoritos.<br>
            Diseños innovadores, materiales de alta calidad y la última tecnología en realidad aumentada hacen de nuestras camisetas la mejor elección para los verdaderos fans del anime.<br> 
            Personaliza, descubre y destaca con Anime-zi.
        </p>
<div class="contenedor">
    <div class="tarjeta">
        <img src="img/tarjeta (4).gif" alt="Imagen 4">
        <div class="texto-adicional">
            <h3>Realidad Aumentada en tus Camisetas</h3>
            <p>Experimenta la magia de la realidad aumentada con nuestras camisetas. Usa tu celular para ver cómo los personajes cobran vida.</p>
            <p><a href="paginas_php/ar.php">Descubre más sobre nuestras camisetas con AR</a></p>
        </div>
    </div>

    <div class="tarjeta">
        <img src="img/tarjeta (3).gif" alt="Imagen 3">
        <div class="texto-adicional">
            <h3>Pagos Contra Entrega y Envíos</h3>
            <p>Compra con confianza con nuestra opción de pagos contra entrega y disfruta de envíos rápidos</p>
            <p><a href="paginas_php/pagos-envios.php">Más información sobre pagos y envíos aquí</a></p>
        </div>
    </div>

    <div class="tarjeta">
        <img src="img/tarjeta (2).gif" alt="Imagen 2">
        <div class="texto-adicional">
            <h3>Personaliza tu Camiseta</h3>
            <p>Crea tu propio diseño único con nuestra herramienta de personalización. Elige colores, personajes y añade tu toque especial.</p>
            <?php if ($usuario_ha_iniciado_sesion): ?>
            <p><a href="paginas_php/pp.php">Descubre más sobre la personalización aquí</a></p>
            <?php endif; ?>
        </div>
    </div>

    <div class="tarjeta">
        <img src="img/tarjeta (1).gif" alt="Imagen 1">
        <div class="texto-adicional">
            <h3>Catálogo Virtual</h3>
            <p>Explora nuestro catálogo virtual y descubre la amplia gama de camisetas disponibles. Encuentra la que más te guste.</p>
            <?php if ($usuario_ha_iniciado_sesion): ?>
            <p>Explora el catálogo virtual aquí: <a href="paginas_php/galeria_productos.php" class="tarj-enlace">Galeria</a></p>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- productos -->
<section class="top-products">
    <h1 class="heading-1">Mejores productos</h1>
    <div class="container-options">
        <span class="active">Destacados</span>
        <span>Más recientes</span>
        <span>Mejores vendidos</span>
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
        <!-- Div para mostrar comentarios -->
        <div class="item" data-title="Estamp:Yumeko" data-description="Descubre nuestra camiseta de anime,confeccionada con 100% algodón de alta calidad." data-price="$27,800" data-image="img/yumecocami.jpg" data-talla="L">
            <figure class="container-img">
                <img src="img/yumecocami.jpg" alt="yumeko">
                <span class="discount">15%</span>
                <div class="button-group">
                    <a href="#" class="remove-decoration view-product"><span><i class="fa-solid fa-eye"></i></span></a>
                    <span><i class="fa-solid fa-heart"></i></span>
                    <span class="show-reviews"><i class="fa-solid fa-comments"></i></span>
                </div>
            </figure>
            
            <!-- Overlay -->
            <div class="overlay hidden"></div>
            <!-- Reseñas del Producto como Modal -->
            <div class="product-review-modal hidden">
                <h3>Reseñas del Producto:</h3>
                <div id="review-list">
                    <!-- Reseñas existentes -->
                </div>
                <div class="review-form">
                    <h3>Escribe una reseña</h3>
                    <form id="review-form">
                        <label for="username">Correo:</label>
                        <input type="email" id="username" name="username" required>
                        <label for="rating">Calificación:</label>
                        <select id="rating" name="rating" required>
                            <option value="5">5 - Excelente</option>
                            <option value="4">4 - Muy bueno</option>
                            <option value="3">3 - Bueno</option>
                            <option value="2">2 - Regular</option>
                            <option value="1">1 - Malo</option>
                        </select>
                        <label for="review">Reseña:</label>
                        <textarea id="review" name="review" rows="4" required></textarea>  <!-- Elemento para mostrar puntos ganados -->
                        <div id="points-message"></div>
                        <button type="submit">Enviar Reseña</button>
                    </form>
                </div>
                <button class="close-modal">Cerrar</button>
            </div>
            

            <div class="info-producto">
                <div class="stars">
                    
                    <i class="fa-solid fa-star"></i>
                    <i class="fa-solid fa-star"></i>
                    <i class="fa-solid fa-star"></i>
                    <i class="fa-solid fa-star"></i>
                    <i class="fa-solid fa-star"></i>

                </div>
                <h2>Estamp:Yumeko</h2>
                <p class="price">$27.800</p>

                <p class="price2"><span>$33.350</span></p>
            </div>
        </div>
        <div class="item" data-title="Estamp:Goku" data-description="Descubre nuestra camiseta de anime,confeccionada con 100% algodón de alta calidad." data-price="$27,800" data-image="img/gokucami.jpg" data-talla="L">
            <figure class="container-img">
                <img src="img/gokucami.jpg" alt="goku">
                <span class="discount">15%</span>
                <div class="button-group">
                    <a href="#" class="remove-decoration view-product"><span><i class="fa-solid fa-eye"></i></span></a>
                    <span><i class="fa-solid fa-heart"></i></span>
                    <span class="show-reviews"><i class="fa-solid fa-comments"></i></span>
                </div>
            </figure>
            
            <!-- Overlay -->
            <div class="overlay hidden"></div>
            <!-- Reseñas del Producto como Modal -->
            <div class="product-review-modal hidden">
                <h3>Reseñas del Producto:</h3>
                <div id="review-list">
                    <!-- Reseñas existentes -->
                </div>
                <div class="review-form">
                    <h3>Escribe una reseña</h3>
                    <form id="review-form">
                        <label for="username">Correo:</label>
                        <input type="email" id="username" name="username" required>
                        <label for="rating">Calificación:</label>
                        <select id="rating" name="rating" required>
                            <option value="5">5 - Excelente</option>
                            <option value="4">4 - Muy bueno</option>
                            <option value="3">3 - Bueno</option>
                            <option value="2">2 - Regular</option>
                            <option value="1">1 - Malo</option>
                        </select>
                        <label for="review">Reseña:</label>
                        <textarea id="review" name="review" rows="4" required></textarea>
                          <!-- Elemento para mostrar puntos ganados -->
                          <div id="points-message"></div>
                        <button type="submit">Enviar Reseña</button>
                    </form>
                </div>
                <button class="close-modal">Cerrar</button>
            </div>
            
 
            <!-- la informacion no va justa a la img -->
            <div class="info-producto">
                <div class="stars">
                    
                    <i class="fa-solid fa-star"></i>
                    <i class="fa-solid fa-star"></i>
                    <i class="fa-solid fa-star"></i>
                    <i class="fa-solid fa-star"></i>
                    <i class="fa-solid fa-star"></i>

                </div>
                <h2>Estamp:Goku</h2>
                <p class="price">$27.800</p>
                <p class="price2"><span>$33.350</span></p>
            </div>
        </div>
        <div class="item"  data-title="Estamp:Goku" data-description="Descubre nuestra camiseta de anime,confeccionada con 100% algodón de alta calidad." data-price="$24,900" data-image="img/gokucami2.jpg" data-talla="M">
            <figure class="container-img">
                <img src="img/gokucami2.jpg" alt="goku">
                <span class="discount">15%</span>
                <div class="button-group">
                    <a href="#" class="remove-decoration view-product"><span><i class="fa-solid fa-eye"></i></span></a>
                    <span><i class="fa-solid fa-heart"></i></span>
                    <span class="show-reviews"><i class="fa-solid fa-comments"></i></span>
                </div>
            </figure>
            
            <!-- Overlay -->
            <div class="overlay hidden"></div>
            <!-- Reseñas del Producto como Modal -->
            <div class="product-review-modal hidden">
                <h3>Reseñas del Producto:</h3>
                <div id="review-list">
                    <!-- Reseñas existentes -->
                </div>
                <div class="review-form">
                    <h3>Escribe una reseña</h3>
                    <form id="review-form">
                        <label for="username">correo:</label>
                        <input type="email" id="username" name="username" required>
                        <label for="rating">Calificación:</label>
                        <select id="rating" name="rating" required>
                            <option value="5">5 - Excelente</option>
                            <option value="4">4 - Muy bueno</option>
                            <option value="3">3 - Bueno</option>
                            <option value="2">2 - Regular</option>
                            <option value="1">1 - Malo</option>
                        </select>
                        <label for="review">Reseña:</label>
                        <textarea id="review" name="review" rows="4" required></textarea> 
                        <div id="points-message"></div>
                        <button type="submit">Enviar Reseña</button>
                    </form>
                </div>
                <button class="close-modal">Cerrar</button>
            </div>
            <div class="info-producto">
                <div class="stars">
                    
                    <i class="fa-solid fa-star"></i>
                    <i class="fa-solid fa-star"></i>
                    <i class="fa-solid fa-star"></i>
                    <i class="fa-solid fa-star"></i>
                    <i class="fa-solid fa-star"></i>

                </div>
                <h2>Estamp:Goku</h2>
                <p class="price">$24.900</p>
                <p class="price2"><span>$29.000</span></p>
            </div>
        </div>
        
        <div class="item" data-title="Estamp:Anime" data-description="Descubre nuestra camiseta de anime,confeccionada con 100% algodón de alta calidad." data-price="$24,900" data-image="img/animecami10.jpg" data-talla="XL">
            <figure class="container-img">
                <img src="img/animecami10.jpg" alt="Anime">
                <span class="discount">15%</span>
                <div class="button-group">
                    <a href="#" class="remove-decoration view-product"><span><i class="fa-solid fa-eye"></i></span></a>
                    <span><i class="fa-solid fa-heart"></i></span>
                    <span class="show-reviews"><i class="fa-solid fa-comments"></i></span>
                </div>
            </figure>
            
            <!-- Overlay -->
            <div class="overlay hidden"></div>
            <!-- Reseñas del Producto como Modal -->
            <div class="product-review-modal hidden">
                <h3>Reseñas del Producto:</h3>
                <div id="review-list">
                    <!-- Reseñas existentes -->
                </div>
                <div class="review-form">
                    <h3>Escribe una reseña</h3>
                    <form id="review-form">
                        <label for="username">Correo:</label>
                        <input type="email" id="username" name="username" required>
                        <label for="rating">Calificación:</label>
                        <select id="rating" name="rating" required>
                            <option value="5">5 - Excelente</option>
                            <option value="4">4 - Muy bueno</option>
                            <option value="3">3 - Bueno</option>
                            <option value="2">2 - Regular</option>
                            <option value="1">1 - Malo</option>
                        </select>
                        <label for="review">Reseña:</label>
                        <textarea id="review" name="review" rows="4" required></textarea> 
                        <div id="points-message"></div>
                        <button type="submit">Enviar Reseña</button>
                    </form>
                </div>
                <button class="close-modal">Cerrar</button>
            </div>
            <div class="info-producto">
                <div class="stars">
                    
                    <i class="fa-solid fa-star"></i>
                    <i class="fa-solid fa-star"></i>
                    <i class="fa-solid fa-star"></i>
                    <i class="fa-solid fa-star"></i>
                    <i class="fa-solid fa-star"></i>

                </div>
                <h2>Estamp:Anime</h2>
                <p class="price">$24.900</p>
               
                <p class="price2"><span>$29.000</span></p>
            </div>
        </div>
        <!-- mas recientes -->
        <div class="item" data-title="Estamp:Naruto" data-description="Descubre nuestra camiseta de anime,confeccionada con 100% algodón de alta calidad." data-price="$27,900" data-image="img/narutocami.jpg" data-talla="s" data-fecha="2024-05-15">
            <figure class="container-img">
                <img src="img/narutocami.jpg" alt="naruto">
                <span class="discount">15%</span>
                <div class="button-group">
                    <a href="#" class="remove-decoration view-product"><span><i class="fa-solid fa-eye"></i></span></a>
                    <span><i class="fa-solid fa-heart"></i></span>
                    <span class="show-reviews"><i class="fa-solid fa-comments"></i></span>
                </div>
            </figure>
            
            <!-- Overlay -->
            <div class="overlay hidden"></div>
            <!-- Reseñas del Producto como Modal -->
            <div class="product-review-modal hidden">
                <h3>Reseñas del Producto:</h3>
                <div id="review-list">
                    <!-- Reseñas existentes -->
                </div>
                <div class="review-form">
                    <h3>Escribe una reseña</h3>
                    <form id="review-form">
                        <label for="username">Correo:</label>
                        <input type="email" id="username" name="username" required>
                        <label for="rating">Calificación:</label>
                        <select id="rating" name="rating" required>
                            <option value="5">5 - Excelente</option>
                            <option value="4">4 - Muy bueno</option>
                            <option value="3">3 - Bueno</option>
                            <option value="2">2 - Regular</option>
                            <option value="1">1 - Malo</option>
                        </select>
                        <label for="review">Reseña:</label>
                        <textarea id="review" name="review" rows="4" required></textarea>
                        <button type="submit">Enviar Reseña</button>
                    </form>
                </div>
                <button class="close-modal">Cerrar</button>
            </div>
            <div class="info-producto">
                <div class="stars">
                    
                    <i class="fa-solid fa-star"></i>
                    <i class="fa-solid fa-star"></i>
                    <i class="fa-solid fa-star"></i>
                    <i class="fa-solid fa-star"></i>
                    <i class="fa-solid fa-star"></i>

                </div>
                <h2>Estamp:Naruto</h2>
                <p class="price">$27.900</p>
                <p class="price2"><span>$33.400</span></p>
            </div>
        </div>
        <div class="item" data-title="Estamp:Deat Note" data-description="Descubre nuestra camiseta de anime,confeccionada con 100% algodón de alta calidad." data-price="$26,500" data-image="img/deatcami.jpg" data-talla="L" data-fecha="2024-05-16">
            <figure class="container-img">
                <img src="img/deatcami.jpg" alt="deat note">
                <span class="discount">15%</span>
                <div class="button-group">
                    <a href="#" class="remove-decoration view-product"><span><i class="fa-solid fa-eye"></i></span></a>
                    <span><i class="fa-solid fa-heart"></i></span>
                    <span class="show-reviews"><i class="fa-solid fa-comments"></i></span>
                </div>
            </figure>
            
            <!-- Overlay -->
            <div class="overlay hidden"></div>
            <!-- Reseñas del Producto como Modal -->
            <div class="product-review-modal hidden">
                <h3>Reseñas del Producto:</h3>
                <div id="review-list">
                    <!-- Reseñas existentes -->
                </div>
                <div class="review-form">
                    <h3>Escribe una reseña</h3>
                    <form id="review-form">
                        <label for="username">Correo:</label>
                        <input type="email" id="username" name="username" required>
                        <label for="rating">Calificación:</label>
                        <select id="rating" name="rating" required>
                            <option value="5">5 - Excelente</option>
                            <option value="4">4 - Muy bueno</option>
                            <option value="3">3 - Bueno</option>
                            <option value="2">2 - Regular</option>
                            <option value="1">1 - Malo</option>
                        </select>
                        <label for="review">Reseña:</label>
                        <textarea id="review" name="review" rows="4" required></textarea>
                        <button type="submit">Enviar Reseña</button>
                    </form>
                </div>
                <button class="close-modal">Cerrar</button>
            </div>
            
 
            <!-- la informacion no va justa a la img -->
            <div class="info-producto">
                <div class="stars">
                    
                    <i class="fa-solid fa-star"></i>
                    <i class="fa-solid fa-star"></i>
                    <i class="fa-solid fa-star"></i>
                    <i class="fa-solid fa-star"></i>
                    <i class="fa-solid fa-star"></i>
                    <!-- <i class="fa-regular fa-star"></i> -->

                </div>
                <h2>Estamp:Deat note</h2>
                <p class="price">$26.500</p>
                <!-- <button class="btn-comprar" data-id="1" data-title="Estamp:Deat Note" data-price="17800" onclick="agregarAlCarrito(this)"><i class="fa-solid fa-basket-shopping"></i></button> -->
                <p class="price2"><span>$31.800</span></p>
            </div>
        </div>
        <div class="item"  data-title="Estamp:Akira" data-description="Descubre nuestra camiseta de anime,confeccionada con 100% algodón de alta calidad." data-price="$24,900" data-image="img/akiracami.jpg" data-talla="M" data-fecha="2024-05-14">
            <figure class="container-img">
                <img src="img/akiracami.jpg" alt="akira">
                <span class="discount">15%</span>
                <div class="button-group">
                    <a href="#" class="remove-decoration view-product"><span><i class="fa-solid fa-eye"></i></span></a>
                    <span><i class="fa-solid fa-heart"></i></span>
                    <span class="show-reviews"><i class="fa-solid fa-comments"></i></span>
                </div>
            </figure>
            
            <!-- Overlay -->
            <div class="overlay hidden"></div>
            <!-- Reseñas del Producto como Modal -->
            <div class="product-review-modal hidden">
                <h3>Reseñas del Producto:</h3>
                <div id="review-list">
                    <!-- Reseñas existentes -->
                </div>
                <div class="review-form">
                    <h3>Escribe una reseña</h3>
                    <form id="review-form">
                        <label for="username">Correo:</label>
                        <input type="email" id="username" name="username" required>
                        <label for="rating">Calificación:</label>
                        <select id="rating" name="rating" required>
                            <option value="5">5 - Excelente</option>
                            <option value="4">4 - Muy bueno</option>
                            <option value="3">3 - Bueno</option>
                            <option value="2">2 - Regular</option>
                            <option value="1">1 - Malo</option>
                        </select>
                        <label for="review">Reseña:</label>
                        <textarea id="review" name="review" rows="4" required></textarea>
                        <button type="submit">Enviar Reseña</button>
                    </form>
                </div>
                <button class="close-modal">Cerrar</button>
            </div>
            <div class="info-producto">
                <div class="stars">
                    
                    <i class="fa-solid fa-star"></i>
                    <i class="fa-solid fa-star"></i>
                    <i class="fa-solid fa-star"></i>
                    <i class="fa-solid fa-star"></i>
                    <i class="fa-solid fa-star"></i>

                </div>
                <h2>Estamp:Akira</h2>
                <p class="price">$24.900</p>
                <p class="price2"><span>$29.000</span></p>
            </div>
        </div>
        
        <div class="item" data-title="Estamp:kimetsu no Yaiba" data-description="Descubre nuestra camiseta de anime,confeccionada con 100% algodón de alta calidad." data-price="$32,500" data-image="img/kimetcami.jpg" data-talla="XL" data-fecha="2024-05-17">
            <figure class="container-img">
                <img src="img/kimetcami.jpg" alt="kimetsu no Yaiba">
                <span class="discount">15%</span>
                <div class="button-group">
                    <a href="#" class="remove-decoration view-product"><span><i class="fa-solid fa-eye"></i></span></a>
                    <span><i class="fa-solid fa-heart"></i></span>
                    <span class="show-reviews"><i class="fa-solid fa-comments"></i></span>
                </div>
            </figure>
            
            <!-- Overlay -->
            <div class="overlay hidden"></div>
            <!-- Reseñas del Producto como Modal -->
            <div class="product-review-modal hidden">
                <h3>Reseñas del Producto:</h3>
                <div id="review-list">
                    <!-- Reseñas existentes -->
                </div>
                <div class="review-form">
                    <h3>Escribe una reseña</h3>
                    <form id="review-form">
                        <label for="username">Correo:</label>
                        <input type="email" id="username" name="username" required>
                        <label for="rating">Calificación:</label>
                        <select id="rating" name="rating" required>
                            <option value="5">5 - Excelente</option>
                            <option value="4">4 - Muy bueno</option>
                            <option value="3">3 - Bueno</option>
                            <option value="2">2 - Regular</option>
                            <option value="1">1 - Malo</option>
                        </select>
                        <label for="review">Reseña:</label>
                        <textarea id="review" name="review" rows="4" required></textarea>
                        <button type="submit">Enviar Reseña</button>
                    </form>
                </div>
                <button class="close-modal">Cerrar</button>
            </div>
            <div class="info-producto">
                <div class="stars">
                    
                    <i class="fa-solid fa-star"></i>
                    <i class="fa-solid fa-star"></i>
                    <i class="fa-solid fa-star"></i>
                    <i class="fa-solid fa-star"></i>
                    <i class="fa-solid fa-star"></i>

                </div>
                <h2>Estamp:Kimetsu no Yaiba</h2>
                <p class="price">$32.500</p>
                <p class="price2"><span>$39.000</span></p>
            </div>
        </div>
        <!-- mas vendidos -->
        <div class="item" data-title="Estamp:Anime" data-description="Descubre nuestra camiseta de anime,confeccionada con 100% algodón de alta calidad." data-price="$32,500" data-image="img/animecami.jpg" data-talla="s" data-popularidad="100">
            <figure class="container-img">
                <img src="img/animecami.jpg" alt="anime">
                <span class="discount">15%</span>
                <div class="button-group">
                    <a href="#" class="remove-decoration view-product"><span><i class="fa-solid fa-eye"></i></span></a>
                    <span><i class="fa-solid fa-heart"></i></span>
                    <span class="show-reviews"><i class="fa-solid fa-comments"></i></span>
                </div>
            </figure>
            
            <!-- Overlay -->
            <div class="overlay hidden"></div>
            <!-- Reseñas del Producto como Modal -->
            <div class="product-review-modal hidden">
                <h3>Reseñas del Producto:</h3>
                <div id="review-list">
                    <!-- Reseñas existentes -->
                </div>
                <div class="review-form">
                    <h3>Escribe una reseña</h3>
                    <form id="review-form">
                        <label for="username">Correo:</label>
                        <input type="email" id="username" name="username" required>
                        <label for="rating">Calificación:</label>
                        <select id="rating" name="rating" required>
                            <option value="5">5 - Excelente</option>
                            <option value="4">4 - Muy bueno</option>
                            <option value="3">3 - Bueno</option>
                            <option value="2">2 - Regular</option>
                            <option value="1">1 - Malo</option>
                        </select>
                        <label for="review">Reseña:</label>
                        <textarea id="review" name="review" rows="4" required></textarea>
                        <button type="submit">Enviar Reseña</button>
                    </form>
                </div>
                <button class="close-modal">Cerrar</button>
            </div>
            <div class="info-producto">
                <div class="stars">
                    <i class="fa-solid fa-star"></i>
                    <i class="fa-solid fa-star"></i>
                    <i class="fa-solid fa-star"></i>
                    <i class="fa-solid fa-star"></i>
                    <i class="fa-solid fa-star"></i>

                </div>
                <h2>Estamp:Anime</h2>
                <p class="price">$32.500</p>
                <p class="price2"><span>$39.000</span></p>
            </div>
        </div>
        <div class="item" data-title="Estamp:Anime" data-description="Descubre nuestra camiseta de anime,confeccionada con 100% algodón de alta calidad." data-price="$31,500" data-image="img/camis_disen1.jpg" data-talla="M"  data-popularidad="80">
            <figure class="container-img">
                <img src="img/camis_disen1.jpg" alt="Anime">
                <span class="discount">15%</span>
                <div class="button-group">
                    <a href="#" class="remove-decoration view-product"><span><i class="fa-solid fa-eye"></i></span></a>
                    <span><i class="fa-solid fa-heart"></i></span>
                    <span class="show-reviews"><i class="fa-solid fa-comments"></i></span>
                </div>
            </figure>
            
            <!-- Overlay -->
            <div class="overlay hidden"></div>
            <!-- Reseñas del Producto como Modal -->
            <div class="product-review-modal hidden">
                <h3>Reseñas del Producto:</h3>
                <div id="review-list">
                    <!-- Reseñas existentes -->
                </div>
                <div class="review-form">
                    <h3>Escribe una reseña</h3>
                    <form id="review-form">
                        <label for="username">Correo:</label>
                        <input type="email" id="username" name="username" required>
                        <label for="rating">Calificación:</label>
                        <select id="rating" name="rating" required>
                            <option value="5">5 - Excelente</option>
                            <option value="4">4 - Muy bueno</option>
                            <option value="3">3 - Bueno</option>
                            <option value="2">2 - Regular</option>
                            <option value="1">1 - Malo</option>
                        </select>
                        <label for="review">Reseña:</label>
                        <textarea id="review" name="review" rows="4" required></textarea>
                        <button type="submit">Enviar Reseña</button>
                    </form>
                </div>
                <button class="close-modal">Cerrar</button>
            </div>
            <div class="info-producto">
                <div class="stars">
                    <i class="fa-solid fa-star"></i>
                    <i class="fa-solid fa-star"></i>
                    <i class="fa-solid fa-star"></i>
                    <i class="fa-solid fa-star"></i>
                    <i class="fa-solid fa-star"></i>
                </div>
                <h2>Estamp:anime</h2>
                <p class="price">$31.500</p>
                <p class="price2"><span>$37.800</span></p>
            </div>
        </div>

        <div class="item" data-title="Estamp:Tokio Revengers" data-description="Descubre nuestra camiseta de anime,confeccionada con 100% algodón de alta calidad." data-price="$32,500" data-image="img/tokiocami.jpg" data-talla="XL" data-popularidad="120">
            <figure class="container-img">
                <img src="img/tokiocami.jpg" alt="Tokio Revengers">
                <span class="discount">15%</span>
                <div class="button-group">
                    <a href="#" class="remove-decoration view-product"><span><i class="fa-solid fa-eye"></i></span></a>
                    <span><i class="fa-solid fa-heart"></i></span>
                    <span class="show-reviews"><i class="fa-solid fa-comments"></i></span>
                </div>
            </figure>
            
            <!-- Overlay -->
            <div class="overlay hidden"></div>
            <!-- Reseñas del Producto como Modal -->
            <div class="product-review-modal hidden">
                <h3>Reseñas del Producto:</h3>
                <div id="review-list">
                    <!-- Reseñas existentes -->
                </div>
                <div class="review-form">
                    <h3>Escribe una reseña</h3>
                    <form id="review-form">
                        <label for="username">Correo:</label>
                        <input type="email" id="username" name="username" required>
                        <label for="rating">Calificación:</label>
                        <select id="rating" name="rating" required>
                            <option value="5">5 - Excelente</option>
                            <option value="4">4 - Muy bueno</option>
                            <option value="3">3 - Bueno</option>
                            <option value="2">2 - Regular</option>
                            <option value="1">1 - Malo</option>
                        </select>
                        <label for="review">Reseña:</label>
                        <textarea id="review" name="review" rows="4" required></textarea>
                        <button type="submit">Enviar Reseña</button>
                    </form>
                </div>
                <button class="close-modal">Cerrar</button>
            </div>
            <div class="info-producto">
                <div class="stars">
                    
                    <i class="fa-solid fa-star"></i>
                    <i class="fa-solid fa-star"></i>
                    <i class="fa-solid fa-star"></i>
                    <i class="fa-solid fa-star"></i>
                    <i class="fa-solid fa-star"></i>

                </div>
                <h2>Estamp:Rokyo revengers</h2>
                <p class="price">$32.500</p>
                <p class="price2"><span>$39.000</span></p>
            </div>
        </div>
        <div class="item" data-title="Estamp:anime" data-description="Descubre nuestra camiseta de anime,confeccionada con 100% algodón de alta calidad." data-price="$32,500" data-image="img/camis_disen3.jpg" data-talla="M"  data-popularidad="90">
            <figure class="container-img">
                <img src="img/camis_disen3.jpg" alt="anime">
                <span class="discount">15%</span>
                <div class="button-group">
                    <a href="#" class="remove-decoration view-product"><span><i class="fa-solid fa-eye"></i></span></a>
                    <span><i class="fa-solid fa-heart"></i></span>
                    <span class="show-reviews"><i class="fa-solid fa-comments"></i></span>
                </div>
            </figure>
            
            <!-- Overlay -->
            <div class="overlay hidden"></div>
            <!-- Reseñas del Producto como Modal -->
            <div class="product-review-modal hidden">
                <h3>Reseñas del Producto:</h3>
                <div id="review-list">
                    <!-- Reseñas existentes -->
                </div>
                <div class="review-form">
                    <h3>Escribe una reseña</h3>
                    <form id="review-form">
                        <label for="username">Correo:</label>
                        <input type="email" id="username" name="username" required>
                        <label for="rating">Calificación:</label>
                        <select id="rating" name="rating" required>
                            <option value="5">5 - Excelente</option>
                            <option value="4">4 - Muy bueno</option>
                            <option value="3">3 - Bueno</option>
                            <option value="2">2 - Regular</option>
                            <option value="1">1 - Malo</option>
                        </select>
                        <label for="review">Reseña:</label>
                        <textarea id="review" name="review" rows="4" required></textarea>
                        <button type="submit">Enviar Reseña</button>
                    </form>
                </div>
                <button class="close-modal">Cerrar</button>
            </div>
            <div class="info-producto">
                <div class="stars">
                    
                    <i class="fa-solid fa-star"></i>
                    <i class="fa-solid fa-star"></i>
                    <i class="fa-solid fa-star"></i>
                    <i class="fa-solid fa-star"></i>
                    <i class="fa-solid fa-star"></i>

                </div>
                <h2>Estamp:Anime</h2>
                <p class="price">$32.500</p>
            
                <p class="price2"><span>$39.000</span></p>
            </div>
        </div>
       
        
    </div>

</section>

<!--  -->
<div class="container2">
    <div class="image-container">
        <img src="img/animecami (1).jpg" alt="Imagen 1">
        <img src="img/animecami (2).jpg" alt="Imagen 2">
        <img src="img/animecami (3).jpg" alt="Imagen 3">
        <img src="img/animecami (9).jpg" alt="Imagen 4">
        <img src="img/animecami (5).jpg" alt="Imagen 5">
        <img src="img/animecami (6).jpg" alt="Imagen 6">
        <img src="img/animecami (7).jpg" alt="Imagen 7">
        <img src="img/animecami10.jpg" alt="Imagen 8">
        <img src="img/animecami.jpg" alt="Imagen 5">
        <img src="img/citruscami.jpg" alt="Imagen 6">
        <img src="img/gokucami2.jpg" alt="Imagen 7">
        <img src="img/izukocami.jpg" alt="Imagen 8">
        <img src="img/animecami (7).jpg" alt="Imagen 7">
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
                    <li><a href="index.php">inicio</a></li>
                    <?php if ($usuario_ha_iniciado_sesion): ?>
                    <li><a href="paginas_php/product.php">Camisetas</a></li>
                    <li><a href="paginas_php/pp.php">camisetas-Personalizadas</a></li>
                    <?php endif; ?>
                    <li><a href="paginas/registro.html">Registrate</a></li>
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
    <script src="js/home.js"></script>

</body>
</html>