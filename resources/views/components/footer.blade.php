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
                    <li><a href="{{route('landing')}}#features" class="hover:text-white">Features</a></li>
                    <li><a href="{{route('landing')}}#how-it-works" class="hover:text-white">How It Works</a></li>
                    <li class="flex items-center">
                        <span class="hover:text-white">Desktop App</span>
                        <span class="ml-2 bg-blue-600 text-white text-xs px-2 py-1 rounded-full">Coming Soon</span>
                    </li>
                </ul>
            </div>

            <div>
                <h4 class="text-lg font-semibold mb-4">Developers</h4>
                <ul class="space-y-2 text-gray-400">
                    <li>
                        <a href="https://logarc.khanaldipesh.com.np/docs" target="_blank" rel="noopener noreferrer"
                           class="hover:text-white flex items-center gap-2">
                            API Documentation
                            <!-- External link icon -->
                            <svg xmlns="http://www.w3.org/2000/svg"
                                 class="w-4 h-4"
                                 fill="none"
                                 viewBox="0 0 24 24"
                                 stroke="currentColor"
                                 stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                      d="M13.5 6H18a2 2 0 012 2v9a2 2 0 01-2 2h-9a2 2 0 01-2-2v-4.5M15 9l-9.5 9.5M15 9h-4.5M15 9v4.5" />
                            </svg>
                        </a>
                    </li>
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
