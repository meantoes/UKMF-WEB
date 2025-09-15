<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;

class GalleryController extends Controller
{
    public function showPictures() {
        $cardsPict = [
            ['image' => 'images/PojokD32/20.jpg', 'title' => 'Andi Fadhal Shoutul Haq', 'description' => 'Melukis di Swastamita'],
            ['image' => 'images/PojokD32/15.jpg', 'title' => 'Alya Patricia', 'description' => 'Perayaan Kemerdekaan'],
            ['image' => 'images/PojokD32/17.jpg', 'title' => 'Afriana', 'description' => 'Panjang Umur Kemenangan'],
            ['image' => 'images/PojokD32/19.jpg', 'title' => 'Muhammad Fadhil Fayyadh', 'description' => 'Berapi-api'],
            ['image' => 'images/PojokD32/18.jpg', 'title' => 'Talitha Estiningtyas', 'description' => 'Alone'],
            ['image' => 'images/PojokD32/14.jpg', 'title' => 'Talitha Estiningtyas', 'description' => 'Dirandra'],
            ['image' => 'images/PojokD32/21.jpg', 'title' => 'Talitha Estiningtyas', 'description' => 'Penghormatan Wanita Ayu.'],
            ['image' => 'images/PojokD32/16.jpg', 'title' => 'Teguh Aulia Syainur', 'description' => 'Makassar is Red'],
            ['image' => 'images/PojokD32/52.jpg', 'title' => 'Andi Muhammad Ahyar M', 'description' => 'Kasih Ibu Sepanjang Masa'],
            ['image' => 'images/PojokD32/56.jpg', 'title' => 'Firdi Athaya', 'description' => 'Salama'],
            ['image' => 'images/PojokD32/50.jpg', 'title' => 'Nur Afniah Rahmah S', 'description' => 'Berkisah di Tepian Pantai: Anak di Perahu'],
            ['image' => 'images/PojokD32/49.jpg', 'title' => 'Andi Muhammad Ahyar M', 'description' => 'Pergi dengan Tujuan'],
            ['image' => 'images/PojokD32/54.jpg', 'title' => 'Husnul Khatimah', 'description' => 'Pulang'],
            ['image' => 'images/PojokD32/53.jpg', 'title' => 'Putri Indah Nurhayani', 'description' => 'Langit dan Laut'],
            ['image' => 'images/PojokD32/48.jpg', 'title' => 'Andi Muhammad Ahyar M', 'description' => 'Berkelahi dengan Keadaan'],
            ['image' => 'images/PojokD32/51.jpg', 'title' => 'Putri Indah Nurhayani', 'description' => 'Gerobak Rezeki'],
            ['image' => 'images/PojokD32/55.jpg', 'title' => 'Putri Indah Nurhayani', 'description' => 'Kerja Setoran'],
            ['image' => 'images/PojokD32/25.jpg', 'title' => 'Firi Athaya', 'description' => 'Figur Ayah'],
            ['image' => 'images/PojokD32/23.jpg', 'title' => 'Husnul Khatimah', 'description' => 'Morning Ride'],
            ['image' => 'images/PojokD32/26.jpg', 'title' => 'Pander Josua Nababan', 'description' => 'Jejak Waktu: Nenek dan Cucu dalam Era Teknologi'],
            ['image' => 'images/PojokD32/22.jpg', 'title' => 'Alya Patricia', 'description' => 'Happiness'],
            ['image' => 'images/PojokD32/24.jpg', 'title' => 'Andi Muhammad Ahyar M', 'description' => 'Lantang Bangngia'],
            ['image' => 'images/PojokD32/27.jpg', 'title' => 'Andi Muhammad Ahyar M', 'description' => 'Mewarnai Hidup'],
            ['image' => 'images/PojokD32/59.jpg', 'title' => 'Andi Muhammad Haswir Hamsyah', 'description' => 'Warisan Adat'],
            ['image' => 'images/PojokD32/60.jpg', 'title' => 'Andi Muhammad Haswir Hamsyah', 'description' => 'Tarian Perang'],
            ['image' => 'images/PojokD32/63.jpg', 'title' => 'Nurul Haeria', 'description' => 'Sobat Kecil'],
            ['image' => 'images/PojokD32/64.jpg', 'title' => 'Pander Josua Nababan', 'description' => 'Mata Pekerja Keras'],
            ['image' => 'images/PojokD32/61.jpg', 'title' => 'Muhammad Fadhil Fayyadh', 'description' => 'Keriput Bahagia'],
            ['image' => 'images/PojokD32/58.jpg', 'title' => 'Najwa Hanana', 'description' => 'Mata Bunga'],
            ['image' => 'images/PojokD32/57.jpg', 'title' => 'Rara Hiya Najwa Amoen Amrulloh', 'description' => 'Senyuman Gadis Manis'],
            ['image' => 'images/PojokD32/62.jpg', 'title' => 'Najwa Hanana', 'description' => 'Dari Timur'],
            ['image' => 'images/PojokD32/5.jpg', 'title' => 'Teguh Aulia Syainur', 'description' => 'Bayang-bayang Seirama'],
            ['image' => 'images/PojokD32/7.jpg', 'title' => 'Muhammad Fadhil Fayyadh', 'description' => 'Mabadong'],
            ['image' => 'images/PojokD32/6.jpg', 'title' => 'Teguh Aulia Syainur', 'description' => 'Bersama dalam Mabadong'],
            ['image' => 'images/PojokD32/47.jpg', 'title' => 'Firliani A', 'description' => 'Silaga Tedong'],
            ['image' => 'images/PojokD32/13.jpg', 'title' => 'Talitha Estiningtyas', 'description' => 'Tarian Pengiring Duka'],
            ['image' => 'images/PojokD32/8.jpg', 'title' => 'Firliani A', 'description' => 'Tau-Tau Sebagai Simbol Eksistensi Kematian'],
            ['image' => 'images/PojokD32/9.jpg', 'title' => 'Firliani A', 'description' => 'Kembali ke Asal'],
            ['image' => 'images/PojokD32/10.jpg', 'title' => 'Teguh Aulia Syainur', 'description' => 'Luhur'],
            ['image' => 'images/PojokD32/12.jpg', 'title' => 'Alya Patricia', 'description' => 'Persiapan Pembersihan Jenazah'],
            ['image' => 'images/PojokD32/11.jpg', 'title' => 'Andi Muhammad Ahyar M', 'description' => 'Mangangka Saringan'],
            ['image' => 'images/PojokD32/4.jpg', 'title' => 'Andi Muhammad Ahyar M', 'description' => 'Personifikasi Jiwa yang Abadi'],
            ['image' => 'images/PojokD32/43.jpg', 'title' => 'Andi Muhammad Haswir Hamsyah', 'description' => 'Hiburan Penghapus Duka'],
            ['image' => 'images/PojokD32/47.jpg', 'title' => 'Teguh Aulia Syainur', 'description' => 'Baku Tanduk'],
            ['image' => 'images/PojokD32/42.jpg', 'title' => 'Andi Muhammad Ahyar M', 'description' => 'Sejauh Mata Menantang'],
            ['image' => 'images/PojokD32/46.jpg', 'title' => 'Putri Indah Nurhayani', 'description' => 'Pamendio Tedong'],
            ['image' => 'images/PojokD32/45.jpg', 'title' => 'Putri Indah Nurhayani', 'description' => 'Kembali Segar'],
            ['image' => 'images/PojokD32/2.jpg', 'title' => 'Nur Afniah Rahmah S', 'description' => 'Hidden Beauty: Cows and Trash Under The Blue Sky'],
            ['image' => 'images/PojokD32/1.jpg', 'title' => 'Nur Afniah Rahmah S', 'description' => 'Rupa dan Ratap'],
            ['image' => 'images/PojokD32/3.jpg', 'title' => 'Andi Fadhal Shoutul Haq', 'description' => 'Cita Rasa Realita.'],
            ['image' => 'images/PojokD32/73.jpg', 'title' => 'Muhammad Fadhil Fayyadh', 'description' => 'Pengrajin Gerabah'],
            ['image' => 'images/PojokD32/70.jpg', 'title' => 'Junika Siswanti Arham', 'description' => 'Memikul Gerabah'],
            ['image' => 'images/PojokD32/68.jpg', 'title' => 'Andi Muhammad Ahyar M', 'description' => 'The Creator of Tau-Tau'],
            ['image' => 'images/PojokD32/65.jpg', 'title' => 'Andi Muhammad Ahyar M', 'description' => 'Ikatan Batin'],
            ['image' => 'images/PojokD32/71.jpg', 'title' => 'Putri Indah Nurhayani', 'description' => 'Keramaian Pasar Kuda'],
            ['image' => 'images/PojokD32/75.jpg', 'title' => 'Putri Indah Nurhayani', 'description' => 'Kristalisasi NaCl'],
            ['image' => 'images/PojokD32/66.jpg', 'title' => 'Andi Muhammad Ahyar M', 'description' => 'Petani Garam'],
            ['image' => 'images/PojokD32/72.jpg', 'title' => 'Andi Muhammad Haswir Hamsyah', 'description' => 'Pekerja Phinisi'],
            ['image' => 'images/PojokD32/74.jpg', 'title' => 'Teguh Aulia Syainur', 'description' => 'Perspektif-Reflektif.'],
            ['image' => 'images/PojokD32/67.jpg', 'title' => 'Alya Patricia', 'description' => 'Morning Glory'],
            ['image' => 'images/PojokD32/69.jpg', 'title' => 'Pander Josua Nababan', 'description' => 'Kisah Benang: Sentuhan Seni dalam Menenun Kajang'],
            ['image' => 'images/PojokD32/41.jpg', 'title' => 'Teguh Aulia Syainur', 'description' => 'Serah Diri'],
            ['image' => 'images/PojokD32/39.jpg', 'title' => 'Andi Muhammad Ahyar M', 'description' => 'Sembahyang'],
            ['image' => 'images/PojokD32/40.jpg', 'title' => 'Firdi Athaya', 'description' => 'Purnama Sasih Kasa'],
            ['image' => 'images/PojokD32/38.jpg', 'title' => 'Andi Fadhal Shoutul Haq', 'description' => 'Semangat Menyambut Kemenangan'],
            ['image' => 'images/PojokD32/31.jpg', 'title' => 'Husnul Khatimah', 'description' => 'Gedung Phinisi Sebagai Landmark Jalan A.P. Pettarani'],
            ['image' => 'images/PojokD32/30.jpg', 'title' => 'Putri Indah Nurhayani', 'description' => 'Menjemput Mentari'],
            ['image' => 'images/PojokD32/33.jpg', 'title' => 'Putri Indah Nurhayani', 'description' => 'Rayuan Pulau Kelapa'],
            ['image' => 'images/PojokD32/28.jpg', 'title' => 'Andi Muhammad Haswir Hamsyah', 'description' => 'Fajar di Lolai'],            
            ['image' => 'images/PojokD32/37.jpg', 'title' => 'Afriana', 'description' => 'Back to Nature.'],
            ['image' => 'images/PojokD32/32.jpg', 'title' => 'Andi Muhammad Haswir Hamsyah', 'description' => 'Phinisi di Pantai Losari'],
            ['image' => 'images/PojokD32/36.jpg', 'title' => 'Afriana', 'description' => 'Akhir yang Selalu Memberi Keindahan'],
            ['image' => 'images/PojokD32/35.jpg', 'title' => 'Teguh Aulia Syainur', 'description' => 'Tertahan Euforia'],
            ['image' => 'images/PojokD32/29.jpg', 'title' => 'Rara Hiya Najwa Amoen Amrulloh', 'description' => 'Lalu Lalang Kota'],
            ['image' => 'images/PojokD32/34.jpg', 'title' => 'Teguh Aulia Syainur', 'description' => 'Semenjana Dalam Haribaan Semesta'],
        ];

        return view('gallery', compact('cardsPict'));

    }

    public function gallery($title)
    {
        return view('gallery', compact('title'));
    }
}