<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class BphController extends Controller
{
    public function dataPengurus()
    {
        // Sample data for news items
        $dataPengurus = [
            ['image' => 'street1.jpg', 'nama' => 'Najwa Hanana', 'jabatan' => 'Koordinator INFOKOM', 'fakultas' => 'MIPA 2022'],
            ['image' => 'street2.jpg', 'nama' => 'Alya Patricia', 'jabatan' => 'Anggota INFOKOM', 'fakultas' => 'Pertanian 2021'],
            ['image' => 'street3.jpg', 'nama' => 'Khusnul Khatimah', 'jabatan' => 'Anggota INFOKOM', 'fakultas' => 'Pertanian 2021'],
            ['image' => 'street4.jpg', 'nama' => 'Talitha Estiningtyas', 'jabatan' => 'Anggota INFOKOM', 'fakultas' => 'FISIP 2021'],
        ];

        // Pass both heroBestPhotos and newsItems to the view
        return view('bph', compact('dataPengurus'));
    }
}