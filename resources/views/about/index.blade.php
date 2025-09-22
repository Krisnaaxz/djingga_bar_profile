<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>About - Djingga Bar & Code</title>
    @vite('resources/css/app.css')
</head>
<body>
    @include('layouts/navbar')

    {{-- HERO SECTION --}}
    <section class="relative bg-gradient-to-br from-amber-25 via-orange-25 to-amber-50 pt-24 pb-16">
        <div class="container mx-auto px-4">
            <div class="text-center">
                <h1 class="text-5xl md:text-6xl font-bold text-gray-700 mb-6">
                    About <span class="text-amber-500">Djingga Bar & Code</span>
                </h1>
                <p class="text-xl text-gray-500 max-w-3xl mx-auto leading-relaxed">
                    Where exceptional coffee meets cutting-edge technology. A unique space for developers, entrepreneurs, and coffee enthusiasts.
                </p>
            </div>
        </div>
    </section>

    {{-- MAIN CONTENT --}}
    <main class="py-16">
        <!-- Our Story Section -->
        <section class="mb-20">
            <div class="container mx-auto px-4">
                <div class="flex flex-col lg:flex-row items-center gap-12">
                    <div class="lg:w-1/2">
                        <div class="relative">
                            <img src="{{ asset('images/djingga.jpg') }}" alt="Djingga Bar Interior" class="rounded-2xl shadow-lg w-full h-96 object-cover">
                            <div class="absolute -bottom-6 -right-6 w-24 h-24 bg-amber-400 rounded-2xl flex items-center justify-center shadow-md">
                                <svg class="w-12 h-12 text-white" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M2,21H20V19H2M20,8H18V5H20M20,3H4V13A4,4 0 0,0 8,17H14A4,4 0 0,0 18,13V10H20A2,2 0 0,0 22,8V5C22,3.89 21.1,3 20,3Z"/>
                                </svg>
                            </div>
                        </div>
                    </div>
                    <div class="lg:w-1/2">
                        <div class="mb-6">
                            <span class="inline-block px-4 py-2 bg-amber-50 text-amber-600 rounded-full text-sm font-semibold mb-4">
                                Our Story
                            </span>
                            <h2 class="text-4xl font-bold text-gray-700 mb-6">
                                Where Code Meets Coffee
                            </h2>
                        </div>
                        <div class="space-y-4 text-gray-500 leading-relaxed">
                            <p>
                                Founded in 2023, Djingga Bar & Code was born from a simple idea: creating a space where technology professionals can fuel their creativity with exceptional coffee while building innovative digital solutions.
                            </p>
                            <p>
                                Located in the heart of the city, our cafe has become a hub for developers, designers, and tech enthusiasts who believe that great ideas are best shared over great coffee.
                            </p>
                            <p>
                                We combine quality coffee culture with a modern, tech-friendly environment that fosters collaboration and innovation.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- What Makes Us Special Section -->
        <section class="bg-gray-25 py-16 mb-20">
            <div class="container mx-auto px-4">
                <div class="text-center mb-12">
                    <h2 class="text-4xl font-bold text-gray-700 mb-4">Why Choose Us?</h2>
                    <p class="text-xl text-gray-500 max-w-2xl mx-auto">
                        More than just a cafe - we're designed for the digital age.
                    </p>
                </div>
                <div class="grid md:grid-cols-3 gap-8">
                    <!-- Feature 1 -->
                    <div class="bg-white rounded-2xl p-8 shadow-sm border border-gray-100 text-center group hover:shadow-md transition-shadow duration-300">
                        <div class="w-16 h-16 bg-gradient-to-br from-amber-300 to-orange-400 rounded-2xl flex items-center justify-center mx-auto mb-6 group-hover:scale-105 transition-transform duration-300">
                            <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.684 13.342C8.886 12.938 9 12.482 9 12c0-.482-.114-.938-.316-1.342m0 2.684a3 3 0 110-2.684m0 2.684l6.632 3.316m-6.632-6l6.632-3.316m0 0a3 3 0 105.367-2.684 3 3 0 00-5.367 2.684zm0 9.316a3 3 0 105.367 2.684 3 3 0 00-5.367-2.684z"></path>
                            </svg>
                        </div>
                        <h3 class="text-xl font-bold text-gray-700 mb-4">Tech-Friendly Space</h3>
                        <p class="text-gray-500">
                            High-speed WiFi, power outlets at every table, and comfortable seating designed for productive work sessions.
                        </p>
                    </div>
                    <!-- Feature 2 -->
                    <div class="bg-white rounded-2xl p-8 shadow-sm border border-gray-100 text-center group hover:shadow-md transition-shadow duration-300">
                        <div class="w-16 h-16 bg-gradient-to-br from-blue-300 to-indigo-400 rounded-2xl flex items-center justify-center mx-auto mb-6 group-hover:scale-105 transition-transform duration-300">
                            <svg class="w-8 h-8 text-white" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M2,21H20V19H2M20,8H18V5H20M20,3H4V13A4,4 0 0,0 8,17H14A4,4 0 0,0 18,13V10H20A2,2 0 0,0 22,8V5C22,3.89 21.1,3 20,3Z"/>
                            </svg>
                        </div>
                        <h3 class="text-xl font-bold text-gray-700 mb-4">Quality Coffee</h3>
                        <p class="text-gray-500">
                            Premium coffee beans, expertly crafted beverages, and fresh food to keep you energized throughout the day.
                        </p>
                    </div>
                    <!-- Feature 3 -->
                    <div class="bg-white rounded-2xl p-8 shadow-sm border border-gray-100 text-center group hover:shadow-md transition-shadow duration-300">
                        <div class="w-16 h-16 bg-gradient-to-br from-green-300 to-emerald-400 rounded-2xl flex items-center justify-center mx-auto mb-6 group-hover:scale-105 transition-transform duration-300">
                            <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                            </svg>
                        </div>
                        <h3 class="text-xl font-bold text-gray-700 mb-4">Community Hub</h3>
                        <p class="text-gray-500">
                            Regular meetups, networking events, and a welcoming community of tech professionals and entrepreneurs.
                        </p>
                    </div>
                </div>
            </div>
        </section>

        <!-- Contact & Location Section -->
        <section class="py-16">
            <div class="container mx-auto px-4">
                <div class="bg-gradient-to-br from-amber-400 to-orange-500 rounded-3xl p-12 text-center text-white shadow-lg">
                    <h2 class="text-4xl font-bold mb-4">Visit Us Today</h2>
                    <p class="text-xl mb-8 opacity-95">
                        Experience the perfect blend of technology and coffee culture.
                    </p>
                    <div class="grid md:grid-cols-2 gap-8 max-w-4xl mx-auto">
                        <div class="bg-white bg-opacity-15 backdrop-blur-sm rounded-2xl p-6 border border-white border-opacity-20">
                            <h3 class="text-xl font-semibold mb-4">Location & Hours</h3>
                            <div class="space-y-2 text-left">
                                <p>📍 Jl. Teknologi No. 123, Jakarta Selatan</p>
                                <p>🕐 Monday - Friday: 7:00 AM - 10:00 PM</p>
                                <p>🕐 Weekend: 8:00 AM - 11:00 PM</p>
                                <p>📞 (021) 555-0123</p>
                            </div>
                        </div>
                        <div class="bg-white bg-opacity-15 backdrop-blur-sm rounded-2xl p-6 border border-white border-opacity-20">
                            <h3 class="text-xl font-semibold mb-4">Connect With Us</h3>
                            <div class="space-y-2 text-left">
                                <p>📧 info@djingga-bar.com</p>
                                <p>📱 @djingga_bar_code</p>
                                <p>💻 djingga-bar.com</p>
                                <p>🎯 Free WiFi: DjinggaCode2023</p>
                            </div>
                        </div>
                    </div>
                    <div class="mt-8">
                        <a href="/" class="inline-block bg-white bg-opacity-90 text-amber-600 font-semibold py-3 px-8 rounded-lg hover:bg-opacity-100 transition-all duration-200 shadow-sm">
                            Back to Home
                        </a>
                    </div>
                </div>
            </div>
        </section>
    </main>

    @include('layouts.footer')

</body>
</html>
