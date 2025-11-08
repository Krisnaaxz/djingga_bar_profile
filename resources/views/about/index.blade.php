<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>About - Djingga Bar & Code</title>
    <link rel="icon" type="image/jpeg" href="{{ asset('images/djingga.jpg') }}">
    @vite('resources/css/app.css')
</head>
<body>
    @include('layouts/navbar')

    {{-- SECTION ABOUT --}}
    <section class="bg-white pt-8 my-28">
        <div class="container mx-auto px-8 xl:px-24 -mt-8 md:px-12">
            <div class="flex flex-col md:flex-row items-center gap-16   ">
                <div class="mb-6 md:mb-0">
                    <img src="../../images/icon_blck.png" alt="About Us" class="rounded-lg max-w-sm mx-auto max-h-60 sm:max-h-160 xl:max-h-full">
                </div>
                <div class="">
                    <div class="">
                        <h2 class="text-3xl font-bold mb-4 text-gray-800">About Djingga Bar & Code</h2>
                        <p class="text-gray-600 mb-4">Djingga Bar & Code is a unique blend of a cozy bar and a tech hub. We offer a wide range of beverages and a comfortable space for coding enthusiasts to work and collaborate.</p>
                        <p class="text-gray-600">Our mission is to create a community where technology meets relaxation. Whether you're here for a drink or to code, we have something for everyone.</p>
                    </div>
                    <div class="">
                        <img src="../../images/about_fade_up.jpg" alt="About Us" class="rounded-lg">
                    </div>
                </div>
            </div>
        </div>
    </section>
    {{-- SECTION ABOUT END --}}

    {{-- MAIN CONTENT --}}
    <main class="py-16 bg-gradient-to-b from-white to-gray-100">
        <!-- Our Story Section -->
        <section class="py-20 bg-gradient-to-b from-white to-gray-50">
            <div class="container mx-auto px-4 max-w-7xl">
                <div class="flex flex-col lg:flex-row items-center gap-16">
                    <!-- Left Side - Header -->
                    <div class="lg:w-1/2">
                        <div class="max-w-md">
                            <div class="flex items-center gap-3 text-emerald-600 mb-6">
                                <span class="inline-block w-12 h-0.5 bg-emerald-600"></span>
                                <span class="tracking-widest text-sm font-semibold uppercase">
                                    Our Story
                                </span>
                            </div>
                            <h2 class="text-5xl sm:text-6xl lg:text-7xl font-extrabold text-gray-900 leading-[1.1] mb-6">
                                Grind The<br> Essentials
                            </h2>
                            <div class="w-20 h-1 bg-gradient-to-r from-emerald-600 to-blue-600 rounded-full"></div>
                        </div>
                    </div>

                    <!-- Right Side - Content -->
                    <div class="lg:w-1/2">
                        <div class="prose prose-lg max-w-none">
                            <p class="text-gray-600 text-lg leading-relaxed mb-6">
                                Lorem ipsum, dolor sit amet consectetur adipisicing elit. Nulla beatae harum quos temporibus modi eos quidem officia sed maxime rerum quasi necessitatibus, illo eaque! Voluptas maxime aliquid reprehenderit laborum dolore?
                            </p>
                            <p class="text-gray-600 text-lg leading-relaxed">
                                Lorem ipsum dolor, sit amet consectetur adipisicing elit. Saepe, assumenda animi veritatis error esse cupiditate a aperiam in ab architecto accusamus dicta itaque, qui est accusantium illum odio dolor recusandae.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Product Section -->
        <section class="py-20 bg-gradient-to-b from-gray-50 to-white">
            <div class="container mx-auto px-4 max-w-7xl">
                <div class="flex flex-col lg:flex-row-reverse items-center gap-16">
                    <!-- Right Side - Header -->
                    <div class="lg:w-1/2">
                        <div class="max-w-md lg:ml-auto">
                            <div class="flex items-center gap-3 text-emerald-600 mb-6">
                                <span class="inline-block w-12 h-0.5 bg-emerald-600"></span>
                                <span class="tracking-widest text-sm font-semibold uppercase">
                                    About Our Product
                                </span>
                            </div>
                            <h2 class="text-5xl sm:text-6xl lg:text-7xl font-extrabold text-gray-900 leading-[1.1] mb-6">
                                Halal<br> Certified
                            </h2>
                            <div class="w-20 h-1 bg-gradient-to-r from-emerald-600 to-blue-600 rounded-full"></div>
                        </div>
                    </div>

                    <!-- Left Side - Content -->
                    <div class="lg:w-1/2">
                        <div class="prose prose-lg max-w-none">
                            <p class="text-gray-600 text-lg leading-relaxed mb-6">
                                Lorem ipsum, dolor sit amet consectetur adipisicing elit. Nulla beatae harum quos temporibus modi eos quidem officia sed maxime rerum quasi necessitatibus, illo eaque! Voluptas maxime aliquid reprehenderit laborum dolore?
                            </p>
                            <p class="text-gray-600 text-lg leading-relaxed">
                                Lorem ipsum dolor, sit amet consectetur adipisicing elit. Saepe, assumenda animi veritatis error esse cupiditate a aperiam in ab architecto accusamus dicta itaque, qui est accusantium illum odio dolor recusandae.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- What Makes Us Special Section -->
        <section class="py-20 bg-gradient-to-b from-white to-gray-100">
            <div class="container mx-auto px-4 max-w-7xl">
                <!-- Section Header -->
                <div class="text-center mb-16">
                    <h2 class="text-4xl md:text-5xl font-bold text-gray-900 mb-4">What Makes Us Special ?</h2>
                    <p class="text-xl text-gray-600 max-w-2xl mx-auto">
                        More than just a cafe - we're designed for the digital age.
                    </p>
                </div>

                <!-- Features Grid -->
                <div class="grid md:grid-cols-3 gap-8">
                    <!-- Feature 1 -->
                    <div class="bg-white rounded-2xl p-8 shadow-sm hover:shadow-xl transition-all duration-300 transform hover:-translate-y-2 border border-gray-100">
                        <div class="w-16 h-16 bg-gradient-to-br from-gray-400 to-gray-800 rounded-2xl flex items-center justify-center mb-6 shadow-lg">
                            <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.684 13.342C8.886 12.938 9 12.482 9 12c0-.482-.114-.938-.316-1.342m0 2.684a3 3 0 110-2.684m0 2.684l6.632 3.316m-6.632-6l6.632-3.316m0 0a3 3 0 105.367-2.684 3 3 0 00-5.367 2.684zm0 9.316a3 3 0 105.367 2.684 3 3 0 00-5.367-2.684z"></path>
                            </svg>
                        </div>
                        <h3 class="text-xl font-bold text-gray-900 mb-3">Tech-Friendly Space</h3>
                        <p class="text-gray-600 leading-relaxed">
                            High-speed WiFi, power outlets at every table, and comfortable seating designed for productive work sessions.
                        </p>
                    </div>

                    <!-- Feature 2 -->
                    <div class="bg-white rounded-2xl p-8 shadow-sm hover:shadow-xl transition-all duration-300 transform hover:-translate-y-2 border border-gray-100">
                        <div class="w-16 h-16 bg-gradient-to-br from-gray-400 to-gray-800 rounded-2xl flex items-center justify-center mb-6 shadow-lg">
                            <svg class="w-8 h-8 text-white" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M2,21H20V19H2M20,8H18V5H20M20,3H4V13A4,4 0 0,0 8,17H14A4,4 0 0,0 18,13V10H20A2,2 0 0,0 22,8V5C22,3.89 21.1,3 20,3Z"/>
                            </svg>
                        </div>
                        <h3 class="text-xl font-bold text-gray-900 mb-3">Quality Coffee</h3>
                        <p class="text-gray-600 leading-relaxed">
                            Premium coffee beans, expertly crafted beverages, and fresh food to keep you energized throughout the day.
                        </p>
                    </div>

                    <!-- Feature 3 -->
                    <div class="bg-white rounded-2xl p-8 shadow-sm hover:shadow-xl transition-all duration-300 transform hover:-translate-y-2 border border-gray-100">
                        <div class="w-16 h-16 bg-gradient-to-br from-gray-400 to-gray-800 rounded-2xl flex items-center justify-center mb-6 shadow-lg">
                            <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                            </svg>
                        </div>
                        <h3 class="text-xl font-bold text-gray-900 mb-3">Community Hub</h3>
                        <p class="text-gray-600 leading-relaxed">
                            Regular meetups, networking events, and a welcoming community of tech professionals and entrepreneurs.
                        </p>
                    </div>
                </div>
            </div>
        </section>
    </main>

    @include('layouts.footer')

</body>
</html>
