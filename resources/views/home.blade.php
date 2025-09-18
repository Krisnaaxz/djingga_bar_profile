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
    <section class="bg-white py-8">
        <div class="container mx-auto px-4">
            <h2 class="text-3xl font-bold mb-6 text-center text-gray-800">What Our Customers Say</h2>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div class="bg-white rounded-lg shadow-md p-6">
                    <p class="text-gray-600 mb-4">"Great atmosphere and friendly staff. The perfect place to unwind after a long day of coding."</p>
                    <div class="flex items-center">
                        <img src="../../images/user1.jpg" alt="Customer 1" class="w-12 h-12 rounded-full mr-4">
                        <div>
                            <p class="text-gray-800 font-bold">Alice Johnson</p>
                            <p class="text-gray-600 text-sm">Software Developer</p>
                        </div>
                    </div>
                </div>
                <div class="bg-white rounded-lg shadow-md p-6">
                    <p class="text-gray-600 mb-4">"The coffee is top-notch, and the coding environment is inspiring. Highly recommend!"</p>
                    <div class="flex items-center">
                        <img src="../../images/user2.jpg" alt="Customer 2" class="w-12 h-12 rounded-full mr-4">
                        <div>
                            <p class="text-gray-800 font-bold">Bob Smith</p>
                            <p class="text-gray-600 text-sm">Web Designer</p>
                        </div>
                    </div>
                </div>
                <div class="bg-white rounded-lg shadow-md p-6">
                    <p class="text-gray-600 mb-4">"A unique blend of a bar and a tech hub. Perfect for networking with fellow developers."</p>
                    <div class="flex items-center">
                        <img src="../../images/user3.jpg" alt="Customer 3" class="w-12 h-12 rounded-full mr-4">
                        <div>
                            <p class="text-gray-800 font-bold">Charlie Davis</p>
                            <p class="text-gray-600 text-sm">Entrepreneur</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- TESTIMONI END --}}
</body>
</html>
