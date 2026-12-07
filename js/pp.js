function toggleForm() {
    const formContainer = document.querySelector('.container-car-products');
    formContainer.classList.toggle('show');
    formContainer.classList.toggle('hidden-cars');
}


document.addEventListener("DOMContentLoaded", function() {
    const pricePerShirt = 45000; // Precio de una camiseta

    const form = document.getElementById('purchase-form');
    const quantityInput = document.getElementById('quantity');
    const totalPriceInput = document.getElementById('total-price');
    const additionalSizesContainer = document.getElementById('additional-sizes-container');

    function updateTotal() {
        const quantity = parseInt(quantityInput.value) || 0;
        const totalPrice = quantity * pricePerShirt;

        // Formatear el total como un número entero sin decimales
        totalPriceInput.value = totalPrice.toLocaleString('es-ES', { style: 'currency', currency: 'COP', minimumFractionDigits: 0, maximumFractionDigits: 0 });
    }

    function updateSizes() {
        // Limpiar los campos de talla adicionales existentes
        additionalSizesContainer.innerHTML = '';

        // Obtener la cantidad de camisetas
        const quantity = parseInt(quantityInput.value) || 0;

        if (quantity > 1) {
            // Crear campos para tallas adicionales
            for (let i = 2; i <= quantity; i++) {
                const label = document.createElement('label');
                label.textContent = `Talla para camiseta ${i}:`;
                
                const sizeSelect = document.createElement('select');
                sizeSelect.name = `size${i}`;
                sizeSelect.innerHTML = `
                    <option value="">Seleccione...</option>
                    <option value="S">S</option>
                    <option value="M">M</option>
                    <option value="L">L</option>
                    <option value="XL">XL</option>
                `;

                additionalSizesContainer.appendChild(label);
                additionalSizesContainer.appendChild(sizeSelect);
                additionalSizesContainer.appendChild(document.createElement('br'));
            }
        }
    }

    quantityInput.addEventListener('input', function() {
        updateTotal();
        updateSizes();
    });

    form.addEventListener('submit', function(event) {
        event.preventDefault(); // Prevenir el envío del formulario

        // Muestra el mensaje de confirmación
        alert("¡Gracias por su compra! Su pedido ha sido realizado con éxito. Se le enviará un aviso unos días antes para confirmar los detalles del pedido.");

        // Enviar el formulario después de la alerta
        form.submit(); // Enviar el formulario después de la alerta
    });
});

//cuello redondo
let blancoBtn = document.getElementById("blanco");
let negroBtn = document.getElementById("negro");
let amarilloBtn = document.getElementById("amarillo");
let naranjaBtn = document.getElementById("naranja");
let rojoBtn = document.getElementById("rojo");
let rosaBtn = document.getElementById("rosa");
let violetaBtn = document.getElementById("violeta");
let azulBtn = document.getElementById("azul");
let verdeBtn = document.getElementById("verde");
//cuello en v
let blancoBtn2 = document.getElementById("blanco2");
let negroBtn2 = document.getElementById("negro2");
let amarilloBtn2 = document.getElementById("amarillo2");
let naranjaBtn2 = document.getElementById("naranja2");
let rojoBtn2 = document.getElementById("rojo2");
let rosaBtn2 = document.getElementById("rosa2");
let violetaBtn2 = document.getElementById("violeta2");
let azulBtn2 = document.getElementById("azul2");
let verdeBtn2 = document.getElementById("verde2");

let imgChange = document.getElementById("imgchange");

blancoBtn.onclick = function() {
    imgChange.src = "../img/pp-img/blanco.jpg";
}

negroBtn.onclick = function() {
    imgChange.src = "../img/pp-img/negro.jpg";
}

amarilloBtn.onclick = function() {
    imgChange.src = "../img/pp-img/amarillo.jpg";
}

naranjaBtn.onclick = function() {
    imgChange.src = "../img/pp-img/naranja.jpg";
}
rojoBtn.onclick = function() {
    imgChange.src = "../img/pp-img/rojo.jpg";
}

rosaBtn.onclick = function() {
    imgChange.src = "../img/pp-img/rosa.jpg";
}

violetaBtn.onclick = function() {
    imgChange.src = "../img/pp-img/morado.jpg";
}

azulBtn.onclick = function() {
    imgChange.src = "../img/pp-img/azul.jpg";
}
verdeBtn.onclick = function() {
    imgChange.src = "../img/pp-img/verde.jpg";
}
//cuello v
blancoBtn2.onclick = function() {
    imgChange.src = "../img/pp-img/blancoV.jpg";
}

