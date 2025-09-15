<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $heroBestPhotos = [
            ['name' => 'Best 1', 'image' => 'best1.jpg'],
            ['name' => 'Best 2', 'image' => 'best2.jpg'],
            ['name' => 'Best 3', 'image' => 'best3.jpg'],
            ['name' => 'Best 4', 'image' => 'best4.jpg'],
        ];

        // Sample data for news items
        $galleryItems = [
            ['title' => 'Pojok D32', 'image' => 'street1.jpg'],
            ['title' => 'Pojok D33', 'image' => 'street2.jpg'],
            ['title' => 'Pojok D34', 'image' => 'street3.jpg'],
        ];

        $newsItems = [
            ['title' => 'News 1', 'image' => 'nature2.jpg'],
            ['title' => 'News 2', 'image' => 'nature3.jpg'],
            ['title' => 'News 3', 'image' => 'nature4.jpg'],
        ];

        $productItems = [
            ['title' => 'Kaki Tiga', 'image' => 'images/news1.jpg', 'price-umum' => 'Umum: Rp 80.000', 'price-mahasiswa' => 'Mahasiswa: Rp 60.000'], // Add your images
            ['title' => 'Panel', 'image' => 'images/news2.jpg', 'price-umum' => 'Umum: Rp 65.000', 'price-mahasiswa' => 'Mahasiswa: Rp 50.000'],
            ['title' => 'Sound System', 'image' => 'images/news3.jpg', 'price-umum' => 'Umum: Rp 120.000', 'price-mahasiswa' => 'Mahasiswa: Rp 90.000'],
            ['title' => 'Frame Hitam', 'image' => 'images/news2.jpg', 'price-umum' => 'Umum: Rp 25.000', 'price-mahasiswa' => 'Mahasiswa: Rp 15.000'],
            ['title' => 'Partisi', 'image' => 'images/news3.jpg', 'price-umum' => 'Umum: Rp 30.000', 'price-mahasiswa' => 'Mahasiswa: Rp 25.000'],
        ];

        // Pass all variables to the view
        return view('home', compact( 'newsItems', 'galleryItems', 'productItems', 'heroBestPhotos'));
    }
}