@extends ('layouts.landing-page')

@section('title', 'UKM Fotografi Universitas Hasanuddin')

@section('hero')
    <!-- Optional overlay for text readability -->
    <div class="absolute inset-0 bg-black opacity-40 z-10"></div>
    <!-- adding dissolve effect on the div id:container or the container that has the image background-->
    <div class="absolute inset-0 bg-gradient-to-b from-transparent to-black"></div>

    <div class="hero-title relative self-center ml-4 z-20 fade-in">
        <h1 class="text-white text-7xl font-bold mb-4">UKM Fotografi</h1>
        <h2 class="text-white text-3xl">Universitas Hasanuddin</h2>
    </div>
    
    <!-- Content within the container -->
    <div class="text-white z-20 relative text-start mb-4 mx-4">
        <h2 class="text-xl font-md mb-3 hidden md:flex border-b">Best of The Month</h2>
        <!-- cards holding images -->
        <div class="md:flex items-center justify-center space-x-4 hidden">
            @foreach ($heroBestPhotos as $photo)
                <div class="card p-4 pt-2 cursor-pointer shadow-lg bg-white/5 rounded-box backdrop-blur-md transform transition-transform duration-300 hover:scale-105" onclick="changeBackground('{{ asset('images/' . $photo['image']) }}')">
                    <p class="title pb-1">{{ $photo['name'] }}</p>
                    <img src="{{ asset('images/' . $photo['image']) }}" alt="{{ $photo['name'] }}" class="w-40 h-40 object-cover rounded-lg">
                </div>
            @endforeach
        </div>
    </div>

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
@endsection


@section('news')
    <h1 class="text-2xl font-bold text-center border-b pb-2">Berita Terkini</h1> <!-- add link to the news page -->

    <!-- news container -->
    <div class="news-container w-full h-screen md:h-[500px] grid grid-cols-1 md:grid-cols-4 gap-8 p-4 px-4">
        <!-- Headline Section (3 parts of the grid) -->
        <div class="headline col-span-3 h-full">
            <div class="card border border-white bg-cover w-full h-full cursor-pointer rounded-box" style="background-image: url('{{ asset('images/nature1.jpg') }}');">
                <!-- Headline content can go here -->
                <div class="flex rounded-box items-end justify-start pl-10 pb-10 h-64 md:h-full group text-white bg-black bg-opacity-50">
                    <h1 class="text-2xl group-hover:bg-white/5 shadow-xl backdrop-blur-md bg-opacity-70 py-2 px-4 transition-all duration-300 ease rounded-md font-xl">Headline Title</h1>
                </div>
            </div>
        </div>

        <!-- Small Cards Section -->
        <div class="small-cards col-span-1 flex flex-col justify-between gap-2 h-full">
            @foreach ($newsItems as $item)
                <div class="news-ket flex flex-row items-center gap-4 rounded-box group hover:bg-white hover:bg-white/7 shadow-xl backdrop-blur-md bg-opacity-70 group duration-300 ease-in cursor-pointer"> <!-- Add group class -->
                    <div class="card bg-cover h-32 w-32 md:w-0 lg:w-32 transition-all duration-300 ease-in group-hover:rounded-r-none" style="background-image: url('{{ asset('images/' . $item['image']) }}');"></div>
                    
                </div>
            @endforeach
        </div>
    </div>
@endsection


