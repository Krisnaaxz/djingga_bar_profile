{{-- NAVBAR --}}
<nav class="w-full fixed top-0 left-0 right-0 z-50 bg-gray-800 shadow-lg">
    <div class="mx-auto max-w-7xl px-2 lg:px-8 flex sm:justify-between gap-8">
        <div class="flex h-20 justify-between w-full">
            <!-- Mobile menu button -->
            <div class="flex justify-between sm:hidden">
                <button type="button"
                        id="mobile-menu-button"
                        class="relative inline-flex items-center justify-center rounded-md p-2 text-gray-400 hover:bg-gray-700 hover:text-white focus:outline-none focus:ring-2 focus:ring-inset focus:ring-white"
                        aria-controls="mobile-menu"
                        aria-expanded="false">
                    <span class="absolute -inset-0.5"></span>
                    <span class="sr-only">Open main menu</span>
                    <!-- Icon when menu is closed -->
                    <svg class="block h-6 w-6" id="menu-closed-icon" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" />
                    </svg>
                    <!-- Icon when menu is open -->
                    <svg class="hidden h-6 w-6" id="menu-open-icon" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>

            <!-- Logo and Desktop Menu Container -->
            <div class="flex flex-1 items-center justify-center pr-4">
                <!-- Logo -->
                <div class="flex flex-shrink-0 items-center">
                    <a href="{{ url('/') }}">
                        <img src="{{ asset('images/icon.png') }}" alt="Djingga Bar & Code" class="h-16 w-auto rounded-full hover:scale-105 transition-transform duration-200">
                    </a>
                </div>

                <!-- Desktop Menu -->
                <div class="hidden sm:ml-6 sm:block py-3">
                    <div class="flex space-x-4">
                        <a href="{{ url('/') }}"
                           class="nav-link @if(request()->is('/')) bg-gray-900 text-white @else text-gray-300 hover:bg-gray-700 hover:text-white @endif rounded-md px-3 py-2 text-sm font-medium transition-colors duration-200"
                           data-section="home">
                            Home
                        </a>
                        <a href="{{ url('/about') }}"
                           class="nav-link @if(request()->is('about')) bg-gray-900 text-white @else text-gray-300 hover:bg-gray-700 hover:text-white @endif rounded-md px-3 py-2 text-sm font-medium transition-colors duration-200"
                           data-section="about">
                            About
                        </a>
                        <a href="{{ route('menu.index') }}"
                           class="nav-link @if(request()->routeIs('menu.*')) bg-gray-900 text-white @else text-gray-300 hover:bg-gray-700 hover:text-white @endif rounded-md px-3 py-2 text-sm font-medium transition-colors duration-200"
                           data-section="menu">
                            Menu
                        </a>
                        <a href="{{ url('/contact') }}"
                           class="nav-link @if(request()->is('contact')) bg-gray-900 text-white @else text-gray-300 hover:bg-gray-700 hover:text-white @endif rounded-md px-3 py-2 text-sm font-medium transition-colors duration-200"
                           data-section="contact">
                            Contact
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Mobile menu -->
    <div class="sm:hidden hidden" id="mobile-menu">
        <div class="space-y-1 px-2 pb-3 pt-2 bg-gray-800">
            <a href="{{ url('/') }}"
               class="mobile-nav-link @if(request()->is('/')) bg-gray-900 text-white @else text-gray-300 hover:bg-gray-700 hover:text-white @endif block rounded-md px-3 py-2 text-base font-medium transition-colors duration-200"
               data-section="home">
                Home
            </a>
            <a href="{{ url('/about') }}"
               class="mobile-nav-link mobile-nav-link @if(request()->is('about')) bg-gray-900 text-white @else text-gray-300 hover:bg-gray-700 hover:text-white @endif block rounded-md px-3 py-2 text-base font-medium transition-colors duration-200"
               data-section="about">
                About
            </a>
            <a href="{{ route('menu.index') }}"
               class="mobile-nav-link @if(request()->routeIs('menu.*')) bg-gray-900 text-white @else text-gray-300 hover:bg-gray-700 hover:text-white @endif block rounded-md px-3 py-2 text-base font-medium transition-colors duration-200"
               data-section="menu">
                Menu
            </a>
            <a href="{{ url('/contact') }}#contact"
               class="mobile-nav-link mobile-nav-link @if(request()->is('contact')) bg-gray-900 text-white @else text-gray-300 hover:bg-gray-700 hover:text-white @endif block rounded-md px-3 py-2 text-base font-medium transition-colors duration-200"
               data-section="contact">
                Contact
            </a>
        </div>
    </div>
    <div></div>
