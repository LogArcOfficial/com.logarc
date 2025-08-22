<nav class="bg-white shadow-sm border-b">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center h-16">
            <div class="flex items-center">
                <a href="{{ route('landing') }}" class="text-2xl font-bold text-blue-600 hover:text-blue-800 transition-colors">
                    <i class="fas fa-terminal mr-2"></i>LogArc
                </a>
            </div>

            <!-- Desktop Navigation -->
            <div class="hidden md:block">
                <div class="ml-10 flex items-baseline space-x-4">
                    <a href="{{route('landing')}}#features"
                       class="text-gray-700 hover:text-blue-600 px-3 py-2 rounded-md text-sm font-medium">Features</a>
                    <a href="{{route('landing')}}#how-it-works"
                       class="text-gray-700 hover:text-blue-600 px-3 py-2 rounded-md text-sm font-medium">How It
                        Works</a>
                    <a href="{{route('about')}}" class="text-gray-700 hover:text-blue-600 px-3 py-2 rounded-md text-sm font-medium">About</a>
                    <a href="{{route('contact')}}"
                       class="text-gray-700 hover:text-blue-600 px-3 py-2 rounded-md text-sm font-medium">Contact</a>
                    <a href="/app"
                       class="bg-blue-600 text-white px-4 py-2 rounded-md text-sm font-medium hover:bg-blue-800 transition-colors">
                        @auth
                            <i class="fas fa-tachometer-alt mr-2"></i>Dashboard
                        @else
                            Login
                        @endauth
                    </a>
                </div>
            </div>

            <!-- Mobile menu button -->
            <div class="md:hidden">
                <button type="button" class="text-gray-700 hover:text-blue-600 focus:outline-none focus:text-blue-600" onclick="toggleMobileMenu()">
                    <i class="fas fa-bars text-xl" id="mobile-menu-icon"></i>
                </button>
            </div>
        </div>

        <!-- Mobile Navigation -->
        <div class="md:hidden hidden" id="mobile-menu">
            <div class="px-2 pt-2 pb-3 space-y-1 bg-white border-t border-gray-200">
                <a href="{{route('landing')}}#features" class="block px-3 py-2 text-gray-700 hover:text-blue-600 hover:bg-gray-50 rounded-md text-sm font-medium">Features</a>
                <a href="{{route('landing')}}#how-it-works" class="block px-3 py-2 text-gray-700 hover:text-blue-600 hover:bg-gray-50 rounded-md text-sm font-medium">How It Works</a>
                <a href="{{route('about')}}" class="block px-3 py-2 text-gray-700 hover:text-blue-600 hover:bg-gray-50 rounded-md text-sm font-medium">About</a>
                <a href="{{route('contact')}}" class="block px-3 py-2 text-gray-700 hover:text-blue-600 hover:bg-gray-50 rounded-md text-sm font-medium">Contact</a>
                <a href="/app" class="block px-3 py-2 bg-blue-600 text-white rounded-md text-sm font-medium hover:bg-blue-800 transition-colors">
                    @auth
                        <i class="fas fa-tachometer-alt mr-2"></i>Dashboard
                    @else
                        Login
                    @endauth
                </a>
            </div>
        </div>
    </div>
</nav>
