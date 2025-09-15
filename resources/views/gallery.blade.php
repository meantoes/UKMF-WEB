<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Galeri - UKM Fotografi Unhas</title>
    @vite(['resources/js/app.js', 'resources/css/app.css'])

</head>
<body class="text-white">
    <main>
        <div id="gallery-grid" class="gallery-grid px-4 py-4 flex-col justify-center">
            <h1 style="font-size: 2rem;" id="galleryTitle" class="text-9xl font-bold text-center border-b p-8">Pojok D32</h1>
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-5 lg:grid-cols-5 xl:grid-cols-6 gap-4 p-4">
                @foreach($cardsPict as $card)
                    <div class="max-w-xs rounded overflow-hidden shadow-lg bg-white cursor-pointer hover:shadow-[0_10px_15px_-3px_rgba(255,255,255,0.3)] transition-all duration-300" onclick="openLightbox('{{ $card['image'] }}', '{{ $card['description'] }}')">
                        <img class="w-full h-48 object-cover" src="{{ $card['image'] }}" loading="lazy" alt="{{ $card['description'] }}">
                        <div class="p-4">
                            <h3 class="text-lg font-semibold text-gray-900">{{ $card['title'] }}</h3>
                            <p class="text-gray-600 mt-2">{{ $card['description'] }}</p>
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- Lightbox Modal -->
            <div id="lightbox" class="fixed inset-0 bg-black bg-opacity-75 flex items-center justify-center hidden">
                <div class="relative max-w-3xl w-full bg-white rounded-lg shadow-lg p-4">
                    <button class="absolute top-4 right-4 text-black font-bold rounded-full px-3" onclick="closeLightbox()">×</button>
                    <img id="lightbox-image" class="w-full max-h-[80vh] object-contain rounded" src="" alt="Lightbox Image">
                    <h3 id="lightbox-description" class="text-lg font-semibold text-center text-gray-900 mt-4"></h3>
                </div>
            </div>

            <div class="btn-back-gallery items-center justify-center flex mt-2">
                <button onclick="window.location.href='{{ url('/') }}'" class="px-4 py-2 bg-white text-black font-semibold rounded">
                    Back to Homepage
                </button>
            </div>
        </div>
    </main>

    <script>
        function openLightbox(imageSrc, description) {
            document.getElementById('lightbox-image').src = imageSrc;
            document.getElementById('lightbox-description').textContent = description;
            document.getElementById('lightbox').classList.remove('hidden');
        }

        // Close the lightbox
        function closeLightbox() {
            document.getElementById('lightbox').classList.add('hidden');
        }
    </script>
</body>
</html>