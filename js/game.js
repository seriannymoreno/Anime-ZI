document.addEventListener('DOMContentLoaded', () => {
    const images = [
        '../img/dragball-img/goku1.png',
        '../img/dragball-img/goku2.png',
        '../img/dragball-img/goku3.png',
        '../img/dragball-img/goku4.png',
        '../img/dragball-img/goku5.png',
        '../img/dragball-img/181.png',
        '../img/dragball-img/vegeta5.png',
        '../img/dragball-img/vegeta3.png',
        '../img/dragball-img/vegeta1.png',
        '../img/dragball-img/vegeta2.png'
    ];

    const cards = images.concat(images); // Duplicate images for pairs

    const memoryCards = document.getElementById('memory-cards');
    const timeElement = document.getElementById('time');
    const matchesElement = document.getElementById('matches');
    const attemptsElement = document.getElementById('attempts');
    const pointsElement = document.getElementById('points');
    
    let flippedCards = [];
    let matchedCards = [];
    let timer;
    let time = 0;
    let matches = 0;
    let attempts = 0;
    let points = 0;
    

    // Shuffle function
    function shuffle(array) {
        for (let i = array.length - 1; i > 0; i--) {
            const j = Math.floor(Math.random() * (i + 1));
            [array[i], array[j]] = [array[j], array[i]];
        }
        return array;
    }

    // Start timer
    function startTimer() {
        timer = setInterval(() => {
            time++;
            timeElement.textContent = time;
        }, 1000);
    }

    // Stop timer
    function stopTimer() {
        clearInterval(timer);
    }

    // Create cards dynamically
    function createCards() {
        const shuffledCards = shuffle(cards);
        shuffledCards.forEach((image, index) => {
            const cardElement = document.createElement('div');
            cardElement.classList.add('card');
            cardElement.dataset.id = index;

            const front = document.createElement('div');
            front.classList.add('front');

            const back = document.createElement('div');
            back.classList.add('back');
            back.style.backgroundImage = `url(${image})`;

            cardElement.appendChild(front);
            cardElement.appendChild(back);

            cardElement.addEventListener('click', () => flipCard(cardElement));

            memoryCards.appendChild(cardElement);
        });
    }

    // Flip card function
    function flipCard(card) {
        if (flippedCards.length < 2 && !flippedCards.includes(card) && !matchedCards.includes(card)) {
            card.classList.add('flipped');
            flippedCards.push(card);

            if (flippedCards.length === 2) {
                attempts++;
                attemptsElement.textContent = attempts;
                setTimeout(checkForMatch, 1000);
            }
        }
    }

    // Check for card match
    function checkForMatch() {
        const [card1, card2] = flippedCards;

        if (card1.querySelector('.back').style.backgroundImage === card2.querySelector('.back').style.backgroundImage) {
            matchedCards.push(card1, card2);
            matches++;
            matchesElement.textContent = matches;
            card1.removeEventListener('click', flipCard);
            card2.removeEventListener('click', flipCard);

            // Añadir puntos al jugador
            addPoints(10); // Por ejemplo, añadimos 10 puntos por cada par encontrado

            // Verificar si el jugador ha acumulado suficientes puntos para el descuento
            if (points >= 100) {
                applyDiscountCode(); 
            }
        } else {
            setTimeout(() => {
                card1.classList.remove('flipped');
                card2.classList.remove('flipped');
            }, 1000); 
        }

        flippedCards = [];


    }

    // Función para añadir puntos al jugador
    function addPoints(amount) {
        points += amount;
        pointsElement.textContent = points;
    }

    // Función para acumular puntos ganados
    function accumulatePoints(pointsWon) {
        points += pointsWon;
        pointsElement.textContent = points;
    }

    // Función para aplicar el código de descuento
    function applyDiscountCode() {
        // Código de descuento predeterminado
        const discountCode = 'DESC10';
        alert(`¡Has acumulado 100 puntos! Se te ha generado un código de descuento: ${discountCode}.`);
        // Aquí podrías enviar el código de descuento al carrito o almacenarlo para uso posterior
    }

    // Reset game
    function resetGame() {
        memoryCards.innerHTML = '';
        flippedCards = [];
        matchedCards = [];
        time = 0;
        matches = 0;
        attempts = 0;
        timeElement.textContent = time;
        matchesElement.textContent = matches;
        attemptsElement.textContent = attempts;
        stopTimer();
        createCards();
        startTimer();
    }

    window.resetGame = resetGame; // Make resetGame accessible from the button onclick

    createCards();
    startTimer();
});







