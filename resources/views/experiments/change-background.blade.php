<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Image Slider with Tailwind CSS</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <style>
        /* Additional styling for the slider */
        .slider {
            display: flex;
            transition: transform 0.5s ease-in-out; /* Smooth transition */
        }
        
        .slide {
            min-width: 100%; /* Each slide takes full width */
        }
    </style>
</head>
<body class="bg-gray-900 flex items-center justify-center min-h-screen">

    <div class="relative w-full md:w-3/4 lg:w-1/2">
        <div class="overflow-hidden rounded-lg shadow-lg">
            <div id="slider" class="slider">
                <!-- Slides -->
                <div class="slide">
                    <img src="https://via.placeholder.com/800x400/FF5733/FFFFFF?text=Slide+1" alt="Slide 1" class="w-full rounded-lg">
                </div>
                <div class="slide">
                    <img src="https://via.placeholder.com/800x400/33FF57/FFFFFF?text=Slide+1" alt="Slide 2" class="w-full rounded-lg">
                </div>
                <div class="slide">
                    <img src="https://via.placeholder.com/800x400/3357FF/FFFFFF?text=Slide+3" alt="Slide 3" class="w-full rounded-lg">
                </div>
            </div>
        </div>

        <!-- Navigation buttons -->
        <button id="prev" class="absolute top-1/2 left-4 transform -translate-y-1/2 text-white bg-gray-800 rounded-full p-2 focus:outline-none hover:bg-gray-700">
            &#10094; <!-- Previous arrow -->
        </button>
        <button id="next" class="absolute top-1/2 right-4 transform -translate-y-1/2 text-white bg-gray-800 rounded-full p-2 focus:outline-none hover:bg-gray-700">
            &#10095; <!-- Next arrow -->
        </button>
    </div>

    <script>
        const slides = document.querySelectorAll('.slide');
        const slider = document.getElementById('slider');
        let currentSlide = 0;

        function showSlide(index) {
            const totalSlides = slides.length;
            if (index < 0) {
                currentSlide = totalSlides - 1; // Go to last slide
            } else if (index >= totalSlides) {
                currentSlide = 0; // Go to first slide
            } else {
                currentSlide = index; // Set to current index
            }
            const offset = -currentSlide * 100; // Calculate offset
            slider.style.transform = `translateX(${offset}%)`; // Move the slider
        }

        document.getElementById('next').addEventListener('click', () => {
            showSlide(currentSlide + 1);
        });

        document.getElementById('prev').addEventListener('click', () => {
            showSlide(currentSlide - 1);
        });
    </script>
</body>
</html>
