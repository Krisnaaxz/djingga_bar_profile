<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Home - Djingga Bar & Code</title>
    <link rel="icon" type="image/jpeg" href="{{ asset('images/djingga.jpg') }}">
    <!-- (?resources/css/app.css-->
    @vite('resources/css/app.css')
</head>
<body>

    <div class="pt-30"></div>
    {{-- SECTION ABOUT --}}
    <section class="bg-white py-8 my-32">
        <div class="container mx-auto px-4">
            <div class="flex flex-col md:flex-row items-center">
                <div class="md:w-1/2 mb-6 md:mb-0">
                    <img src="../../images/about2.jpg" alt="About Us" class="rounded-lg">
                </div>
                <div class="md:w-1/2 md:pl-10">
                    <h2 class="text-3xl font-bold mb-4 text-gray-800">Tentang Djingga Bar & Code</h2>
                    <p class="text-gray-600 mb-4">Djingga Bar & Code adalah perpaduan unik antara cafe yang nyaman dan tech hub. Kami menawarkan berbagai pilihan minuman dan makanan halal, serta ruang yang nyaman untuk para developer dan entrepreneur bekerja dan berkolaborasi.</p>
                    <p class="text-gray-600">Misi kami adalah menciptakan komunitas di mana teknologi bertemu dengan kenyamanan. Baik Anda datang untuk menikmati kopi maupun coding, kami memiliki sesuatu untuk semua orang.</p>
                </div>
            </div>
        </div>
    </section>
    {{-- SECTION ABOUT END --}}

    {{-- SECTION MENU --}}
    <section class="bg-white py-16">
        <div class="container mx-auto px-4 max-w-6xl">
            <div class="text-center mb-12">
                <h2 class="text-3xl font-bold text-gray-800 sm:text-4xl">Menu Signature Kami</h2>
                <p class="mt-4 text-lg text-gray-600">Makanan dan minuman lezat yang dibuat dengan cinta</p>
            </div>

            @php
                $signatureMenus = \App\Models\Menu::where('isSignature', true)->get();
            @endphp

            @if($signatureMenus->count() > 0)
                <div class="flex justify-center">
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8 max-w-5xl">
                        @foreach($signatureMenus as $menu)
                            <x-card-smenu
                                :image="$menu->image ? asset('storage/' . $menu->image) : asset('images/default-food.png')"
                                :title="$menu->name"
                                :description="$menu->description"
                                :price="'Rp ' . number_format($menu->price, 0, ',', '.')"
                                :link="route('menu.show', $menu->id)"
                            />
                        @endforeach
                    </div>
                </div>

                <!-- View More Menu Button -->
                @if(\App\Models\Menu::where('isSignature', true)->count() > 6)
                <div class="text-center mt-12">
                    <a href="{{ route('menu.index') }}" class="inline-flex items-center px-6 py-3 bg-gradient-to-r from-blue-500 to-blue-600 text-white font-semibold rounded-lg hover:from-blue-600 hover:to-blue-700 transition-all duration-300 shadow-lg hover:shadow-xl">
                        <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M3 18h18v-2H3v2zm0-5h18v-2H3v2zm0-7v2h18V6H3z"/>
                        </svg>
                        View All Menu
                    </a>
                </div>
                @endif
            @else
                {{-- Empty State --}}
                <div class="flex justify-center">
                    <div class="bg-gray-50 rounded-xl p-8 max-w-md">
                        <div class="text-center">
                            <svg class="mx-auto h-16 w-16 text-gray-400 mb-4" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M11,9H9V2H7V9H5V2H3V9C3,10.1 3.9,11 5,11H9C10.1,11 11,10.1 11,9V2H9V9M12,15.5A0.5,0.5 0 0,1 11.5,15A0.5,0.5 0 0,1 12,14.5A0.5,0.5 0 0,1 12.5,15A0.5,0.5 0 0,1 12,15.5M13,1V4L21,12L13,20V23H12L4,15V14L12,6V1H13Z"/>
                            </svg>
                            <h3 class="text-xl font-semibold text-gray-900 mb-2">Belum Ada Menu Signature</h3>
                            <p class="text-gray-600">Chef kami sedang menyiapkan sesuatu yang istimewa!</p>
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </section>
    {{-- SECTION MENU END --}}

    {{-- TESTIMONI --}}
    <section class="bg-white py-16 my-32 overflow-hidden">
        <div class="container mx-auto px-4">
            <div class="text-center mb-12">
                <h2 class="text-3xl font-bold text-gray-800 sm:text-4xl">Apa Kata Pelanggan Kami</h2>
                <p class="mt-4 text-lg text-gray-600">Ulasan nyata dari pelanggan setia kami</p>
            </div>

            @php
                $testimonials = \App\Models\Testimonial::all();
            @endphp

            @if($testimonials->count() > 0)
                @if($testimonials->count() <= 4)
                    {{-- Grid layout untuk 4 atau kurang testimoni --}}
                    <div class="flex justify-center">
                        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 max-w-7xl">
                            @foreach($testimonials as $testimonial)
                                <x-cad-testi
                                    :description="$testimonial->message"
                                    :author="$testimonial->name"
                                />
                            @endforeach
                        </div>
                    </div>
                @else
                    {{-- Horizontal scroll untuk lebih dari 4 testimoni --}}
                    <div class="relative">
                        <div id="testimonialScroller" class="overflow-x-auto scrollbar-autohide">
                            <div class="flex space-x-6 pb-4 px-4 md:px-8" style="width: max-content;">
                                @foreach($testimonials as $testimonial)
                                    <div class="flex-shrink-0 w-80">
                                        <x-cad-testi
                                            :description="$testimonial->message"
                                            :author="$testimonial->name"
                                        />
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>

                    <script>
                        // Auto-hide scrollbar functionality
                        (function() {
                            const scroller = document.getElementById('testimonialScroller');
                            let scrollTimeout;

                            if (scroller) {
                                scroller.addEventListener('scroll', function() {
                                    // Add 'scrolling' class when scrolling
                                    scroller.classList.add('scrolling');

                                    // Clear previous timeout
                                    clearTimeout(scrollTimeout);

                                    // Remove 'scrolling' class after scrolling stops (1 second)
                                    scrollTimeout = setTimeout(function() {
                                        scroller.classList.remove('scrolling');
                                    }, 1000);
                                });
                            }
                        })();
                    </script>
                @endif
            @else
                {{-- Empty State --}}
                <div class="text-center py-16">
                    <div class="bg-gray-50 rounded-xl p-8 max-w-md mx-auto">
                        <svg class="mx-auto h-16 w-16 text-gray-400 mb-4" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M20 2H4c-1.1 0-2 .9-2 2v12c0 1.1.9 2 2 2h4l4 4 4-4h4c1.1 0 2-.9 2-2V4c0-1.1-.9-2-2-2zm-8 9c-.6 0-1-.4-1-1s.4-1 1-1 1 .4 1 1-.4 1-1 1zm-4 0c-.6 0-1-.4-1-1s.4-1 1-1 1 .4 1 1-.4 1-1 1zm8 0c-.6 0-1-.4-1-1s.4-1 1-1 1 .4 1 1-.4 1-1 1z"/>
                        </svg>
                        <h3 class="text-xl font-semibold text-gray-900 mb-2">Belum Ada Ulasan</h3>
                        <p class="text-gray-600 mb-4">Jadilah yang pertama membagikan pengalaman Anda!</p>
                        <a href="#contact" class="inline-flex items-center px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors duration-200">
                            Tulis Ulasan
                        </a>
                    </div>
                </div>
            @endif
        </div>
    </section>
    {{-- TESTIMONI END --}}

    {{-- GALLERY CARD--}}
    <section id="gallery" class="py-16 bg-gradient-to-b from-white to-gray-50">
        <div class="container mx-auto px-4 max-w-7xl">
            <div class="text-center mb-12">
                <h2 class="text-3xl font-bold text-gray-900 sm:text-4xl">Galeri Kami</h2>
                <p class="mt-4 text-lg text-gray-600">Lihat momen terbaru kami dari Instagram</p>
            </div>

            @php
                $galleries = \App\Models\Gallery::where('isActive', true)->latest()->take(8)->get();
            @endphp

            @if($galleries->count() > 0)
                <div class="flex justify-center">
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6 max-w-6xl">
                        @foreach($galleries as $gallery)
                        <div class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-lg transition-all duration-300 transform hover:scale-105">
                            <!-- Instagram Square Image Container -->
                            <div class="relative w-full aspect-square bg-gray-100 overflow-hidden group">
                                <img src="{{ $gallery->image }}"
                                    alt="{{ $gallery->title ?: 'Gallery Item' }}"
                                    class="w-full h-full object-cover transition-transform duration-300 hover:scale-110"
                                    loading="lazy"
                                    onerror="this.src='data:image/svg+xml;base64,{{ base64_encode('<svg width="400" height="400" xmlns="http://www.w3.org/2000/svg"><rect width="100%" height="100%" fill="#E1306C"/><text x="50%" y="50%" font-family="Arial" font-size="20" fill="white" text-anchor="middle" dy=".3em">Instagram Post</text></svg>') }}'">

                                <!-- Instagram Overlay Icon -->
                                <div class="absolute top-3 right-3 bg-white bg-opacity-90 rounded-full p-2 opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                                    <svg class="w-4 h-4 text-pink-500" fill="currentColor" viewBox="0 0 24 24">
                                        <path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/>
                                    </svg>
                                </div>
                            </div>

                            <!-- Content Section - Compact -->
                            <div class="p-4">
                                <h3 class="font-semibold text-gray-900 text-sm mb-2 line-clamp-2 leading-tight">
                                    {{ $gallery->title ?: 'Gallery Item' }}
                                </h3>

                                <a href="{{ $gallery->url }}" target="_blank"
                                class="inline-flex items-center text-xs text-pink-600 hover:text-pink-800 transition-colors duration-200 font-medium">
                                    <svg class="w-3 h-3 mr-1" fill="currentColor" viewBox="0 0 24 24">
                                        <path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.40s-.644-1.44-1.439-1.40z"/>
                                    </svg>
                                    View on Instagram
                                </a>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>

                <!-- View More Gallery Button -->
                @if($galleries->count() >= 8)
                <div class="text-center mt-12">
                    <a href="#" class="inline-flex items-center px-6 py-3 bg-gradient-to-r from-pink-500 to-purple-600 text-white font-semibold rounded-lg hover:from-pink-600 hover:to-purple-700 transition-all duration-300 shadow-lg hover:shadow-xl">
                        <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.40c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.40z"/>
                        </svg>
                        View More Gallery
                    </a>
                </div>
                @endif
            @else
                {{-- Empty State --}}
                <div class="flex justify-center">
                    <div class="bg-gray-50 rounded-xl p-8 max-w-md">
                        <div class="text-center">
                            <svg class="mx-auto h-16 w-16 text-gray-400 mb-4" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.40c.795 0 1.439-.645 1.439-1.40s-.644-1.40-1.439-1.40z"/>
                            </svg>
                            <h3 class="text-xl font-semibold text-gray-900 mb-2">Belum Ada Item Galeri</h3>
                            <p class="text-gray-600">Segera hadir foto-foto terbaru kami!</p>
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </section>
    {{-- GALLERY END --}}
</body>
</html>