</nav>

<!-- JavaScript untuk Mobile Menu Toggle, Smooth Scrolling, dan Active State -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    const mobileMenuButton = document.getElementById('mobile-menu-button');
    const mobileMenu = document.getElementById('mobile-menu');
    const menuClosedIcon = document.getElementById('menu-closed-icon');
    const menuOpenIcon = document.getElementById('menu-open-icon');

    function closeMobileMenu() {
        mobileMenu.classList.add('hidden');
        mobileMenuButton.setAttribute('aria-expanded', 'false');
        menuClosedIcon.classList.remove('hidden');
        menuClosedIcon.classList.add('block');
        menuOpenIcon.classList.add('hidden');
        menuOpenIcon.classList.remove('block');
    }

    // Mobile menu toggle
    mobileMenuButton.addEventListener('click', function() {
        const isExpanded = mobileMenuButton.getAttribute('aria-expanded') === 'true';
        mobileMenuButton.setAttribute('aria-expanded', !isExpanded);

        if (isExpanded) {
            closeMobileMenu();
        } else {
            mobileMenu.classList.remove('hidden');
            menuClosedIcon.classList.add('hidden');
            menuClosedIcon.classList.remove('block');
            menuOpenIcon.classList.remove('hidden');
            menuOpenIcon.classList.add('block');
        }
    });

    // Close mobile menu when clicking outside
    document.addEventListener('click', function(event) {
        const isClickInsideNav = mobileMenuButton.contains(event.target) || mobileMenu.contains(event.target);
        if (!isClickInsideNav && !mobileMenu.classList.contains('hidden')) {
            closeMobileMenu();
        }
    });

    // Close mobile menu when clicking a link
    const mobileMenuLinks = mobileMenu.querySelectorAll('a');
    mobileMenuLinks.forEach(link => {
        link.addEventListener('click', function() {
            closeMobileMenu();
        });
    });

    // Function to update active nav state
    function updateActiveNavState(activeSection) {
        // Reset all nav links
        document.querySelectorAll('.nav-link, .mobile-nav-link').forEach(link => {
            link.classList.remove('bg-gray-900', 'text-white');
            link.classList.add('text-gray-300');
        });

        // Set active nav link
        document.querySelectorAll(`[data-section="${activeSection}"]`).forEach(link => {
            link.classList.add('bg-gray-900', 'text-white');
            link.classList.remove('text-gray-300');
        });
    }

    // Smooth scrolling untuk anchor links
    const anchorLinks = document.querySelectorAll('a[href*="#"]');
    anchorLinks.forEach(link => {
        link.addEventListener('click', function(e) {
            const href = this.getAttribute('href');

            if (href.includes('#')) {
                const targetId = href.split('#')[1];

                // Jika di halaman yang sama atau mengarah ke home
                if (href.startsWith('#') || href.includes(window.location.origin) || href.startsWith('/')) {
                    e.preventDefault();
                    const targetElement = document.getElementById(targetId);

                    if (targetElement) {
                        // Update active state
                        updateActiveNavState(targetId);

                        // Smooth scroll
                        const navbarHeight = 80;
                        const targetPosition = targetElement.offsetTop - navbarHeight;

                        window.scrollTo({
                            top: targetPosition,
                            behavior: 'smooth'
                        });
                    }
                }
            }
        });
    });

    // Intersection Observer untuk auto-update active state saat scroll
    const sections = document.querySelectorAll('section[id]');
    const observerOptions = {
        rootMargin: '-100px 0px -50% 0px', // Adjust trigger point
        threshold: 0.1
    };

    const observer = new IntersectionObserver(function(entries) {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                updateActiveNavState(entry.target.id);
            }
        });
    }, observerOptions);

    // Observe all sections
    sections.forEach(section => {
        observer.observe(section);
    });

    // Handle scroll untuk home section (jika di top page)
    window.addEventListener('scroll', function() {
        if (window.scrollY < 100) {
            updateActiveNavState('home');
        }
    });
});
</script>
{{-- NAVBAR END --}}
