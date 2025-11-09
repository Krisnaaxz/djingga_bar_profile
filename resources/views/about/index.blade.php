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
                        <p class="text-gray-600 mb-4">Djingga Bar & Code adalah perpaduan unik antara cafe yang nyaman dan tech hub. Kami menawarkan berbagai pilihan minuman dan makanan halal, serta ruang yang nyaman untuk para developer dan entrepreneur bekerja dan berkolaborasi.</p>
                        <p class="text-gray-600">Misi kami adalah menciptakan komunitas di mana teknologi bertemu dengan kenyamanan. Baik Anda datang untuk menikmati kopi maupun coding, kami memiliki sesuatu untuk semua orang.</p>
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
                                Djingga Bar & Code lahir dari visi untuk menciptakan ruang yang memadukan kenyamanan cafe dengan produktivitas workspace. Kami percaya bahwa coding dan kreativitas bisa berkembang lebih baik dalam suasana yang santai namun tetap profesional.
                            </p>
                            <p class="text-gray-600 text-lg leading-relaxed">
                                Dari secangkir kopi hingga segelas minuman segar, setiap menu kami dirancang untuk menemani perjalanan coding Anda. Kami bukan hanya tempat nongkrong, tapi komunitas yang mendukung pertumbuhan developer, freelancer, dan entrepreneur digital.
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
                                Semua produk kami telah tersertifikasi halal, memberikan ketenangan pikiran untuk Anda yang memperhatikan aspek halal dalam konsumsi. Kami berkomitmen untuk menyajikan menu berkualitas dengan standar halal yang terjamin.
                            </p>
                            <p class="text-gray-600 text-lg leading-relaxed">
                                Dari bahan baku pilihan hingga proses penyajian, setiap detail kami perhatikan untuk memastikan kualitas dan kehalalannya. Nikmati pengalaman kuliner yang tidak hanya lezat, tapi juga sesuai dengan prinsip Anda.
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
                    <h2 class="text-4xl md:text-5xl font-bold text-gray-900 mb-4">Apa yang Membuat Kami Special ?</h2>
                    <p class="text-xl text-gray-600 max-w-2xl mx-auto">
                        Lebih dari sekadar cafe - kami dirancang untuk era digital dengan sentuhan kehangatan komunitas.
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
                            WiFi berkecepatan tinggi, colokan listrik di setiap meja, dan tempat duduk nyaman yang dirancang khusus untuk sesi kerja produktif Anda. Coding marathon? Kami siap!
                        </p>
                    </div>

                    <!-- Feature 2 -->
                    <div class="bg-white rounded-2xl p-8 shadow-sm hover:shadow-xl transition-all duration-300 transform hover:-translate-y-2 border border-gray-100">
                        <div class="w-16 h-16 bg-gradient-to-br from-gray-400 to-gray-800 rounded-2xl flex items-center justify-center mb-6 shadow-lg">
                            <svg class="w-8 h-8 text-white" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M2,21H20V19H2M20,8H18V5H20M20,3H4V13A4,4 0 0,0 8,17H14A4,4 0 0,0 18,13V10H20A2,2 0 0,0 22,8V5C22,3.89 21.1,3 20,3Z"/>
                            </svg>
                        </div>
                        <h3 class="text-xl font-bold text-gray-900 mb-3">Quality Coffee & Food</h3>
                        <p class="text-gray-600 leading-relaxed">
                            Biji kopi premium, minuman yang dibuat dengan keahlian barista profesional, dan makanan segar untuk menjaga energi Anda sepanjang hari. Semua halal dan berkualitas.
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
                            Meetup rutin, networking events, dan komunitas yang ramah dari para profesional teknologi dan entrepreneur. Temukan kolaborator, partner, atau teman diskusi proyek Anda di sini.
                        </p>
                    </div>
                </div>
            </div>
        </section>
    </main>

    @include('layouts.footer')

</body>
</html>
