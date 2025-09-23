<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Djingga Bar & Code</title>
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
                <aside class="lg:w-1/4 w-full">
                    <div class="bg-white rounded-lg shadow-md p-6 sticky top-24">
                        <h2 class="text-xl font-bold mb-6 text-gray-800">Menu Categories</h2>
                        <ul class="space-y-3">
                            <li>
                                <button onclick="filterMenu('all')" class="category-btn w-full text-left px-4 py-3 rounded-lg transition-colors duration-200 bg-blue-500 text-white font-medium">
                                    All Menu
                                </button>
                            </li>
                            <li>
                                <button onclick="filterMenu('Coffee')" class="category-btn w-full text-left px-4 py-3 rounded-lg transition-colors duration-200 hover:bg-gray-100 text-gray-700 font-medium">
                                    Coffee
                                </button>
                            </li>
                            <li>
                                <button onclick="filterMenu('Drink')" class="category-btn w-full text-left px-4 py-3 rounded-lg transition-colors duration-200 hover:bg-gray-100 text-gray-700 font-medium">
                                    Drink
                                </button>
                            </li>
                            <li>
                                <button onclick="filterMenu('Local Food')" class="category-btn w-full text-left px-4 py-3 rounded-lg transition-colors duration-200 hover:bg-gray-100 text-gray-700 font-medium">
                                    Local Food
                                </button>
                            </li>
                            <li>
                                <button onclick="filterMenu('Western Food')" class="category-btn w-full text-left px-4 py-3 rounded-lg transition-colors duration-200 hover:bg-gray-100 text-gray-700 font-medium">
                                    Western Food
                                </button>
                            </li>
                            <li>
                                <button onclick="filterMenu('Steak')" class="category-btn w-full text-left px-4 py-3 rounded-lg transition-colors duration-200 hover:bg-gray-100 text-gray-700 font-medium">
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
                                        {{-- :link="'/menu/' . strtolower(str_replace(' ', '-', $menu->name))" //link to detail when cliked--}}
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
