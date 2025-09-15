<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Image Carousel</title>
    @vite(['resources/js/app.js', 'resources/css/app.css'])
</head>
<body class="bg-gray-100 flex items-center justify-center h-screen">
    <div class="carousel w-full carousel-center bg-neutral rounded-box max-w-xl h-80 space-x-4 p-4">
        <div class="carousel-item">
            <img src="{{ asset('images/news1.jpg') }}" alt="Image 1" class="rounded-box">
        </div>
        <div class="carousel-item">
            <img
            src="https://img.daisyui.com/images/stock/photo-1565098772267-60af42b81ef2.webp"
            class="rounded-box" />
        </div>
        <div class="carousel-item">
            <img
            src="https://img.daisyui.com/images/stock/photo-1572635148818-ef6fd45eb394.webp"
            class="rounded-box" />
        </div>
        <div class="carousel-item">
            <img
            src="https://img.daisyui.com/images/stock/photo-1494253109108-2e30c049369b.webp"
            class="rounded-box" />
        </div>
        <div class="carousel-item">
            <img
            src="https://img.daisyui.com/images/stock/photo-1550258987-190a2d41a8ba.webp"
            class="rounded-box" />
        </div>
        <div class="carousel-item">
            <img
            src="https://img.daisyui.com/images/stock/photo-1559181567-c3190ca9959b.webp"
            class="rounded-box" />
        </div>
        <div class="carousel-item">
            <img
            src="https://img.daisyui.com/images/stock/photo-1601004890684-d8cbf643f5f2.webp"
            class="rounded-box" />
        </div>
    </div>
</body>
</html>
