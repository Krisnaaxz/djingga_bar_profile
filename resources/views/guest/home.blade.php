<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Djingga Bar & Code</title>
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
                    <h2 class="text-3xl font-bold mb-4 text-gray-800">About Djingga Bar & Code</h2>
                    <p class="text-gray-600 mb-4">Djingga Bar & Code is a unique blend of a cozy bar and a tech hub. We offer a wide range of beverages and a comfortable space for coding enthusiasts to work and collaborate.</p>
                    <p class="text-gray-600">Our mission is to create a community where technology meets relaxation. Whether you're here for a drink or to code, we have something for everyone.</p>
                </div>
            </div>
        </div>
    </section>
    {{-- SECTION ABOUT END --}}

    {{-- SECTION MENU --}}
    <section class="bg-white py-8">
        <div class="container mx-auto px-4">
            <h2 class="text-3xl font-bold mb-6 text-center text-gray-800">Our Signature Menu</h2>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <x-card-smenu
                    :image="asset('images/coffee.png')"
                    title="Coffee"
                    description="Freshly brewed coffee made from premium beans."
                    price="Rp 30.000"
                    link="/menu/coffee"
                />
                <x-card-smenu
                    :image="asset('images/carbonara.png')"
                    title="Carbonara"
                    description="Delicious carbonara with lasagna."
                    price="Rp 80.000"
                    link="/menu/carbonara"
                />
                <x-card-smenu
                    :image="asset('images/burger.png')"
                    title="Burger"
                    description="Delicious snacks to complement your drinks."
                    price="Rp 50.000"
                    link="/menu/burger"
                />
            </div>
        </div>
    </section>
    {{-- SECTION MENU END --}}
    {{-- TESTIMONI --}}
    <section class="bg-white py-8 my-32 mx-32 overflow-x-hidden">
        <div class="container mx-auto px-4">
            <h2 class="text-3xl font-bold mb-6 text-center text-gray-800">What Our Customers Say</h2>
            <div class="overflow-x-auto">
                <div class="flex space-x-6 pb-4" style="width: max-content;">
                    <x-cad-testi
                        description='"Great atmosphere and friendly staff. The perfect place to unwind after a long day of coding."'
                        author="Alice Johnson"
                    />
                    <x-cad-testi
                        description='"The coffee is top-notch, and the coding environment is inspiring. Highly recommend!"'
                        author="Bob Smith"
                    />
                    <x-cad-testi
                        description="A unique blend of a bar and a tech hub. Perfect for networking with fellow developers."
                        author="Charlie Davis"
                    />
                    <x-cad-testi
                        description="I love the vibe here! It's a great place to relax and get some work done."
                        author="Diana Prince"
                    />
                    <x-cad-testi
                        description="The food and drinks are fantastic. A must-visit spot for anyone in the tech community."
                        author="Ethan Hunt"
                    />
                    <x-cad-testi
                        description="Perfect blend of work and leisure. The staff are super friendly and the environment is inspiring."
                        author="Fiona Gallagher"
                    />
                    <x-cad-testi
                        description="A hidden gem for coders and tech enthusiasts. The coffee is amazing!"
                        author="George Clooney"
                    />
                    <x-cad-testi
                        description="The perfect spot to brainstorm and collaborate with fellow developers."
                        author="Hannah Baker"
                    />
                </div>
            </div>
        </div>
    </section>
    {{-- TESTIMONI END --}}
    {{-- GALLERY CARD--}}
{{-- Tambahkan section gallery di resources/views/welcome.blade.php --}}
<!-- Gallery Section -->
    <section id="gallery" class="py-12 bg-gradient-to-b from-white to-gray-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-12">
                <h2 class="text-3xl font-bold text-gray-900 sm:text-4xl">Our Gallery</h2>
                <p class="mt-4 text-lg text-gray-600">Check out our latest moments from Instagram</p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
                @php
                    $galleries = \App\Models\Gallery::where('isActive', true)->latest()->take(8)->get();
                @endphp

                @foreach($galleries as $gallery)
                <div class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-lg transition-all duration-300 transform hover:scale-105">
                    <!-- Instagram Square Image Container -->
                    <div class="relative w-full aspect-square bg-gray-100 overflow-hidden">
                        <img src="{{ $gallery->image}}"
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
                                <path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.40s-.644-1.44-1.439-1.44z"/>
                            </svg>
                            View on Instagram
                        </a>
                    </div>
                </div>
                @endforeach
            </div>

            <!-- View More Gallery Button -->
            @if($galleries->count() >= 8)
            <div class="text-center mt-12">
                <a href="#" class="inline-flex items-center px-6 py-3 bg-gradient-to-r from-pink-500 to-purple-600 text-white font-semibold rounded-lg hover:from-pink-600 hover:to-purple-700 transition-all duration-300 shadow-lg hover:shadow-xl">
                    <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.40c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/>
                    </svg>
                    View More Gallery
                </a>
            </div>
            @endif
        </div>
    </section>
    {{-- GALLERY END --}}
</body>
</html>
