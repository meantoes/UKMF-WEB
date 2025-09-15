@extends ('layouts.pengurus-page')
@section('title', 'Gallery - UKM Fotografi Unhas')

<h1 style="font-size: 2rem;" id="galleryTitle" class="text-9xl font-bold text-center border-b p-8">tes</h1>
<div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 lg:grid-cols-8 gap-4 p-4">
    @foreach($cardsPict as $card)
        <div class="max-w-xs rounded overflow-hidden shadow-lg bg-white">
            <img 
                class="w-full h-48 object-cover cursor-pointer" 
                src="{{ $card['image'] }}" 
                @click="openLightbox('{{ $card['image'] }}')" 
                loading="lazy" 
                alt="Card Image"
            >
            <div class="p-4">
                <h3 class="text-lg font-semibold text-gray-900">{{ $card['title'] }}</h3>
                <p class="text-gray-600 mt-2">{{ $card['description'] }}</p>
            </div>
        </div>
    @endforeach
</div>

<!-- Lightbox -->
<div x-data="{ isOpen: false, image: '' }" x-show="isOpen" 
     class="fixed inset-0 bg-black bg-opacity-75 flex items-center justify-center z-50" 
     style="display: none;">
    <div class="relative">
        <img :src="image" class="max-w-full max-h-full rounded">
        <button 
            @click="isOpen = false" 
            class="absolute top-2 right-2 bg-white text-black rounded-full p-2">
            ✕
        </button>
    </div>
</div>