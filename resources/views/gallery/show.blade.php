@extends('layouts.app')

@section('content')
<div class="container mx-auto p-6">
    <div class="max-w-3xl mx-auto">
        <h1 class="text-4xl font-bold mb-4">{{ $galleryItem['title'] }}</h1>
        <img src="{{ asset('images/' . $galleryItem['image']) }}" alt="{{ $galleryItem['title'] }}" class="w-full h-auto rounded-lg shadow-lg mb-6">
        <p class="text-lg text-gray-700">{{ $galleryItem['description'] }}</p>
        <a href="{{ route('homepage') }}" class="inline-block mt-4 px-4 py-2 bg-blue-500 text-white rounded hover:bg-blue-700">Back to Homepage</a>
    </div>
</div>
@endsection