@section('gallery')
    <h1 class="w-full text-2xl font-bold mb-6 text-center border-b pb-2">Galeri Kami</h1>
    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-4">
        @foreach ($galleryItems as $item)
            <!-- <a href="{{ route('gallery.show', ['title' => urlencode($item['title'])]) }}">
                <div class="card border border-white bg-cover h-64 flex flex-col justify-end p-4 transform transition-transform duration-300 hover:scale-100 hover:z-10 cursor-pointer" style="background-image: url('{{ asset('images/' . $item['image']) }}');">
                    <div class="bg-white/5 shadow-xl backdrop-blur-md bg-opacity-70 p-4 rounded-box text-center">
                        <h4 id="judulGallery" class="text-white text-lg">{{ $item['title'] }}</h4>
                    </div>
                </div> 
            </a> -->
            <a href="{{ url('gallery') }}">
                <div class="card border border-white bg-cover h-64 flex flex-col justify-end p-4 transform transition-transform duration-300 hover:scale-100 hover:z-10 cursor-pointer" style="background-image: url('{{ asset('images/' . $item['image']) }}');">
                    <div class="bg-white/5 shadow-xl backdrop-blur-md bg-opacity-70 p-4 rounded-box text-center">
                        <h4 id="judulGallery" class="text-white text-lg">{{ $item['title'] }}</h4>
                    </div>
                </div> 
            </a>
        @endforeach
    </div>
    <div class="flex items-center justify-center mt-5">
        <button class="more-gallery border px-8 py-2 text-white rounded-md transform transition-all duration-300 hover:scale-105 hover:text-black hover:bg-white">Lainnya</button>
    </div>
@endsection


@section('products')
    <h1 class="text-2xl font-bold mb-6 text-center border-b pb-2">Inventoris Kami</h1>
    <div class="w-full max-w-7xl h-96 mx-7 rounded-lg shadow-lg overflow-hidden border border-white">
        <div class="relative">
            <div class="slider flex" id="slider">
                @foreach ($productItems as $item)
                    <div class="w-full h-80 flex-shrink-0" style="background-image: url('{{ asset($item['image']) }}'); background-size: cover; background-position: center;">
                        <div class="flex items-end justify-between gap-8 h-full bg-black bg-opacity-5">
                            <div class="left flex gap-4 pl-3">
                                <p class="bg-black text-left bg-opacity-60 border px-5 py-2 mb-4 text-white rounded-md"><b>{{ $item['title'] }}</b> <br> {{ $item['price-umum'] }} <br> {{ $item['price-mahasiswa'] }}</p>
                            </div>                            
                            <div class="right pr-3"><button class="sewa-btn hover:bg-white/5 shadow-xl backdrop-blur-md bg-opacity-70 border px-5 py-2 mb-4 rounded-md transform transition-transform duration-300 hover:scale-105 text-white">Sewa Inventori</button></div>
                        </div>
                    </div>
                @endforeach
            </div>
            <div class="absolute inset-y-0 left-0 flex items-center justify-center">
                <button class="rounded-full p-2 shadow-xl" id="prevButton">
                    <span class="text-white text-2xl">&lt;</span>
                </button>
            </div>
            <div class="absolute inset-y-0 right-0 flex items-center justify-center">
                <button class="rounded-full p-2 shadow-xl" id="nextButton">
                    <span class="text-white text-2xl">&gt;</span>
                </button>
            </div>
        </div>
        <div class="flex justify-center mt-6" id="pagination">
            @for ($i = 0; $i < count($productItems); $i++)
                <span class="h-2 w-2 rounded-full bg-gray-400 mx-1 cursor-pointer" onclick="goToSlide({{ $i }})"></span>
            @endfor
        </div>
    </div>
@endsection


@section('about-us')
    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-2 gap-8 p-8 rounded-box border border-white shadow-xl backdrop-blur-md">
        <div class="card border border-white bg-cover h-64 flex flex-col justify-end p-4 border-box" style="background-image: url('{{ asset('images/street1.jpg') }}');"></div>
        <div class="sambutan rounded-box text-left flex flex-col">
            <h1 class="text-white text-2xl font-bold mb-4 border-b border-white pb-2">BPH UKMF Fotografi Unhas</h1>
            <p class="kata-kata mb-6">"Lorem ipsum, dolor sit amet consectetur adipisicing elit. Excepturi commodi enim optio qui odit ad rerum vero alias sunt blanditiis sint repellat corporis fugit doloremque recusandae molestias sapiente dicta ipsa, doloribus repudiandae!"</p>
            <a href="{{ url('bph') }}"><button class="bph-btn border-white hover:bg-white/5 shadow-xl backdrop-blur-md bg-opacity-70 border px-5 py-2 rounded-md transform transition-transform duration-200 hover:scale-90 text-white w-50 mt-auto">Profil Pengurus</button></a>
        </div>
    </div>    
@endsection