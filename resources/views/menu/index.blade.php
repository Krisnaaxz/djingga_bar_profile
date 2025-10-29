<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Menu - Djingga Bar & Code</title>
    <link rel="icon" type="image/jpeg" href="{{ asset('images/djingga.jpg') }}">
    @vite('resources/css/app.css')
</head>
<body>
    @include('layouts/navbar')

    {{-- MAIN --}}
    <main class="pt-30">
        <div class="container mx-auto px-4 py-8">
            <h1 class="text-4xl font-bold mb-8 text-center text-gray-800">Our Menu</h1>

            <div class="flex flex-col lg:flex-row gap-8">
                <!-- Sidebar Kategori -->
                <aside class="lg:w-64 w-full flex-shrink-0">
                    <div class="bg-white rounded-lg shadow-md p-4 sticky top-24">
                        <h2 class="text-lg font-bold mb-4 text-gray-800 border-b pb-3">Categories</h2>
                        <ul class="space-y-2">
                            <li>
                                <button onclick="filterMenu('all')" class="category-btn w-full text-left px-3 py-2 rounded-md transition-all duration-200 bg-blue-500 text-white text-sm font-medium hover:bg-blue-600">
                                    <svg class="w-4 h-4 inline-block mr-2" fill="currentColor" viewBox="0 0 24 24">
                                        <path d="M3 13h8V3H3v10zm0 8h8v-6H3v6zm10 0h8V11h-8v10zm0-18v6h8V3h-8z"/>
                                    </svg>
                                    All Menu
                                </button>
                            </li>
                            <li>
                                <button onclick="filterMenu('Coffee')" class="category-btn w-full text-left px-3 py-2 rounded-md transition-all duration-200 hover:bg-gray-100 text-gray-700 text-sm font-medium">
                                    <svg class="w-4 h-4 inline-block mr-2" fill="currentColor" viewBox="0 0 24 24">
                                        <path d="M2,21H20V19H2M20,8H18V5H20M20,3H4V13A4,4 0 0,0 8,17H14A4,4 0 0,0 18,13V10H20A2,2 0 0,0 22,8V5C22,3.89 21.1,3 20,3Z"/>
                                    </svg>
                                    Coffee
                                </button>
                            </li>
                            <li>
                                <button onclick="filterMenu('Drink')" class="category-btn w-full text-left px-3 py-2 rounded-md transition-all duration-200 hover:bg-gray-100 text-gray-700 text-sm font-medium">
                                    <svg class="w-4 h-4 inline-block mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 8h12M6 8l2 13h8l2-13M6 8V5a2 2 0 012-2h8a2 2 0 012 2v3"/>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 3l2 5"/>
                                    </svg>
                                    Drink
                                </button>
                            </li>
                            <li>
                                <button onclick="filterMenu('Local Food')" class="category-btn w-full text-left px-3 py-2 rounded-md transition-all duration-200 hover:bg-gray-100 text-gray-700 text-sm font-medium">
                                    <svg class="w-4 h-4 inline-block mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 12h14M5 12c0 3.866 3.134 7 7 7s7-3.134 7-7M5 12C5 8.134 8.134 5 12 5s7 3.134 7 7"/>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5v3m6-3v3"/>
                                    </svg>
                                    Local Food
                                </button>
                            </li>
                            <li>
                                <button onclick="filterMenu('Western Food')" class="category-btn w-full text-left px-3 py-2 rounded-md transition-all duration-200 hover:bg-gray-100 text-gray-700 text-sm font-medium">
                                    <svg class="w-4 h-4 inline-block mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 11h18M3 11c0-2.21 3.582-4 8-4s8 1.79 8 4M3 11v2c0 .55.45 1 1 1h16c.55 0 1-.45 1-1v-2"/>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 14v3c0 1.1.9 2 2 2h12c1.1 0 2-.9 2-2v-3"/>
                                    </svg>
                                    Western Food
                                </button>
                            </li>
                            <li>
                                <button onclick="filterMenu('Steak')" class="category-btn w-full text-left px-3 py-2 rounded-md transition-all duration-200 hover:bg-gray-100 text-gray-700 text-sm font-medium">
                                    <svg class="w-4 h-4 inline-block mr-2" fill="currentColor" viewBox="0 0 24 24">
                                        <path d="M11,9H9V2H7V9H5V2H3V9C3,11.12 4.66,12.84 6.75,12.97V22H9.25V12.97C11.34,12.84 13,11.12 13,9V2H11V9M16,6V14H18.5V22H21V2C18.24,2 16,4.24 16,6Z"/>
                                    </svg>
                                    Steak
                                </button>
                            </li>
                        </ul>
                    </div>
                </aside>

                <!-- Menu Grid -->
                <div class="flex-1">
                    <div class="bg-white rounded-lg shadow-md p-6 h-full">
                        <div id="menu-container" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                            @foreach ($menus as $menu)
                                <div class="menu-item" data-category="{{ $menu->category}}">
                                    <x-card-smenu
                                        :image="asset('storage/' . $menu->image)"
                                        :title="$menu->name"
                                        :description="$menu->description"
                                        :price="'Rp ' . number_format($menu->price, 0, ',', '.')"
                                    />
                                </div>
                            @endforeach
                        </div>

                        <!-- No results message -->
                        <div id="no-results" class="hidden text-center py-12">
                            <div class="text-gray-400">
                                <!-- Icon Shopping Cart Kosong -->
                                <svg class="w-16 h-16 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <circle cx="12" cy="12" r="10" stroke-width="2"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h8"/>
                                </svg>
                                <h3 class="text-xl font-semibold text-gray-700 mb-2">No Menu Found</h3>
                                <p class="text-gray-500 leading-relaxed">
                                    Sorry, we couldn't find any menu items in this category.<br>
                                    Please try selecting a different category.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>
    {{-- END MAIN --}}

    @include('layouts.footer')

    <script>
        function filterMenu(category) {
            const menuItems = document.querySelectorAll('.menu-item');
            const categoryBtns = document.querySelectorAll('.category-btn');
            const noResults = document.getElementById('no-results');
            let visibleCount = 0;

            // Reset button styles
            categoryBtns.forEach(btn => {
                btn.classList.remove('bg-blue-500', 'text-white');
                btn.classList.add('hover:bg-gray-100', 'text-gray-700');
            });

            // Highlight active button
            event.target.classList.add('bg-blue-500', 'text-white');
            event.target.classList.remove('hover:bg-gray-100', 'text-gray-700');

            // Filter menu items
            menuItems.forEach(item => {
                const itemCategory = item.getAttribute('data-category');

                if (category === 'all' || itemCategory === category) {
                    item.style.display = 'block';
                    visibleCount++;
                } else {
                    item.style.display = 'none';
                }
            });

            // Show/hide no results message
            if (visibleCount === 0) {
                noResults.classList.remove('hidden');
            } else {
                noResults.classList.add('hidden');
            }
        }

        // Smooth scroll for mobile category navigation
        document.addEventListener('DOMContentLoaded', function() {
            const categoryBtns = document.querySelectorAll('.category-btn');
            categoryBtns.forEach(btn => {
                btn.addEventListener('click', function() {
                    // Scroll to top of menu section on mobile
                    if (window.innerWidth < 1024) {
                        document.getElementById('menu-container').scrollIntoView({
                            behavior: 'smooth',
                            block: 'start'
                        });
                    }
                });
            });
        });
    </script>
</body>
</html>
