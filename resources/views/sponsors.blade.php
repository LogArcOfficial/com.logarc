@extends('layout.app')
@section('content')
    <!-- Hero Section -->
    <section class="bg-gradient-to-br from-blue-600 to-blue-800 text-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-24">
            <div class="text-center">
                <h1 class="text-4xl md:text-6xl font-bold mb-6">
                    Our Amazing Sponsors
                </h1>
                <p class="text-xl md:text-2xl mb-8 text-blue-100 max-w-3xl mx-auto">
                    These incredible companies help keep LogArc free forever for all developers. Join them in supporting our mission.
                </p>
                <div class="flex flex-col sm:flex-row gap-4 justify-center">
                    <a href="/sponsor" class="bg-white text-blue-600 px-8 py-4 rounded-md text-lg font-semibold hover:bg-gray-100 transition-colors">
                        Become a Sponsor
                    </a>
                    <a href="/about" class="border-2 border-white text-white px-8 py-4 rounded-md text-lg font-semibold hover:bg-white hover:text-blue-600 transition-colors">
                        Learn About Us
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- Sponsorship Tiers Info -->
    <section class="py-16 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-12">
                <h2 class="text-3xl font-bold text-gray-900 mb-4">Sponsorship Tiers</h2>
                <p class="text-lg text-gray-600 max-w-2xl mx-auto">
                    Different levels of support with varying benefits and recognition
                </p>
            </div>

            <div class="grid md:grid-cols-3 gap-6">
                <div class="text-center p-6 bg-gray-50 rounded-lg">
                    <div class="w-16 h-16 bg-green-500 rounded-lg flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-leaf text-2xl text-white"></i>
                    </div>
                    <h3 class="text-lg font-semibold text-gray-900 mb-2">Community Supporter</h3>
                    <p class="text-sm text-gray-600">$100/month</p>
                </div>

                <div class="text-center p-6 bg-gray-50 rounded-lg">
                    <div class="w-16 h-16 bg-blue-500 rounded-lg flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-star text-2xl text-white"></i>
                    </div>
                    <h3 class="text-lg font-semibold text-gray-900 mb-2">Featured Sponsor</h3>
                    <p class="text-sm text-gray-600">$500/month</p>
                </div>

                <div class="text-center p-6 bg-gray-50 rounded-lg">
                    <div class="w-16 h-16 bg-purple-500 rounded-lg flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-crown text-2xl text-white"></i>
                    </div>
                    <h3 class="text-lg font-semibold text-gray-900 mb-2">Premium Partner</h3>
                    <p class="text-sm text-gray-600">$1,000/month</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Premium Partners Section -->
    <section class="py-20 bg-gray-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mb-4">
                    Premium Partners
                </h2>
                <p class="text-xl text-gray-600 max-w-2xl mx-auto">
                    Our highest tier sponsors with maximum visibility and benefits
                </p>
            </div>

            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
                <!-- DigitalOcean -->
                <a href="https://www.digitalocean.com"
                   target="_blank"
                   rel="noopener noreferrer"
                   class="block">
                    <div class="bg-white p-8 rounded-xl shadow-sm border-2 border-purple-200 text-center hover:shadow-lg transition-shadow hover:border-purple-400 cursor-pointer relative">
                        <!-- Tier Badge -->
                        <div class="absolute -top-3 left-1/2 transform -translate-x-1/2">
                            <span class="bg-purple-500 text-white px-3 py-1 rounded-full text-xs font-semibold shadow-lg">
                                Premium Partner
                            </span>
                        </div>

                        <div class="w-24 h-24 bg-blue-50 rounded-lg flex items-center justify-center mx-auto mb-6 p-4">
                            <img src="https://upload.wikimedia.org/wikipedia/commons/thumb/f/ff/DigitalOcean_logo.svg/1200px-DigitalOcean_logo.svg.png"
                                 alt="DigitalOcean Logo"
                                 class="w-full h-full object-contain">
                        </div>
                        <h3 class="text-xl font-semibold text-gray-900 mb-4">DigitalOcean</h3>
                        <p class="text-gray-600">
                            Cloud infrastructure provider helping developers deploy and scale applications
                        </p>
                    </div>
                </a>

                <!-- GitHub -->
                <a href="https://github.com"
                   target="_blank"
                   rel="noopener noreferrer"
                   class="block">
                    <div class="bg-white p-8 rounded-xl shadow-sm border-2 border-purple-200 text-center hover:shadow-lg transition-shadow hover:border-purple-400 cursor-pointer relative">
                        <!-- Tier Badge -->
                        <div class="absolute -top-3 left-1/2 transform -translate-x-1/2">
                            <span class="bg-purple-500 text-white px-3 py-1 rounded-full text-xs font-semibold shadow-lg">
                                Premium Partner
                            </span>
                        </div>

                        <div class="w-24 h-24 bg-gray-50 rounded-lg flex items-center justify-center mx-auto mb-6 p-4">
                            <img src="https://github.githubassets.com/images/modules/logos_page/GitHub-Mark.png"
                                 alt="GitHub Logo"
                                 class="w-full h-full object-contain">
                        </div>
                        <h3 class="text-xl font-semibold text-gray-900 mb-4">GitHub</h3>
                        <p class="text-gray-600">
                            The world's leading software development platform for version control and collaboration
                        </p>
                    </div>
                </a>

                <!-- AWS -->
                <a href="https://aws.amazon.com"
                   target="_blank"
                   rel="noopener noreferrer"
                   class="block">
                    <div class="bg-white p-8 rounded-xl shadow-sm border-2 border-purple-200 text-center hover:shadow-lg transition-shadow hover:border-purple-400 cursor-pointer relative">
                        <!-- Tier Badge -->
                        <div class="absolute -top-3 left-1/2 transform -translate-x-1/2">
                            <span class="bg-purple-500 text-white px-3 py-1 rounded-full text-xs font-semibold shadow-lg">
                                Premium Partner
                            </span>
                        </div>

                        <div class="w-24 h-24 bg-orange-50 rounded-lg flex items-center justify-center mx-auto mb-6 p-4">
                            <img src="https://upload.wikimedia.org/wikipedia/commons/9/93/Amazon_Web_Services_Logo.svg"
                                 alt="AWS Logo"
                                 class="w-full h-full object-contain">
                        </div>
                        <h3 class="text-xl font-semibold text-gray-900 mb-4">Amazon Web Services</h3>
                        <p class="text-gray-600">
                            Comprehensive cloud computing platform with 200+ services for developers
                        </p>
                    </div>
                </a>
            </div>
        </div>
    </section>

    <!-- Featured Sponsors Section -->
    <section class="py-20 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mb-4">
                    Featured Sponsors
                </h2>
                <p class="text-xl text-gray-600 max-w-2xl mx-auto">
                    Growing companies that provide significant support to our platform
                </p>
            </div>

            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
                <!-- Vercel -->
                <a href="https://vercel.com"
                   target="_blank"
                   rel="noopener noreferrer"
                   class="block">
                    <div class="bg-white p-8 rounded-xl shadow-sm border-2 border-blue-200 text-center hover:shadow-lg transition-shadow hover:border-blue-400 cursor-pointer relative">
                        <!-- Tier Badge -->
                        <div class="absolute -top-3 left-1/2 transform -translate-x-1/2">
                            <span class="bg-blue-500 text-white px-3 py-1 rounded-full text-xs font-semibold shadow-lg">
                                Featured Sponsor
                            </span>
                        </div>

                        <div class="w-24 h-24 bg-black rounded-lg flex items-center justify-center mx-auto mb-6 p-4">
                            <img src="https://assets.vercel.com/image/upload/q_auto/front/assets/design/vercel-triangle-black.svg"
                                 alt="Vercel Logo"
                                 class="w-full h-full object-contain">
                        </div>
                        <h3 class="text-xl font-semibold text-gray-900 mb-4">Vercel</h3>
                        <p class="text-gray-600">
                            Platform for frontend developers to deploy and scale their applications
                        </p>
                    </div>
                </a>

                <!-- Netlify -->
                <a href="https://netlify.com"
                   target="_blank"
                   rel="noopener noreferrer"
                   class="block">
                    <div class="bg-white p-8 rounded-xl shadow-sm border-2 border-blue-200 text-center hover:shadow-lg transition-shadow hover:border-blue-400 cursor-pointer relative">
                        <!-- Tier Badge -->
                        <div class="absolute -top-3 left-1/2 transform -translate-x-1/2">
                            <span class="bg-blue-500 text-white px-3 py-1 rounded-full text-xs font-semibold shadow-lg">
                                Featured Sponsor
                            </span>
                        </div>

                        <div class="w-24 h-24 bg-green-50 rounded-lg flex items-center justify-center mx-auto mb-6 p-4">
                            <img src="https://www.netlify.com/img/press/logos/netlify-logo.svg"
                                 alt="Netlify Logo"
                                 class="w-full h-full object-contain">
                        </div>
                        <h3 class="text-xl font-semibold text-gray-900 mb-4">Netlify</h3>
                        <p class="text-gray-600">
                            All-in-one platform for building, deploying, and managing modern web projects
                        </p>
                    </div>
                </a>

                <!-- MongoDB -->
                <a href="https://mongodb.com"
                   target="_blank"
                   rel="noopener noreferrer"
                   class="block">
                    <div class="bg-white p-8 rounded-xl shadow-sm border-2 border-blue-200 text-center hover:shadow-lg transition-shadow hover:border-blue-400 cursor-pointer relative">
                        <!-- Tier Badge -->
                        <div class="absolute -top-3 left-1/2 transform -translate-x-1/2">
                            <span class="bg-blue-500 text-white px-3 py-1 rounded-full text-xs font-semibold shadow-lg">
                                Featured Sponsor
                            </span>
                        </div>

                        <div class="w-24 h-24 bg-green-50 rounded-lg flex items-center justify-center mx-auto mb-6 p-4">
                            <img src="https://webassets.mongodb.com/_com_assets/cms/mongodb_logo1-76twgcu2dm.png"
                                 alt="MongoDB Logo"
                                 class="w-full h-full object-contain">
                        </div>
                        <h3 class="text-xl font-semibold text-gray-900 mb-4">MongoDB</h3>
                        <p class="text-gray-600">
                            Modern, general-purpose database platform designed for the cloud
                        </p>
                    </div>
                </a>
            </div>
        </div>
    </section>

    <!-- Community Supporters Section -->
    <section class="py-20 bg-gray-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mb-4">
                    Community Supporters
                </h2>
                <p class="text-xl text-gray-600 max-w-2xl mx-auto">
                    Startups and small companies that believe in our mission
                </p>
            </div>

            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
                <!-- Tailwind CSS -->
                <a href="https://tailwindcss.com"
                   target="_blank"
                   rel="noopener noreferrer"
                   class="block">
                    <div class="bg-white p-8 rounded-xl shadow-sm border-2 border-green-200 text-center hover:shadow-lg transition-shadow hover:border-green-400 cursor-pointer relative">
                        <!-- Tier Badge -->
                        <div class="absolute -top-3 left-1/2 transform -translate-x-1/2">
                            <span class="bg-green-500 text-white px-3 py-1 rounded-full text-xs font-semibold shadow-lg">
                                Community Supporter
                            </span>
                        </div>

                        <div class="w-24 h-24 bg-cyan-50 rounded-lg flex items-center justify-center mx-auto mb-6 p-4">
                            <img src="https://tailwindcss.com/favicon-32x32.png"
                                 alt="Tailwind CSS Logo"
                                 class="w-full h-full object-contain">
                        </div>
                        <h3 class="text-xl font-semibold text-gray-900 mb-4">Tailwind CSS</h3>
                        <p class="text-gray-600">
                            Utility-first CSS framework for rapidly building custom user interfaces
                        </p>
                    </div>
                </a>

                <!-- Laravel -->
                <a href="https://laravel.com"
                   target="_blank"
                   rel="noopener noreferrer"
                   class="block">
                    <div class="bg-white p-8 rounded-xl shadow-sm border-2 border-green-200 text-center hover:shadow-lg transition-shadow hover:border-green-400 cursor-pointer relative">
                        <!-- Tier Badge -->
                        <div class="absolute -top-3 left-1/2 transform -translate-x-1/2">
                            <span class="bg-green-500 text-white px-3 py-1 rounded-full text-xs font-semibold shadow-lg">
                                Community Supporter
                            </span>
                        </div>

                        <div class="w-24 h-24 bg-red-50 rounded-lg flex items-center justify-center mx-auto mb-6 p-4">
                            <img src="https://laravel.com/img/logomark.min.svg"
                                 alt="Laravel Logo"
                                 class="w-full h-full object-contain">
                        </div>
                        <h3 class="text-xl font-semibold text-gray-900 mb-4">Laravel</h3>
                        <p class="text-gray-600">
                            The PHP framework for web artisans with elegant syntax and powerful features
                        </p>
                    </div>
                </a>

                <!-- Filament -->
                <a href="https://filamentphp.com"
                   target="_blank"
                   rel="noopener noreferrer"
                   class="block">
                    <div class="bg-white p-8 rounded-xl shadow-sm border-2 border-green-200 text-center hover:shadow-lg transition-shadow hover:border-green-400 cursor-pointer relative">
                        <!-- Tier Badge -->
                        <div class="absolute -top-3 left-1/2 transform -translate-x-1/2">
                            <span class="bg-green-500 text-white px-3 py-1 rounded-full text-xs font-semibold shadow-lg">
                                Community Supporter
                            </span>
                        </div>

                        <div class="w-24 h-24 bg-blue-50 rounded-lg flex items-center justify-center mx-auto mb-6 p-4">
                            <img src="https://filamentphp.com/images/logo.svg"
                                 alt="Filament Logo"
                                 class="w-full h-full object-contain">
                        </div>
                        <h3 class="text-xl font-semibold text-gray-900 mb-4">Filament</h3>
                        <p class="text-gray-600">
                            Beautiful admin panel and application framework for Laravel
                        </p>
                    </div>
                </a>
            </div>
        </div>
    </section>
    <x-cta/>
@endsection¬
