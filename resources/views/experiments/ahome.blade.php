<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>UKM Fotografi Universitas Hasanuddin</title>
    @vite(['resources/js/app.js', 'resources/css/app.css']) <!-- Connenting to JS and CSS at once using vite-->

    <style>
        @import url('https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,400;0,500;0,700;1,400;1,500;1,700&display=swap');
        body {
            height: 200vh;
            background-color: black;
        }

        .underline-custom {
            position: relative;
        }

        .underline-custom::after {
            content: '';
            position: absolute;
            left: 0;
            right: 425px;
            bottom: -4px; /* Adjust the distance here */
            height: 1px; /* Thickness of the underline */
            background-color: currentColor; /* Matches the text color */
        }

        .news-custom {
            width: 24rem;
            height: 16rem;
        }
    </style>

</head>
<body class="relative">
    <header class="absolute top-0 left-0 w-full p-4 z-30">
        <nav class="relative container mx-auto p-4">
            <!-- Flex container -->
            <div class="flex items-center justify-between">
                <!-- LOGO -->
                <div class="pt-1">
                    <img src="{{ asset('images/logo.png') }}" alt="Example Image" />
                </div>
                <!-- NAV LIST -->
                <div class="hidden md:flex space-x-10 py-4 px-7 shadow-lg bg-white/5 rounded-box backdrop-blur-md"> <!-- md:flex = if the width is medium/550px(assigned value) then the display will be flex (it was hidden before) -->
                    <a href="#" class="nav-a font-medium text-white border-b-2 border-transparent hover:border-white transition duration-200">Berita</a>
                    <a href="#" class="nav-a font-medium text-white border-b-2 border-transparent hover:border-white transition duration-200">Galeri</a>
                    <a href="#" class="nav-a font-medium text-white border-b-2 border-transparent hover:border-white transition duration-200">Sewa Alat</a>
                    <a href="#" class="nav-a font-medium text-white border-b-2 border-transparent hover:border-white transition duration-200">Kontak</a>
                </div>

                <!-- creating hamburger menu using button and control it from js and css-->
                <button id="menu-btn" class="block hamburger md:hidden focus:outline-none">
                    <span class="hamburger-top"></span>
                    <span class="hamburger-middle"></span>
                    <span class="hamburger-bottom"></span>
                </button>
            </div>

            <!-- the hidden menu. only shown when the screen size is big (md:hidden) -->
            <div class="md:hidden">
                <div id="menu" class="absolute flex-col items-center self-end hidden py-6 mt-10 space-y-6 font-bold bg-white sm:w-auto sm:self-center left-6 right-6">
                    <a href="#" class="hover:text-blue">Berita</a>
                    <a href="#" class="hover:text-blue">Galeri</a>
                    <a href="#" class="hover:text-blue">Sewa Alat</a>
                    <a href="#" class="hover:text-blue">Kontak</a>
                </div>
            </div>
        </nav>
    </header>

    <main class="bg-black">
        <!-- HERO -->
        <!-- Background container -->
        <div id="hero-container" class="relative hero-news w-full h-screen flex items-end justify-between" style="background-image: url('{{ asset('images/hero.jpg') }}'); background-size: cover; background-position: center; background-repeat: no-repeat;">
            <!-- Optional overlay for text readability -->
            <div class="absolute inset-0 bg-black opacity-40 z-10"></div>
            <!-- adding dissolve effect on the div id:container or the container that has the image background-->
            <div class="absolute inset-0 bg-gradient-to-b from-transparent to-black"></div>

            <div class="hero-title relative self-center ml-4 z-20 hidden">
                <h1 class="text-white text-7xl font-bold">UKM Fotografi</h1>
                <h2 class="text-white text-3xl">Universitas Hasanuddin</h2>
            </div>
            
            <!-- Content within the container -->
            <div class="text-white z-20 relative text-start mb-4 mx-4">
                <h2 class="text-xl font-md mb-3 hidden md:flex underline-custom">Best of The Month</h2>
                <!-- cards holding images -->
                <div class="md:flex items-center justify-center space-x-4 hidden">
                    <div class="card p-4 pt-2 cursor-pointer shadow-lg bg-white/5 rounded-box backdrop-blur-md" onclick="changeBackground('{{ asset('images/news1.jpg') }}')">
                        <p class="title pb-1">a news</p>
                        <img src="{{ asset('images/news1.jpg') }}" alt="Image 1" class="w-40 h-40 object-cover rounded-lg">
                    </div>

                    <div class="card p-4 pt-2 cursor-pointer shadow-lg bg-white/5 rounded-box backdrop-blur-md" onclick="changeBackground('{{ asset('images/news2.jpg') }}')">
                        <p class="title pb-1">a news</p>
                        <img src="{{ asset('images/news2.jpg') }}" alt="Image 2" class="w-40 h-40 object-cover rounded-lg">
                    </div>
                    <div class="card p-4 pt-2 cursor-pointer shadow-lg bg-white/5 rounded-box backdrop-blur-md" onclick="changeBackground('{{ asset('images/news3.jpg') }}')">
                        <p class="title pb-1">a news</p>
                        <img src="{{ asset('images/news3.jpg') }}" alt="Image 3" class="w-40 h-40 object-cover rounded-lg">
                    </div>
                </div>
            </div>

            <!-- <div class="news-container z-20 self-center mx-auto">
                <div class="p-4 pt-2 cursor-pointer shadow-lg bg-white/5 rounded-box backdrop-blur-md" onclick="changeBackground('{{ asset('images/news3.jpg') }}')">
                    <p class="new-s title pb-1">a news</p>
                    <div class="news-para overflow-hidden w-full">
                        <p class="w-24">Lorem ipsum dolor sit amet consectetur adipisicing elit. Facilis reprehenderit, cupiditate unde nisi tempore similique placeat quidem vitae aliquam sint quasi accusantium quaerat nihil! Maiores, odit aspernatur necessitatibus, quo iure suscipit esse distinctio perspiciatis, autem quod cupiditate repellendus quaerat assumenda itaque velit exercitationem? Quibusdam mollitia a nesciunt minima neque sunt.</p>
                    </div>                    
                </div> 
            </div> -->

            <div class="news-container hidden z-20 self-center mx-auto news-custom">
                <div class="p-4 pt-2 shadow-xl bg-white/10 rounded-lg backdrop-blur-md" onclick="changeBackground('{{ asset('images/news3.jpg') }}')">
                    <div class="news-para overflow-hidden w-full max-h-xs text-justify"> <!-- Set max height -->
                        <p class="whitespace-normal overflow-hidden text-ellipsis"> <!-- Allow wrapping and add ellipsis -->
                            Lorem ipsum dolor sit amet consectetur adipisicing elit. Facilis reprehenderit, cupiditate unde nisi tempore similique placeat quidem vitae aliquam sint quasi accusantium quaerat nihil! Maiores, odit aspernatur necessitatibus, quo iure suscipit esse distinctio perspiciatis, autem quod cupiditate repellendus quaerat assumenda itaque velit exercitationem? Quibusdam mollitia a nesciunt minima neque sunt.
                        </p>
                    </div>   
                    <button class="cursor-pointer hover:outline hover:outline-1 duration-100 ease-in-out read-more shadow-lg bg-white/2 rounded-lg backdrop-blur-md p-2 mt-4">Read More</button>                 
                </div> 
            </div>
        </div>

        <!-- GALLERY -->
        <div class="container mt-10 mx-auto px-4 py-8">
            <h1 class="text-2xl font-bold mb-6">Responsive Cards</h1>
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-4">
                @foreach ($images as $index => $image)
                    <div class="relative overflow-hidden bg-cover rounded-lg shadow-lg" style="background-image: url('{{ asset($image) }}'); height: 200px;">
                        <div class="flex items-center justify-center h-full bg-black bg-opacity-50">
                            <div class="text-center text-white">
                                <h5 class="text-lg font-bold">Card Title {{ $index + 1 }}</h5>
                                <p class="mt-2">Some quick example text to build on the card title and make up the bulk of the card's content.</p>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

    </main>

    <!-- Internal JavaScript to handle background change -->
    <script>
    // Function to change the background image of the container
    function changeBackground(imageUrl) {
        const container = document.getElementById('hero-container');
        container.style.backgroundImage = `url('${imageUrl}')`; // Set the new background image
    }
    </script>
</body>
</html>