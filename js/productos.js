
//buscador
function filtrarProductos(termino) {
    const items = document.querySelectorAll('.item');

    items.forEach(item => {
        const texto = item.textContent.toLowerCase();
        const coincide = texto.includes(termino.toLowerCase());

        item.style.display = coincide ? 'block' : 'none';
    });
}

//carrito


// Escuchar el evento de clic en los botones de "Agregar al carrito"
document.querySelectorAll('.form-agregar-carrito').forEach(function(form) {
    form.addEventListener('submit', function(e) {
        e.preventDefault();
        const formData = new FormData(form);
        // Asegurar campos requeridos por el backend
        if (!formData.get('agregar_carrito')) formData.append('agregar_carrito', '1');

        fetch('../carrito/carrito.php', {
            method: 'POST',
            body: formData,
            headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' }
        })
        .then(response => response.json())
        .then(data => {
            const contador = document.getElementById('contador-productos');
            if (contador && data && typeof data.total_productos !== 'undefined') {
                contador.textContent = data.total_productos;
            }
            alert('Producto agregado al carrito');
        })
        .catch(error => {
            console.error('Error:', error);
            // Fallback: enviar el formulario de forma normal
            form.submit();
        });
    });
});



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
let isSubmitting = false;
let accumulatedPoints = 0; // Inicializar variable de puntos acumulados

document.querySelectorAll('.review-form').forEach(form => {
    form.addEventListener('submit', function(event) {
        event.preventDefault();

        if (isSubmitting) return; // Evita envíos múltiples
        isSubmitting = true;

        // Obtener los valores del formulario actual
        const username = this.querySelector('.username').value;
        const rating = this.querySelector('.rating').value;
        const reviewText = this.querySelector('.review').value;

        // Obtener la lista de reseñas asociada al ítem actual
        const reviewList = this.closest('.item').querySelector('.review-list');

        // Crear un objeto FormData para enviar los datos
        const formData = new FormData();
        formData.append('username', username);
        formData.append('rating', rating);
        formData.append('review', reviewText);

        // Enviar los datos mediante fetch a guardar_reseña.php
        fetch('../php/guardar_reseña.php', {
            method: 'POST',
            body: formData
        })
        .then(response => response.text()) // Obtener la respuesta del servidor como texto
        .then(data => {
            // Mostrar la respuesta en la consola para depuración
            console.log(data);

            // Crear los elementos de la nueva reseña en la UI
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

            // Agregar los elementos de la reseña
            review.appendChild(user);
            review.appendChild(ratingElement);
            review.appendChild(reviewContent);

            // Agregar la nueva reseña a la lista de reseñas
            reviewList.appendChild(review);

            // Incrementar los puntos acumulados y mostrar alerta de éxito
            accumulatedPoints += 30;
            alert('Reseña enviada exitosamente. ¡Has ganado 30 puntos!');

            // Limpiar el formulario
            form.reset();
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Hubo un problema al enviar la reseña. Inténtalo de nuevo.');
        })
        .finally(() => {
            isSubmitting = false; // Permite nuevos envíos
        });
    });
});

// Variables del modal de puntos
const floatingButton = document.getElementById('floating-button');
const closeButton = document.querySelector('.close-button2');
const pointsText = document.getElementById('points-text');
const pointsMessage = document.getElementById('points-message');

// Mostrar el modal al hacer clic en el botón "Puntos"
floatingButton.addEventListener('click', () => {
    pointsText.textContent = `¡Gracias! Has ganado ${accumulatedPoints} puntos.`; // Mostrar puntos acumulados
    pointsMessage.classList.remove('hidden');
    pointsMessage.classList.add('visible');
});

// Ocultar el modal al hacer clic en el botón de cerrar
closeButton.addEventListener('click', () => {
    pointsMessage.classList.remove('visible');
    pointsMessage.classList.add('hidden');
});

// Ocultar el modal al hacer clic fuera del contenido
window.addEventListener('click', (event) => {
    if (event.target === pointsMessage) {
        pointsMessage.classList.remove('visible');
        pointsMessage.classList.add('hidden');
    }
});





// Referencias a elementos del DOM
const buyButton = document.getElementById('comprar-btn');
const modalContainer = document.querySelector('.modal-container');
const overlay = document.querySelector('.overlay');
const closeModalButton = document.querySelector('.close-modal');

// Mostrar el modal y el fondo oscuro cuando se hace clic en "Comprar"
buyButton.addEventListener('click', function () {
    modalContainer.style.display = 'block';
    overlay.style.display = 'block';
});

// Cerrar el modal al hacer clic en el botón de cierre
closeModalButton.addEventListener('click', function () {
    modalContainer.style.display = 'none';
    overlay.style.display = 'none';
});

// Cerrar el modal al hacer clic en el fondo oscuro
overlay.addEventListener('click', function () {
    modalContainer.style.display = 'none';
    overlay.style.display = 'none';
});

