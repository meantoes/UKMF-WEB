console.log('JavaScript is working!');

// HAMBURGER MENU
const btn = document.getElementById('menu-btn')
const nav = document.getElementById('menu')

btn.addEventListener('click', () => {
    btn.classList.toggle('open')
    nav.classList.toggle('flex')
    nav.classList.toggle('hidden')
})

// CHANGING HERO BACKGROUND IMAGE
function changeBackground(imageUrl) {
    const container = document.getElementById('hero-container');
    container.style.backgroundImage = `url('${imageUrl}')`; // Set the new background image
}

let currentSlide = 0;

function showSlide(index) {
    const slides = document.getElementById('slider');
    const totalSlides = slides.children.length;

    if (index >= totalSlides) {
        currentSlide = 0;
    } else if (index < 0) {
        currentSlide = totalSlides - 1;
    } else {
        currentSlide = index;
    }

    slides.style.transform = `translateX(-${currentSlide * 100}%)`;
    updatePagination();
}

function nextSlide() {
    showSlide(currentSlide + 1);
}

function prevSlide() {
    showSlide(currentSlide - 1);
}

function goToSlide(index) {
    showSlide(index);
}

function updatePagination() {
    const paginationDots = document.getElementById('pagination').children;
    Array.from(paginationDots).forEach((dot, index) => {
        dot.classList.toggle('bg-gray-700', index === currentSlide);
        dot.classList.toggle('bg-gray-400', index !== currentSlide);
    });
}