negroBtn2.onclick = function() {
    imgChange.src = "../img/pp-img/negroV.jpg";
}

amarilloBtn2.onclick = function() {
    imgChange.src = "../img/pp-img/amarilloV.jpg";
}

naranjaBtn2.onclick = function() {
    imgChange.src = "../img/pp-img/naranjaV.jpg";
}
rojoBtn2.onclick = function() {
    imgChange.src = "../img/pp-img/rojoV.jpg";
}

rosaBtn2.onclick = function() {
    imgChange.src = "../img/pp-img/rosaV.jpg";
}

violetaBtn2.onclick = function() {
    imgChange.src = "../img/pp-img/moradoV.jpg";
}

azulBtn2.onclick = function() {
    imgChange.src = "../img/pp-img/azulV.jpg";
}
verdeBtn2.onclick = function() {
    imgChange.src = "../img/pp-img/verdeV.jpg";
}


 // Obtiene el elemento canvas y su contexto
const canvas = document.getElementById('tshirt-canvas');
const ctx = canvas.getContext('2d');

 // Obtiene elementos de entrada adicionales
 const textInput = document.getElementById('text');
 const imageInput = document.getElementById('imageInput');


 // Función para agregar texto al lienzo
 function addText() {
     const text = textInput.value; // Obtiene el texto del campo de entrada
     ctx.fillStyle = 'black'; // Establece el color del texto
     ctx.font = '3rem arial'; // Establece la fuente y el tamaño del texto
     ctx.weight='bolder'
     ctx.fillText(text, 50, 50); // Dibuja el texto en el lienzo

 }

 function changeImage(image) {
    const imgSrc = image.src;
    const img = new Image();
    img.onload = function() {
        ctx.clearRect(0, 0, canvas.width, canvas.height);
        ctx.drawImage(img, 0, 0, canvas.width, canvas.height);
    };
    img.src = imgSrc;
}  

function filterImages() {
    var input, filter, images, img, alt, i;
    input = document.getElementById('imageSearch');
    filter = input.value.toUpperCase();
    images = document.getElementsByClassName('image-options')[0].getElementsByTagName('img');
    for (i = 0; i < images.length; i++) {
        img = images[i];
        alt = img.getAttribute('alt');
        if (alt.toUpperCase().indexOf(filter) > -1) {
            img.style.display = '';
        } else {
            img.style.display = 'none';
        }
    }
}



function uploadImage() {
    const input = document.getElementById('uploadImage');
    const file = input.files[0];

    if (file) {
        const reader = new FileReader();
        reader.onload = function(e) {
            const img = new Image();
            img.src = e.target.result;
            img.onload = function() {
                // Aquí puedes procesar la imagen, por ejemplo, mostrarla en el mismo lugar
                const canvas = document.getElementById('tshirt-canvas');
                const ctx = canvas.getContext('2d');
                ctx.clearRect(0, 0, canvas.width, canvas.height);
                ctx.drawImage(img, 0, 0, canvas.width, canvas.height);
            }
        }
        reader.readAsDataURL(file);
    }
}
//
let currentSlide = 0;
const slides = [
    { image: '../img/RA-anime-zi/imagen-qr.png', video: '../img/RA-anime-zi/modelo-imagen.mp4' },
    { image: '../img/RA-anime-zi/modelo3d-qr.png', video: '../img/RA-anime-zi/modelo3d.mp4' },
    { image: '../img/RA-anime-zi/video-qr-kimetsu.png', video: '../img/RA-anime-zi/video.mp4' }
];

function showSlide(index) {
    const slide = slides[index];
    document.getElementById('previewImage').src = slide.image;
    document.getElementById('videoSource').src = slide.video;
    document.getElementById('previewVideo').load();
}

function nextSlide() {
    currentSlide = (currentSlide + 1) % slides.length;
    showSlide(currentSlide);
}

function prevSlide() {
    currentSlide = (currentSlide - 1 + slides.length) % slides.length;
    showSlide(currentSlide);
}

function toggleFrontSection() {
    const frontSection = document.getElementById('frontSection');
    if (frontSection.style.display === 'none' || frontSection.style.display === '') {
        frontSection.style.display = 'flex';
    } else {
        frontSection.style.display = 'none';
    }
}

// function addText() {
//     // Implementa la función para agregar texto
// }

// Inicializar el primer slide
showSlide(currentSlide);


//arrastrar
interact('.draggable-image')
  .draggable({
    inertia: true,
    modifiers: [
      interact.modifiers.restrictRect({
        // Aquí se puede especificar un área específica, pero en este caso, no queremos restricciones
        // Por lo tanto, simplemente eliminamos esta parte o establecemos en null
        restriction: null  // Esto deshabilita cualquier restricción de movimiento
      })
    ],
    autoScroll: true,
    onmove: dragMoveListener
  });

