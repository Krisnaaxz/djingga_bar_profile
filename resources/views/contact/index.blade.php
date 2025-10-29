{{-- filepath: d:\SEMESTER 4\PKL\djingga_bar_profile\resources\views\contact\index.blade.php --}}
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <meta http-equiv="X-UA-Compatible" content="ie=edge">
        <title>Contact - Djingga Bar & Code</title>
        @vite('resources/css/app.css')
    </head>
    <body>
        @include('layouts/navbar')
        <section>
            <div class="min-h-screen bg-gray-50 mt-24">
                <!-- Contact Information Section -->
                <section class="py-12s">
                    <div class="container mx-auto px-16">
                        <!-- Section Header -->
                        <div class="text-center mb-16">
                            <h2 class="text-3xl font-bold text-gray-800 mb-4">Get In Touch</h2>
                            <p class="text-gray-600 text-lg max-w-2xl mx-auto">
                                Visit us at Djingga Bar & Code, where technology meets relaxation. We're here to serve you!
                            </p>
                        </div>

                        <!-- Contact Information Grid -->
                        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                            <!-- Contact Information -->
                            <div class="bg-white rounded-xl shadow-lg p-8 max-w-md mx-auto lg:mx-0">
                                <div class="flex items-center mb-6">
                                    <div class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center mr-4">
                                        <svg class="w-6 h-6 text-blue-600" fill="currentColor" viewBox="0 0 24 24">
                                            <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-2 15l-5-5 1.41-1.41L10 14.17l7.59-7.59L19 8l-9 9z"/>
                                        </svg>
                                    </div>
                                    <h3 class="text-2xl font-bold text-gray-800">Contact Information</h3>
                                </div>

                                <!-- Contact Details -->
                                <div class="space-y-6">
                                    <!-- Address -->
                                    <div class="flex items-start space-x-4">
                                        <div class="w-10 h-10 bg-blue-50 rounded-lg flex items-center justify-center mt-1">
                                            <svg class="w-5 h-5 text-blue-600" fill="currentColor" viewBox="0 0 24 24">
                                                <path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7zm0 9.5c-1.38 0-2.5-1.12-2.5-2.5s1.12-2.5 2.5-2.5 2.5 1.12 2.5 2.5-1.12 2.5-2.5 2.5z"/>
                                            </svg>
                                        </div>
                                        <div>
                                            <h4 class="font-semibold text-gray-800 mb-1">Address</h4>
                                            <p class="text-gray-600">
                                                Jl. Teknologi Raya No. 123<br>
                                                Jakarta Selatan 12345<br>
                                                Indonesia
                                            </p>
                                        </div>
                                    </div>

                                    <!-- Phone -->
                                    <div class="flex items-start space-x-4">
                                        <div class="w-10 h-10 bg-green-50 rounded-lg flex items-center justify-center mt-1">
                                            <svg class="w-5 h-5 text-green-600" fill="currentColor" viewBox="0 0 24 24">
                                                <path d="M6.62 10.79c1.44 2.83 3.76 5.14 6.59 6.59l2.2-2.2c.27-.27.67-.36 1.02-.24 1.12.37 2.33.57 3.57.57.55 0 1 .45 1 1V20c0 .55-.45 1-1 1-9.39 0-17-7.61-17-17 0-.55.45-1 1-1h3.5c.55 0 1 .45 1 1 0 1.25.2 2.45.57 3.57.11.35.03.74-.25 1.02l-2.2 2.2z"/>
                                            </svg>
                                        </div>
                                        <div>
                                            <h4 class="font-semibold text-gray-800 mb-1">Phone Numbers</h4>
                                            <div class="space-y-1">
                                                <p class="text-gray-600">
                                                    <a href="tel:+6281234567890" class="hover:text-green-600 transition-colors">
                                                        +62 812-3456-7890
                                                    </a>
                                                </p>
                                                <p class="text-gray-600">
                                                    <a href="tel:+622112345678" class="hover:text-green-600 transition-colors">
                                                        (021) 1234-5678
                                                    </a>
                                                </p>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Email -->
                                    <div class="flex items-start space-x-4">
                                        <div class="w-10 h-10 bg-purple-50 rounded-lg flex items-center justify-center mt-1">
                                            <svg class="w-5 h-5 text-purple-600" fill="currentColor" viewBox="0 0 24 24">
                                                <path d="M20 4H4c-1.1 0-1.99.9-1.99 2L2 18c0 1.1.9 2 2 2h16c1.1 0 2-.9 2-2V6c0-1.1-.9-2-2-2zm0 4l-8 5-8-5V6l8 5 8-5v2z"/>
                                            </svg>
                                        </div>
                                        <div>
                                            <h4 class="font-semibold text-gray-800 mb-1">Email Addresses</h4>
                                            <div class="space-y-1">
                                                <p class="text-gray-600">
                                                    <a href="mailto:info@djinggabar.com" class="hover:text-purple-600 transition-colors">
                                                        info@djinggabar.com
                                                    </a>
                                                </p>
                                                <p class="text-gray-600">
                                                    <a href="mailto:reservation@djinggabar.com" class="hover:text-purple-600 transition-colors">
                                                        reservation@djinggabar.com
                                                    </a>
                                                </p>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- WhatsApp -->
                                    <div class="flex items-start space-x-4">
                                        <div class="w-10 h-10 bg-green-50 rounded-lg flex items-center justify-center mt-1">
                                            <svg class="w-5 h-5 text-green-600" fill="currentColor" viewBox="0 0 24 24">
                                                <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893A11.821 11.821 0 0020.885 3.488"/>
                                            </svg>
                                        </div>
                                        <div>
                                            <h4 class="font-semibold text-gray-800 mb-1">WhatsApp</h4>
                                            <p class="text-gray-600">
                                                <a href="https://wa.me/6281234567890?text=Hello%20Djingga%20Bar"
                                                   target="_blank"
                                                   class="hover:text-green-600 transition-colors">
                                                    +62 812-3456-7890
                                                </a>
                                            </p>
                                            <p class="text-sm text-gray-500">Quick response guaranteed</p>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Business Hours & Social Media -->
                            <div class="bg-white rounded-xl shadow-lg p-8 w-full">
                                <div class="container mx-auto px-4">
                                    <div class="text-center mb-12">
                                        <h2 class="text-3xl font-bold text-gray-800 mb-4">Find Us</h2>
                                        <p class="text-gray-600 text-lg">Located in the heart of Jakarta's tech district</p>
                                    </div>

                                    <!-- Google Maps Embed -->
                                    <div class="bg-gray-200 rounded-2xl overflow-hidden shadow-lg max-w-4xl mx-auto">
                                        <div class="aspect-w-16 aspect-h-9 h-96">
                                            <iframe
                                                src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3966.521260322283!2d106.8166!3d-6.2000000000000005!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e69f5390917b759%3A0x6b45e67356080477!2sJakarta%2C%20Indonesia!5e0!3m2!1sen!2sid!4v1635239234567!5m2!1sen!2sid"
                                                width="100%"
                                                height="100%"
                                                style="border:0;"
                                                allowfullscreen=""
                                                loading="lazy"
                                                referrerpolicy="no-referrer-when-downgrade"
                                                class="rounded-2xl">
                                            </iframe>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </section>
                <!-- FAQ Section -->
                <section class="py-16 bg-gray-50">
                    <div class="container mx-auto px-4">
                        <div class="text-center mb-12">
                            <h2 class="text-3xl font-bold text-gray-800 mb-4">Frequently Asked Questions</h2>
                            <p class="text-gray-600 text-lg">Quick answers to common questions</p>
                        </div>

                        <div class="max-w-3xl mx-auto space-y-4">
                            <div class="bg-white rounded-lg shadow-md">
                                <div class="p-6">
                                    <h3 class="text-lg font-semibold text-gray-800 mb-2">Do I need a reservation?</h3>
                                    <p class="text-gray-600">While walk-ins are welcome, we recommend making a reservation, especially during peak hours and weekends.</p>
                                </div>
                            </div>

                            <div class="bg-white rounded-lg shadow-md">
                                <div class="p-6">
                                    <h3 class="text-lg font-semibold text-gray-800 mb-2">Do you have WiFi?</h3>
                                    <p class="text-gray-600">Yes! We provide high-speed WiFi perfect for working, coding, or browsing. Password available upon request.</p>
                                </div>
                            </div>

                            <div class="bg-white rounded-lg shadow-md">
                                <div class="p-6">
                                    <h3 class="text-lg font-semibold text-gray-800 mb-2">Is parking available?</h3>
                                    <p class="text-gray-600">Yes, we have dedicated parking spaces for our customers. Street parking is also available nearby.</p>
                                </div>
                            </div>

                            <div class="bg-white rounded-lg shadow-md">
                                <div class="p-6">
                                    <h3 class="text-lg font-semibold text-gray-800 mb-2">Can I host events here?</h3>
                                    <p class="text-gray-600">Absolutely! We host tech meetups, coding sessions, and private events. Contact us to discuss your requirements.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </section>
            </div>
        </section>
        @include('layouts/footer')
    </body>
</html>
