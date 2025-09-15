<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title')</title>
    @vite(['resources/js/app.js', 'resources/css/app.css']) <!-- Connenting to JS and CSS at once using vite-->

    <style>
        @import url('https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,400;0,500;0,700;1,400;1,500;1,700&display=swap');
        html {
            scroll-behavior: smooth;
        }
        body {
            font-family: "Poppins", sans-serif;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0); /* Final position */
            }
        }

        .fade-in {
        opacity: 0; /* Start as invisible */
        animation: fadeIn 1s ease-in-out forwards; /* Fade-in animation */
        animation-delay: 1s; /* Delay before starting the animation */
        animation-fill-mode: forwards; /* Retain the final state after animation */
        }

        .container-vh {
        height: calc(80vh - 50px);
        margin-top: 25px;
        margin-bottom: 25px;
        }
    </style>
</head>
<body class="relative">
    <header class="absolute top-0 left-0 w-full p-4 z-40">
        @include('partials.navbar')
    </header>

    <main class="bg-black border-b">
        <div id="hero-container" class="relative hero-news w-full h-screen flex items-end justify-between" style="background-image: url('{{ asset('images/hero.jpg') }}'); background-size: cover; background-position: center; background-repeat: no-repeat;">
            @yield('hero') {{-- Placeholder for hero section --}}
        </div>

        <div id="gallery" class=" gallery px-4 pt-5">
            @yield('gallery')
        </div>

        <!-- <div id="sewa-alat" class="sewa-alat px-4 flex flex-col w-full items-center justify-center h-screen">
            @yield('products')
        </div> -->

        <div id="about-us" class="w-full mb-4 flex flex-col items-center justify-start px-4 sm:md-8" style="background-image: url('{{ asset('') }}'); background-size: cover; background-position: center; background-repeat: no-repeat;">
            @yield('about-us')
        </div>
    </main>   
    
    <footer class="w-full bg-black">
        @include('partials.footer')
    </footer>

    <script>
        // Function to change the background image of the container
        function changeBackground(imageUrl) {
            const container = document.getElementById('hero-container');
            container.style.backgroundImage = `url('${imageUrl}')`;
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

        // Attach event listeners
        document.getElementById('nextButton').addEventListener('click', nextSlide);
        document.getElementById('prevButton').addEventListener('click', prevSlide); 

        // smooth scroll-behaviour
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
            e.preventDefault();
            const target = document.querySelector(this.getAttribute('href'));
            if (target) {
                target.scrollIntoView({
                    behavior: 'smooth',
                    block: 'start'
                });
            }
        });
    });     
    
    document.addEventListener('DOMContentLoaded', () => {
        // Add a click event listener to all elements with the id `judulGallery`
        document.querySelectorAll('#judulGallery').forEach(judulGallery => {
            judulGallery.addEventListener('click', function () {
                const galleryTitle = document.getElementById('galleryTitle');
                if (galleryTitle) {
                    galleryTitle.textContent = this.textContent; // Update the title
                }
            });
        });
    }); 
    </script>
</body>
</html>