function dragMoveListener(event) {
  var target = event.target;
  var x = (parseFloat(target.getAttribute('data-x')) || 0) + event.dx;
  var y = (parseFloat(target.getAttribute('data-y')) || 0) + event.dy;

  // Actualiza las posiciones
  target.style.transform = `translate(${x}px, ${y}px)`;
  target.setAttribute('data-x', x);
  target.setAttribute('data-y', y);

  
}

//tamaño
interact('.resizable-image')
  .resizable({
    edges: { left: true, right: true, bottom: true, top: true }
  })
  .on('resizemove', function (event) {
    var target = event.target;
    var x = (parseFloat(target.getAttribute('data-x')) || 0);
    var y = (parseFloat(target.getAttribute('data-y')) || 0);

    // Update size attributes
    target.style.width = event.rect.width + 'px';
    target.style.height = event.rect.height + 'px';
  });


// Función que permite arrastrar un elemento en la pantalla
function dragElement(elmnt) {
    var pos1 = 0, pos2 = 0, pos3 = 0, pos4 = 0; // Variables para almacenar las posiciones del ratón y del elemento

    // Al hacer clic con el ratón en el elemento, se ejecuta la función dragMouseDown
    elmnt.onmousedown = dragMouseDown;

    function dragMouseDown(e) {
        e = e || window.event; // Compatibilidad con IE
        e.preventDefault(); // Evita comportamientos predeterminados del navegador
        pos3 = e.clientX; // Guarda la posición actual del ratón en el eje X
        pos4 = e.clientY; // Guarda la posición actual del ratón en el eje Y
        document.onmouseup = closeDragElement; // Asigna la función que se ejecuta al soltar el botón del ratón
        document.onmousemove = elementDrag; // Asigna la función que se ejecuta al mover el ratón
    }

    function elementDrag(e) {
        e = e || window.event; // Compatibilidad con IE
        e.preventDefault(); // Evita comportamientos predeterminados del navegador
        pos1 = pos3 - e.clientX; // Calcula la distancia movida en el eje X
        pos2 = pos4 - e.clientY; // Calcula la distancia movida en el eje Y
        pos3 = e.clientX; // Actualiza la posición actual del ratón en el eje X
        pos4 = e.clientY; // Actualiza la posición actual del ratón en el eje Y
        // Mueve el elemento a su nueva posición
        elmnt.style.top = (elmnt.offsetTop - pos2) + "px";
        elmnt.style.left = (elmnt.offsetLeft - pos1) + "px";
    }

    function closeDragElement() {
        // Quita los event listeners al soltar el botón del ratón
        document.onmouseup = null;
        document.onmousemove = null;
    }
}

//funcion texto
function addText() {
    document.getElementById('textOptions').style.display = 'block';
}

function applyTextOptions() {
    var text = document.getElementById('textInput').value;
    var color = document.getElementById('colorSelect').value;
    var fontSize = document.getElementById('fontSizeSelect').value;
    var font = document.getElementById('fontSelect').value;

    if (text) {
        var textOverlay = document.getElementById('textOverlay');
        textOverlay.innerHTML = text;
        textOverlay.style.display = 'block';
        textOverlay.style.position = 'absolute';
        textOverlay.style.top = '50px';
        textOverlay.style.left = '58rem';
        textOverlay.style.fontSize = fontSize;
        textOverlay.style.color = color;
        textOverlay.style.fontFamily = font;
        textOverlay.style.fontWeight = 'bolder';
    }

    document.getElementById('textOptions').style.display = 'none'; // Oculta las opciones después de aplicar
}


// Obtener elementos del DOM
var textOverlay = document.getElementById('textOverlay'); // Elemento para el texto

// Aplicar la función de arrastre a los elementos obtenidos
dragElement(textOverlay); 


function updateForm(element) {
    const selectedDesign = element.dataset.name; // Acceder al atributo data-name de la imagen seleccionada
    // const selectedColor = document.querySelector('.color-camiseta').alt;
    document.getElementById('design').value = selectedDesign;
    // document.getElementById('color').value = selectedColor;
    document.getElementById('desing').value = selectedDesign; // Actualizar el campo de nombre con el valor del diseño seleccionado
}


// Llamar a updateForm cuando el diseño o color cambie
document.querySelectorAll('.image-options img').forEach(element => {
    element.addEventListener('click', function() {
        updateForm(this); // Pasar el elemento específico como argumento a updateForm
    });
});
