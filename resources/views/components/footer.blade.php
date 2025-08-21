<!-- Footer -->
<footer class="bg-gray-900 text-white py-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid md:grid-cols-4 gap-8">
            <div>
                <h3 class="text-xl font-bold text-blue-600 mb-4">
                    <i class="fas fa-terminal mr-2"></i>LogArc
                </h3>
                <p class="text-gray-400">
                    Centralized logging and monitoring platform for modern applications.
                </p>
            </div>

            <div>
                <h4 class="text-lg font-semibold mb-4">Product</h4>
                <ul class="space-y-2 text-gray-400">
                    <li><a href="#features" class="hover:text-white">Features</a></li>
                    <li><a href="#how-it-works" class="hover:text-white">How It Works</a></li>
                    <li class="flex items-center">
                        <span class="hover:text-white">Desktop App</span>
                        <span class="ml-2 bg-blue-600 text-white text-xs px-2 py-1 rounded-full">Coming Soon</span>
                    </li>
                </ul>
            </div>

            <div>
                <h4 class="text-lg font-semibold mb-4">Developers</h4>
                <ul class="space-y-2 text-gray-400">
                    <li><a href="/docs" class="hover:text-white">API Documentation</a></li>
                </ul>
            </div>

            <div>
                <h4 class="text-lg font-semibold mb-4">Company</h4>
                <ul class="space-y-2 text-gray-400">
                    <li><a href="{{route('about')}}" class="hover:text-white">About</a></li>
                    <li><a href="{{route('contact')}}" class="hover:text-white">Contact</a></li>
                    <li><a href="{{route('sponsors')}}" class="hover:text-white">Our Sponsors</a></li>
                    <li><a href="{{route('sponsor')}}" class="hover:text-white">Become a Sponsor</a></li>
                </ul>
            </div>
        </div>

        <div class="border-t border-gray-800 mt-8 pt-8 text-center text-gray-400">
            <p>&copy; {{now()->year}} LogArc. All rights reserved.</p>
        </div>
    </div>
</footer>
