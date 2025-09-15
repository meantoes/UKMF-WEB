<nav class="relative container mx-auto p-4">
    <!-- Flex container -->
    <div class="flex items-center justify-between">
        <!-- LOGO -->
        <div class="pt-1">
            <img src="{{ asset('images/logo.png') }}" alt="Example Image" />
        </div>
        <!-- NAV LIST -->
        <div class="hidden md:flex space-x-10 py-4 px-7 shadow-lg bg-white/5 rounded-box backdrop-blur-md"> <!-- md:flex = if the width is medium/550px(assigned value) then the display will be flex (it was hidden before) -->
            <a href="" class="nav-a font-medium text-white border-b-2 border-transparent hover:border-white transition-all duration-200">Home</a>
            <a href="#gallery" class="nav-a font-medium text-white border-b-2 border-transparent hover:border-white transition-all duration-200">Galeri</a>
            <!-- <a href="#sewa-alat" class="nav-a font-medium text-white border-b-2 border-transparent hover:border-white transition-all duration-200">Sewa Alat</a> -->
            <a href="#about-us" class="nav-a font-medium text-white border-b-2 border-transparent hover:border-white transition-all duration-200">About Us</a>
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
        <div id="menu" class="absolute rounded-md text-white flex-col items-center self-end hidden py-6 mt-10 space-y-6 font-bold bg-white/5 backdrop-blur-md sm:w-auto sm:self-center left-6 right-6">
            <a href="#news" class="border-b-2 border-transparent transition-all duration-200 hover:border-white hover:text-blue">Berita</a>
            <a href="#gallery" class="border-b-2 border-transparent transition-all duration-200 hover:border-white hover:text-blue">Galeri</a>
            <a href="#sewa-alat" class="border-b-2 border-transparent transition-all duration-200 hover:border-white hover:text-blue">Sewa Alat</a>
            <a href="#about-us" class="border-b-2 border-transparent transition-all duration-200 hover:border-white hover:text-blue">Kontak</a>
        </div>
    </div>
</nav>