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
    {{-- NAVBAR --}}
    <nav class="fixed top-0 left-0 right-0 z-50 bg-gray-800">
        <div class="mx-auto max-w-7xl px-2 sm:px-6 lg:px-8 justify-center">
            <div class="relative flex h-20 items-center justify-center">
                <div class="absolute inset-y-0 left-0 flex items-center sm:hidden">
                    <!-- Mobile menu button-->
                    <button type="button" command="--toggle" commandfor="mobile-menu" class="relative inline-flex items-center justify-center rounded-md p-2 text-gray-400 hover:bg-white/5 hover:text-white focus:outline-2 focus:-outline-offset-1 focus:outline-indigo-500">
                        <span class="absolute -inset-0.5"></span>
                        <span class="sr-only">Open main menu</span>
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" data-slot="icon" aria-hidden="true" class="size-6 in-aria-expanded:hidden">
                            <path d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" stroke-linecap="round" stroke-linejoin="round" />
                        </svg>
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" data-slot="icon" aria-hidden="true" class="size-6 not-in-aria-expanded:hidden">
                            <path d="M6 18 18 6M6 6l12 12" stroke-linecap="round" stroke-linejoin="round" />
                        </svg>
                    </button>
                </div>
                <div class="flex flex-1 items-center justify-center sm:items-center sm:justify-center">
                    <div class="flex shrink-0 items-center">
                        <img src="../../images/icon.png" alt="Your Company" class="h-16 w-auto rounded-full" >
                    </div>
                    <div class="hidden sm:ml-6 sm:block">
                        <div class="flex space-x-4">
                            <!-- Current: "bg-gray-900 text-white", Default: "text-gray-300 hover:bg-white/5 hover:text-white" -->
                            <a href="#" aria-current="page" class="rounded-md bg-gray-900 px-3 py-2 text-sm font-medium text-white">Home</a>
                            <a href="#" class="rounded-md px-3 py-2 text-sm font-medium text-gray-300 hover:bg-white/5 hover:text-white">About</a>
                            <a href="#" class="rounded-md px-3 py-2 text-sm font-medium text-gray-300 hover:bg-white/5 hover:text-white">Menu</a>
                            <a href="#" class="rounded-md px-3 py-2 text-sm font-medium text-gray-300 hover:bg-white/5 hover:text-white">Gallery</a>
                            <a href="#" class="rounded-md px-3 py-2 text-sm font-medium text-gray-300 hover:bg-white/5 hover:text-white">Contact</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <el-disclosure id="mobile-menu" hidden class="block sm:hidden">
            <div class="space-y-1 px-2 pt-2 pb-3">
            <!-- Current: "bg-gray-900 text-white", Default: "text-gray-300 hover:bg-white/5 hover:text-white" -->
            <a href="#" aria-current="page" class="block rounded-md bg-gray- px-3 py-2 text-base font-medium text-white">Dashboard</a>
            <a href="#" class="block rounded-md px-3 py-2 text-base font-medium text-gray-300 hover:bg-white/5 hover:text-white">Team</a>
            <a href="#" class="block rounded-md px-3 py-2 text-base font-medium text-gray-300 hover:bg-white/5 hover:text-white">Projects</a>
            <a href="#" class="block rounded-md px-3 py-2 text-base font-medium text-gray-300 hover:bg-white/5 hover:text-white">Calendar</a>
            </div>
        </el-disclosure>
    </nav>
    {{-- NAVBAR END --}}

    <div class="pt-30"></div>
    {{-- SECTION ABOUT --}}
    <section class="bg-white py-8">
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
                <div class="bg-white rounded-lg shadow-md p-6 flex flex-col items-center">
                    <img src="../../images/coffee.png" alt="Coffee" class="w-auto h-30 object-cover mb-4">
                    <h3 class="text-xl font-semibold mb-2 text-gray-800">Coffee</h3>
                    <p class="text-gray-600">Freshly brewed coffee made from premium beans.</p>
                    <p class="text-gray-800 font-bold mt-2">$3.00</p>
                </div>
                <div class="bg-white rounded-lg shadow-md p-6 flex flex-col items-center">
                    <img src="../../images/carbonara.png" alt="Cocktails" class="w-auto h-30 object-cover mb-4">
                    <h3 class="text-xl font-semibold mb-2 text-gray-800">Carbonara</h3>
                    <p class="text-gray-600">Delicious carbonara with lasagna.</p>
                    <p class="text-gray-800 font-bold mt-2">$8.00</p>
                </div>
                <div class="bg-white rounded-lg shadow-md p-6 flex flex-col items-center">
                    <img src="../../images/burger.png" alt="Snacks" class="w-auto h-30 object-covermb-4">
                    <h3 class="text-xl font-semibold mb-2 text-gray-800">Burger</h3>
                    <p class="text-gray-600">Delicious snacks to complement your drinks.</p>
                    <p class="text-gray-800 font-bold mt-2">$5.00</p>
                </div>
            </div>
        </div>
    </section>
    {{-- SECTION MENU END --}}
</body>
</html>
