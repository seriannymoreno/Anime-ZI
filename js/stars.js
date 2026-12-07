// Generar estrellas
const starsContainer = document.querySelector('.stars');
const numberOfStars = 100; // Cambia este valor para más o menos estrellas

const colors = ['#ffcc00', '#ff6699', '#66ccff', '#ff33cc', '#33ccff']; // Colores neón

for (let i = 0; i < numberOfStars; i++) {
    const star = document.createElement('div');
    star.classList.add('star');
    
    // Elegir un color aleatorio de la lista
    const color = colors[Math.floor(Math.random() * colors.length)];
    star.style.color = color;

    // Generar posición aleatoria y tamaño para cada estrella
    star.style.left = `${Math.random() * 100}vw`; // Posición horizontal
    star.style.animationDuration = `${Math.random() * 3 + 2}s`; // Duración de la caída entre 2s y 5s
    star.style.opacity = Math.random(); // Opacidad aleatoria

    // Asignar un icono de estrella de Font Awesome
    star.innerHTML = '<i class="fa-solid fa-star"></i>'; // Usar el icono de estrella

    starsContainer.appendChild(star);
}

