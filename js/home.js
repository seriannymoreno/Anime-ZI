
document.addEventListener('DOMContentLoaded', function () {
    const loginLink = document.getElementById('login');
    const logoutLink = document.getElementById('logout');
    const protectedLinks = document.querySelectorAll('.protected');

    function showProtectedLinks() {
        protectedLinks.forEach(link => link.style.display = 'inline');
        loginLink.style.display = 'none';
        logoutLink.style.display = 'inline';
    }

    function hideProtectedLinks() {
        protectedLinks.forEach(link => link.style.display = 'none');
        loginLink.style.display = 'inline';
        logoutLink.style.display = 'none';
    }

    loginLink.addEventListener('click', function (e) {
        e.preventDefault();
        // Aquí iría el código para manejar el inicio de sesión (e.g., verificación del usuario)
        showProtectedLinks();
    });

    logoutLink.addEventListener('click', function (e) {
        e.preventDefault();
        // Aquí iría el código para manejar el cierre de sesión
        hideProtectedLinks();
    });

    // Simulamos un estado de usuario autenticado para demostración
    const isAuthenticated = false; 
    if (isAuthenticated) {
        showProtectedLinks();
    }
});



function mostrarProductosDestacados() {
    // Ocultar todos los productos
    productosRecientes.forEach(producto => {
        producto.style.display = 'none';
    });
     // Ocultar todos los productos
     productosVendidos.forEach(producto => {
        producto.style.display = 'none';
    });
    // Mostrar solo los productos destacados
    productosDestacados.forEach(producto => {
         producto.style.display = 'block';
     });
}
// Función para mostrar solo los productos recientes
function mostrarProductosRecientes() {
    // Ocultar todos los productos
    productosDestacados.forEach(producto => {
        producto.style.display = 'none';
    });

    // Mostrar solo los productos recientes
    productosRecientes.forEach(producto => {
        producto.style.display = 'block';
    });
}

// Función para mostrar solo los productos más vendidos
function mostrarProductosVendidos() {
    // Ocultar todos los productos
    productosDestacados.forEach(producto => {
        producto.style.display = 'none';
    });

    // Mostrar solo los productos más vendidos
    productosVendidos.forEach(producto => {
        producto.style.display = 'block';
    });
}

// Obtener los elementos relevantes del DOM
const destacadosBtn = document.querySelector('.container-options span.active');
const recientesBtn = document.querySelector('.container-options span:nth-child(2)');
const vendidosBtn = document.querySelector('.container-options span:nth-child(3)');
const productosDestacados = document.querySelectorAll('.item');
const productosRecientes = document.querySelectorAll('.item[data-fecha]');
const productosVendidos = document.querySelectorAll('.item[data-popularidad]');

// Asignar el evento clic a cada botón
destacadosBtn.addEventListener('click', mostrarProductosDestacados);
recientesBtn.addEventListener('click', mostrarProductosRecientes);
vendidosBtn.addEventListener('click', mostrarProductosVendidos);




//funcion para el producto 
document.addEventListener('DOMContentLoaded', function() {
    const productDetails = document.getElementById('product-details');
    const overlay = document.createElement('div');
    overlay.id = 'overlay';
    document.body.appendChild(overlay);

    document.querySelectorAll('.fa-eye').forEach(button => {
        button.addEventListener('click', function(event) {
            event.preventDefault();
            const item = this.closest('.item');
            const title = item.querySelector('h2').innerText;
            const description = item.dataset.description;
            const price = item.querySelector('.price').innerText;
            const image = item.querySelector('img').src;
            const size = item.dataset.talla; // Obtener la talla del atributo data-talla

            document.getElementById('product-title').innerText = title;
            document.getElementById('product-description').innerText = description;
            document.getElementById('product-price').innerText = price;
            document.getElementById('product-image').src = image;

            // Mostrar la talla
            document.getElementById('product-size').innerText = `Talla: ${size}`;
            document.getElementById('product-size').style.display = 'block';

            document.getElementById('product-title').style.display = 'block';
            document.getElementById('product-description').style.display = 'block';
            document.getElementById('product-price').style.display = 'block';
            document.getElementById('product-image').style.display = 'block';
            productDetails.querySelector('.close-btn').style.display = 'block';

            productDetails.classList.remove('hidden');
            productDetails.style.display = 'block';
            overlay.style.display = 'block';
        });
    });

    overlay.addEventListener('click', function() {
        productDetails.classList.add('hidden');
        productDetails.style.display = 'none';
        this.style.display = 'none';
    });

    const closeButton = document.createElement('button');
    closeButton.classList.add('close-btn');
    closeButton.innerHTML = '&times;';
    closeButton.addEventListener('click', function() {
        productDetails.classList.add('hidden');
        productDetails.style.display = 'none';
        overlay.style.display = 'none';
    });

    productDetails.appendChild(closeButton);
});

