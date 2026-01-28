<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Portal Akademik')</title>
    
    <!-- Vite Assets -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    @yield('styles')
</head>
<body class="bg-gray-50 min-h-screen flex flex-col bg-[radial-gradient(circle_at_top_right,_var(--tw-gradient-stops))] from-emerald-50 via-gray-50 to-emerald-100/30">
    <!-- Navbar -->
    <nav class="bg-gradient-to-r from-emerald-700 to-emerald-800 shadow-lg sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">
                <div class="flex items-center">
                    <a href="/" class="text-white text-2xl font-bold hover:text-blue-100 transition-colors">
                        🎓 Portal Akademik
                    </a>
                </div>
                
                <div class="hidden md:flex space-x-6">
                    <a href="/" class="text-white hover:text-blue-100 transition-colors px-3 py-2 rounded-md text-sm font-medium">
                        Beranda
                    </a>
                    <a href="{{ route('courses.index') }}" class="text-white hover:text-emerald-100 transition-colors px-3 py-2 rounded-md text-sm font-medium">
                        Mata Kuliah
                    </a>
                </div>
                
                <!-- Mobile menu button -->
                <div class="md:hidden">
                    <button id="mobile-menu-btn" class="text-white hover:text-emerald-100 focus:outline-none">
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        </svg>
                    </button>
                </div>
            </div>
        </div>
        
        <!-- Mobile menu -->
        <div id="mobile-menu" class="hidden md:hidden bg-emerald-800">
            <div class="px-2 pt-2 pb-3 space-y-1">
                <a href="/" class="text-white hover:bg-blue-600 block px-3 py-2 rounded-md text-base font-medium">
                    Beranda
                </a>
                <a href="{{ route('courses.index') }}" class="text-white hover:bg-emerald-700 block px-3 py-2 rounded-md text-base font-medium">
                    Mata Kuliah
                </a>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="py-8 flex-grow">
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-gray-800 text-white mt-auto">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-4">
            <div class="text-center">
                <p class="text-gray-300">&copy; {{ date('Y') }} Han. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <script>
        // Mobile menu toggle
        const mobileMenuBtn = document.getElementById('mobile-menu-btn');
        const mobileMenu = document.getElementById('mobile-menu');
        
        mobileMenuBtn.addEventListener('click', () => {
            mobileMenu.classList.toggle('hidden');
        });
    </script>
    
    @yield('scripts')
</body>
</html>