//lupa
document.addEventListener("DOMContentLoaded", function() {
    const magnifier = document.getElementById("magnifier");
    const image = document.getElementById("product-image"); // Asegúrate de que esta ID coincida con la del HTML
  
    // Función para actualizar la lupa
    function updateMagnifier(image) {
        image.addEventListener("mousemove", function(event) {
            const rect = image.getBoundingClientRect();
            const x = event.clientX - rect.left;
            const y = event.clientY - rect.top;
  
            const bgPosX = -x * (image.naturalWidth / rect.width) + 50;
            const bgPosY = -y * (image.naturalHeight / rect.height) + 50;
  
            magnifier.style.backgroundImage = `url(${image.src})`;
            magnifier.style.backgroundPosition = `${bgPosX}px ${bgPosY}px`;
            magnifier.style.left = `${event.clientX}px`;
            magnifier.style.top = `${event.clientY}px`;
            magnifier.style.display = "block";
        });
  
        image.addEventListener("mouseleave", function() {
            magnifier.style.display = "none";
        });
    }
  
    // Inicializar la lupa para la imagen después de que se cargue completamente
    image.addEventListener("load", function() {
        updateMagnifier(image);
    });
});

// Obtener todos los íconos de corazón en la página
const heartIcons = document.querySelectorAll('.fa-solid.fa-heart');

// Agregar un event listener a cada ícono de corazón
heartIcons.forEach(icon => {
    icon.addEventListener('click', toggleFavorite);
});

// Función para agregar o quitar productos de la lista de favoritos
function toggleFavorite(event) {
    // Obtener el elemento padre del ícono de corazón, que es el contenedor del producto
    const productContainer = event.target.closest('.item');
    
    // Verificar si el producto ya está en la lista de favoritos
    const isFavorite = productContainer.classList.contains('favorito');

    // Si el producto está en la lista de favoritos, quitarlo; de lo contrario, agregarlo
    if (isFavorite) {
        productContainer.classList.remove('favorito');
        removeFavorite(productContainer.dataset.title);
    } else {
        productContainer.classList.add('favorito');
        addFavorite(productContainer.dataset.title);
    }
}

// Función para agregar un producto a la lista de favoritos en el almacenamiento local
function addFavorite(productTitle) {
    let favorites = JSON.parse(localStorage.getItem('favorites')) || [];
    favorites.push(productTitle);
    localStorage.setItem('favorites', JSON.stringify(favorites));
}

// Función para eliminar un producto de la lista de favoritos en el almacenamiento local
function removeFavorite(productTitle) {
    let favorites = JSON.parse(localStorage.getItem('favorites')) || [];
    favorites = favorites.filter(title => title !== productTitle);
    localStorage.setItem('favorites', JSON.stringify(favorites));
}
//comentarios
// Obtener todos los elementos con la clase 'show-reviews'
const showReviewButtons = document.querySelectorAll('.show-reviews');

// Iterar sobre cada botón y añadir un evento click
showReviewButtons.forEach(button => {
    button.addEventListener('click', function() {
        // Encontrar los elementos relacionados específicos para este producto
        const overlay = this.closest('.item').querySelector('.overlay');
        const reviewModal = this.closest('.item').querySelector('.product-review-modal');
        
        // Mostrar el overlay y el modal de reseñas
        overlay.classList.remove('hidden');
        reviewModal.classList.remove('hidden');
    });
});

// Añadir evento para cerrar el modal
const closeModalButtons = document.querySelectorAll('.close-modal');
closeModalButtons.forEach(button => {
    button.addEventListener('click', function() {
        const overlay = this.closest('.item').querySelector('.overlay');
        const reviewModal = this.closest('.item').querySelector('.product-review-modal');
        
        // Ocultar el overlay y el modal de reseñas
        overlay.classList.add('hidden');
        reviewModal.classList.add('hidden');
    });
});

// Añadir evento para enviar la reseña
const reviewForms = document.querySelectorAll('.review-form');
reviewForms.forEach(form => {
    form.addEventListener('submit', function(event) {
        event.preventDefault();

        const username = this.querySelector('#username').value;
        const rating = this.querySelector('#rating').value;
        const reviewText = this.querySelector('#review').value;

        const reviewList = this.closest('.item').querySelector('#review-list');

        // Crear elementos de la reseña
        const review = document.createElement('div');
        review.className = 'review';

        const user = document.createElement('div');
        user.className = 'username';
        user.textContent = username;

        const ratingElement = document.createElement('div');
        ratingElement.className = 'rating';
        ratingElement.textContent = 'Calificación: ' + rating + ' ★';

        const reviewContent = document.createElement('div');
        reviewContent.className = 'review-text';
        reviewContent.textContent = reviewText;

        // Agregar elementos a la reseña
        review.appendChild(user);
        review.appendChild(ratingElement);
        review.appendChild(reviewContent);

        // Agregar la nueva reseña a la lista de reseñas
        reviewList.appendChild(review);

        // Mostrar una alerta de confirmación
        alert('Reseña guardada correctamente.');

        // Limpiar el formulario
        this.reset();

        // Ocultar el overlay y el modal de reseñas
        const overlay = this.closest('.item').querySelector('.overlay');
        const reviewModal = this.closest('.item').querySelector('.product-review-modal');
        overlay.classList.add('hidden');
        reviewModal.classList.add('hidden');
    });
});
