@extends('layout.app')
@section('content')
    <section class="bg-gradient-to-br from-blue-600 to-blue-800 text-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-24">
            <div class="text-center">
                <h1 class="text-4xl md:text-6xl font-bold mb-6">
                    Centralized Logging for Modern Applications
                </h1>
                <p class="text-xl md:text-2xl mb-6 text-blue-100 max-w-3xl mx-auto">
                    Monitor, analyze, and debug your applications across multiple environments with LogArc's powerful
                    centralized logging platform.
                </p>
                <div class="mb-8">
                    <div
                        class="inline-flex items-center bg-green-500 text-white px-6 py-3 rounded-full text-lg font-bold shadow-lg">
                        <i class="fas fa-check-circle mr-3 text-xl"></i>
                        100% FREE FOREVER
                    </div>
                </div>
                <div class="flex flex-col sm:flex-row gap-4 justify-center">
                    <a href="/register"
                       class="bg-white text-blue-600 px-8 py-4 rounded-lg text-lg font-semibold hover:bg-gray-100 transition-colors">
                        Get Started
                    </a>
                    <a href="#how-it-works"
                       class="border-2 border-white text-white px-8 py-4 rounded-lg text-lg font-semibold hover:bg-white hover:text-blue-600 transition-colors">
                        Learn More
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section id="features" class="py-20 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mb-4">
                    Powerful Features for Modern Development
                </h2>
                <p class="text-xl text-gray-600 max-w-2xl mx-auto mb-6">
                    LogArc provides everything you need to monitor and debug your applications effectively.
                </p>
            </div>

            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
                <!-- Multi-Environment Support -->
                <div class="bg-gray-50 p-8 rounded-xl hover:shadow-lg transition-shadow">
                    <div class="w-16 h-16 bg-blue-600 rounded-lg flex items-center justify-center mb-6">
                        <i class="fas fa-server text-2xl text-white"></i>
                    </div>
                    <h3 class="text-xl font-semibold text-gray-900 mb-4">Multi-Environment Support</h3>
                    <p class="text-gray-600">
                        Monitor logs from local, development, staging, and production environments all in one place.
                    </p>
                </div>

                <!-- Structured Logging -->
                <div class="bg-gray-50 p-8 rounded-xl hover:shadow-lg transition-shadow">
                    <div class="w-16 h-16 bg-green-500 rounded-lg flex items-center justify-center mb-6">
                        <i class="fas fa-code text-2xl text-white"></i>
                    </div>
                    <h3 class="text-xl font-semibold text-gray-900 mb-4">Structured Logging</h3>
                    <p class="text-gray-600">
                        Capture detailed context including class names, method names, line numbers, and custom data.
                    </p>
                </div>

                <!-- Real-time Analytics -->
                <div class="bg-gray-50 p-8 rounded-xl hover:shadow-lg transition-shadow">
                    <div class="w-16 h-16 bg-blue-800 rounded-lg flex items-center justify-center mb-6">
                        <i class="fas fa-chart-line text-2xl text-white"></i>
                    </div>
                    <h3 class="text-xl font-semibold text-gray-900 mb-4">Real-time Analytics</h3>
                    <p class="text-gray-600">
                        Get instant insights with real-time dashboards showing log levels, environments, and trends.
                    </p>
                </div>

                <!-- User Context -->
                <div class="bg-gray-50 p-8 rounded-xl hover:shadow-lg transition-shadow">
                    <div class="w-16 h-16 bg-purple-500 rounded-lg flex items-center justify-center mb-6">
                        <i class="fas fa-user text-2xl text-white"></i>
                    </div>
                    <h3 class="text-xl font-semibold text-gray-900 mb-4">User Context</h3>
                    <p class="text-gray-600">
                        Track user actions and context with detailed user information in every log entry.
                    </p>
                </div>

                <!-- Project Isolation -->
                <div class="bg-gray-50 p-8 rounded-xl hover:shadow-lg transition-shadow">
                    <div class="w-16 h-16 bg-indigo-500 rounded-lg flex items-center justify-center mb-6">
                        <i class="fas fa-shield-alt text-2xl text-white"></i>
                    </div>
                    <h3 class="text-xl font-semibold text-gray-900 mb-4">Project Isolation</h3>
                    <p class="text-gray-600">
                        Secure multi-tenancy with unique project keys and isolated log storage.
                    </p>
                </div>

                <!-- API Integration -->
                <div class="bg-gray-50 p-8 rounded-xl hover:shadow-lg transition-shadow">
                    <div class="w-16 h-16 bg-red-500 rounded-lg flex items-center justify-center mb-6">
                        <i class="fas fa-plug text-2xl text-white"></i>
                    </div>
                    <h3 class="text-xl font-semibold text-gray-900 mb-4">Simple API Integration</h3>
                    <p class="text-gray-600">
                        Easy REST API integration with comprehensive validation and error handling.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- Sponsors Section -->
    <section class="py-20 bg-gradient-to-br from-gray-50 to-blue-50">
        <div class="container mx-auto px-4">
            <div class="text-center mb-16">
                <h2 class="text-4xl md:text-5xl font-bold text-gray-900 mb-6">
                    Our Premium Sponsors
                </h2>
                <p class="text-xl text-gray-600 max-w-3xl mx-auto mb-8">
                    LogArc is open source at heart. Our sponsors fund new features, bug fixes, and keep the platform
                    free
                    forever for all developers.
                </p>
                <a href="/sponsor"
                   class="inline-flex items-center bg-blue-600 hover:bg-blue-700 text-white px-8 py-4 rounded-lg text-lg font-semibold transition-colors duration-200 shadow-lg hover:shadow-xl">
                    <i class="fas fa-heart mr-3 text-red-400"></i>
                    Sponsor LogArc
                </a>
            </div>

            <!-- Premium Partners Row -->
            <div class="mb-12">
                <h3 class="text-3xl md:text-4xl font-bold text-gray-900 text-center mb-8">Premium Partners</h3>
                <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 xl:grid-cols-5 gap-6 max-w-7xl mx-auto">
                    <!-- DigitalOcean -->
                    <a href="https://www.digitalocean.com" target="_blank" rel="noopener noreferrer" class="group">
                        <div
                            class="bg-white p-6 rounded-xl shadow-sm border-2 border-blue-200 text-center hover:shadow-lg transition-all duration-200 hover:border-blue-400 hover:scale-105">
                            <div
                                class="w-20 h-20 bg-blue-50 rounded-lg flex items-center justify-center mx-auto mb-4 p-3 group-hover:bg-blue-100 transition-colors">
                                <img
                                    src="https://upload.wikimedia.org/wikipedia/commons/thumb/f/ff/DigitalOcean_logo.svg/1200px-DigitalOcean_logo.svg.png"
                                    alt="DigitalOcean" class="w-full h-full object-contain">
                            </div>
                        </div>
                    </a>

                    <!-- Sponsor Spot #2 -->
                    <div
                        class="bg-white p-6 rounded-xl shadow-sm border-2 border-dashed border-gray-300 text-center hover:shadow-lg transition-all duration-200 hover:border-gray-400">
                        <div class="w-20 h-20 bg-gray-100 rounded-lg flex items-center justify-center mx-auto mb-4">
                            <i class="fas fa-plus text-2xl text-gray-400"></i>
                        </div>
                    </div>

                    <!-- Sponsor Spot #3 -->
                    <div
                        class="bg-white p-6 rounded-xl shadow-sm border-2 border-dashed border-gray-300 text-center hover:shadow-lg transition-all duration-200 hover:border-gray-400">
                        <div class="w-20 h-20 bg-gray-100 rounded-lg flex items-center justify-center mx-auto mb-4">
                            <i class="fas fa-plus text-2xl text-gray-400"></i>
                        </div>
                    </div>

                    <!-- Sponsor Spot #4 -->
                    <div
                        class="bg-white p-6 rounded-xl shadow-sm border-2 border-dashed border-gray-300 text-center hover:shadow-lg transition-all duration-200 hover:border-gray-400">
                        <div class="w-20 h-20 bg-gray-100 rounded-lg flex items-center justify-center mx-auto mb-4">
                            <i class="fas fa-plus text-2xl text-gray-400"></i>
                        </div>
                    </div>

                    <!-- Sponsor Spot #5 -->
                    <div
                        class="bg-white p-6 rounded-xl shadow-sm border-2 border-dashed border-gray-300 text-center hover:shadow-lg transition-all duration-200 hover:border-gray-400">
                        <div class="w-20 h-20 bg-gray-100 rounded-lg flex items-center justify-center mx-auto mb-4">
                            <i class="fas fa-plus text-2xl text-gray-400"></i>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Featured Sponsors Row -->
            <div class="mb-12">
                <h3 class="text-3xl md:text-4xl font-bold text-gray-900 text-center mb-8">Featured Sponsors</h3>
                <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 xl:grid-cols-6 gap-6 max-w-7xl mx-auto">
                    <!-- Sponsor Spot #6 -->
                    <div
                        class="bg-white p-6 rounded-xl shadow-sm border-2 border-dashed border-gray-300 text-center hover:shadow-lg transition-all duration-200 hover:border-gray-400">
                        <div class="w-20 h-20 bg-gray-100 rounded-lg flex items-center justify-center mx-auto mb-4">
                            <i class="fas fa-plus text-2xl text-gray-400"></i>
                        </div>
                    </div>

                    <!-- Sponsor Spot #7 -->
                    <div
                        class="bg-white p-6 rounded-xl shadow-sm border-2 border-dashed border-gray-300 text-center hover:shadow-lg transition-all duration-200 hover:border-gray-400">
                        <div class="w-20 h-20 bg-gray-100 rounded-lg flex items-center justify-center mx-auto mb-4">
                            <i class="fas fa-plus text-2xl text-gray-400"></i>
                        </div>
                    </div>

                    <!-- Sponsor Spot #8 -->
                    <div
                        class="bg-white p-6 rounded-xl shadow-sm border-2 border-dashed border-gray-300 text-center hover:shadow-lg transition-all duration-200 hover:border-gray-400">
                        <div class="w-20 h-20 bg-gray-100 rounded-lg flex items-center justify-center mx-auto mb-4">
                            <i class="fas fa-plus text-2xl text-gray-400"></i>
                        </div>
                    </div>

                    <!-- Sponsor Spot #9 -->
                    <div
                        class="bg-white p-6 rounded-xl shadow-sm border-2 border-dashed border-gray-300 text-center hover:shadow-lg transition-all duration-200 hover:border-gray-400">
                        <div class="w-20 h-20 bg-gray-100 rounded-lg flex items-center justify-center mx-auto mb-4">
                            <i class="fas fa-plus text-2xl text-gray-400"></i>
                        </div>
                    </div>

                    <!-- Sponsor Spot #10 -->
                    <div
                        class="bg-white p-6 rounded-xl shadow-sm border-2 border-dashed border-gray-300 text-center hover:shadow-lg transition-all duration-200 hover:border-gray-400">
                        <div class="w-20 h-20 bg-gray-100 rounded-lg flex items-center justify-center mx-auto mb-4">
                            <i class="fas fa-plus text-2xl text-gray-400"></i>
                        </div>
                    </div>

                    <!-- Sponsor Spot #11 -->
                    <div
                        class="bg-white p-6 rounded-xl shadow-sm border-2 border-dashed border-gray-300 text-center hover:shadow-lg transition-all duration-200 hover:border-gray-400">
                        <div class="w-20 h-20 bg-gray-100 rounded-lg flex items-center justify-center mx-auto mb-4">
                            <i class="fas fa-plus text-2xl text-gray-400"></i>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Community Supporters Row -->
            <div class="mb-12">
                <h3 class="text-3xl md:text-4xl font-bold text-gray-900 text-center mb-8">Community Supporters</h3>
                <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 xl:grid-cols-8 gap-4 max-w-7xl mx-auto">
                    <!-- Sponsor Spot #12 -->
                    <div
                        class="bg-white p-4 rounded-xl shadow-sm border-2 border-dashed border-gray-300 text-center hover:shadow-lg transition-all duration-200 hover:border-gray-400">
                        <div class="w-16 h-16 bg-gray-100 rounded-lg flex items-center justify-center mx-auto mb-3">
                            <i class="fas fa-plus text-xl text-gray-400"></i>
                        </div>
                    </div>

                    <!-- Sponsor Spot #13 -->
                    <div
                        class="bg-white p-4 rounded-xl shadow-sm border-2 border-dashed border-gray-300 text-center hover:shadow-lg transition-all duration-200 hover:border-gray-400">
                        <div class="w-16 h-16 bg-gray-100 rounded-lg flex items-center justify-center mx-auto mb-3">
                            <i class="fas fa-plus text-xl text-gray-400"></i>
                        </div>
                    </div>

                    <!-- Sponsor Spot #14 -->
                    <div
                        class="bg-white p-4 rounded-xl shadow-sm border-2 border-dashed border-gray-300 text-center hover:shadow-lg transition-all duration-200 hover:border-gray-400">
                        <div class="w-16 h-16 bg-gray-100 rounded-lg flex items-center justify-center mx-auto mb-3">
                            <i class="fas fa-plus text-xl text-gray-400"></i>
                        </div>
                    </div>

                    <!-- Sponsor Spot #15 -->
                    <div
                        class="bg-white p-4 rounded-xl shadow-sm border-2 border-dashed border-gray-300 text-center hover:shadow-lg transition-all duration-200 hover:border-gray-400">
                        <div class="w-16 h-16 bg-gray-100 rounded-lg flex items-center justify-center mx-auto mb-3">
                            <i class="fas fa-plus text-xl text-gray-400"></i>
                        </div>
                    </div>

                    <!-- Sponsor Spot #16 -->
                    <div
                        class="bg-white p-4 rounded-xl shadow-sm border-2 border-dashed border-gray-300 text-center hover:shadow-lg transition-all duration-200 hover:border-gray-400">
                        <div class="w-16 h-16 bg-gray-100 rounded-lg flex items-center justify-center mx-auto mb-3">
                            <i class="fas fa-plus text-xl text-gray-400"></i>
                        </div>
                    </div>

                    <!-- Sponsor Spot #17 -->
                    <div
                        class="bg-white p-4 rounded-xl shadow-sm border-2 border-dashed border-gray-300 text-center hover:shadow-lg transition-all duration-200 hover:border-gray-400">
                        <div class="w-16 h-16 bg-gray-100 rounded-lg flex items-center justify-center mx-auto mb-3">
                            <i class="fas fa-plus text-xl text-gray-400"></i>
                        </div>
                    </div>

                    <!-- Sponsor Spot #18 -->
                    <div
                        class="bg-white p-4 rounded-xl shadow-sm border-2 border-dashed border-gray-300 text-center hover:shadow-lg transition-all duration-200 hover:border-gray-400">
                        <div class="w-16 h-16 bg-gray-100 rounded-lg flex items-center justify-center mx-auto mb-3">
                            <i class="fas fa-plus text-xl text-gray-400"></i>
                        </div>
                    </div>

                    <!-- Sponsor Spot #19 -->
                    <div
                        class="bg-white p-4 rounded-xl shadow-sm border-2 border-dashed border-gray-300 text-center hover:shadow-lg transition-all duration-200 hover:border-gray-400">
                        <div class="w-16 h-16 bg-gray-100 rounded-lg flex items-center justify-center mx-auto mb-3">
                            <i class="fas fa-plus text-xl text-gray-400"></i>
                        </div>
                    </div>
                </div>
            </div>

            <div class="text-center mt-12">
                <p class="text-gray-500 text-sm">
                    Want to see your logo here? <a href="/sponsor"
                                                   class="text-blue-600 hover:text-blue-700 font-medium">Become
                        a sponsor</a>
                </p>
            </div>
        </div>
    </section>

    <!-- How It Works Section -->
    <section id="how-it-works" class="py-20 bg-gray-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mb-4">
                    How LogArc Works
                </h2>
                <p class="text-xl text-gray-600 max-w-2xl mx-auto mb-6">
                    Get started with LogArc in just three simple steps.
                </p>
            </div>

            <div class="grid md:grid-cols-3 gap-8">
                <div class="text-center">
                    <div class="w-20 h-20 bg-blue-600 rounded-full flex items-center justify-center mx-auto mb-6">
                        <span class="text-2xl font-bold text-white">1</span>
                    </div>
                    <h3 class="text-xl font-semibold text-gray-900 mb-4">Create Your Project</h3>
                    <p class="text-gray-600">
                        Register a new project and get your unique project key for secure API access.
                    </p>
                </div>

                <div class="text-center">
                    <div class="w-20 h-20 bg-green-500 rounded-full flex items-center justify-center mx-auto mb-6">
                        <span class="text-2xl font-bold text-white">2</span>
                    </div>
                    <h3 class="text-xl font-semibold text-gray-900 mb-4">Integrate Your App</h3>
                    <p class="text-gray-600">
                        Use the simple REST API to send logs from your applications to LogArc.
                    </p>
                </div>

                <div class="text-center">
                    <div class="w-20 h-20 bg-blue-800 rounded-full flex items-center justify-center mx-auto mb-6">
                        <span class="text-2xl font-bold text-white">3</span>
                    </div>
                    <h3 class="text-xl font-semibold text-gray-900 mb-4">Monitor & Debug</h3>
                    <p class="text-gray-600">
                        View real-time analytics, search logs, and debug issues from the intuitive dashboard.
                    </p>
                </div>
            </div>

            <!-- Code Example -->
            <div class="mt-16 bg-gray-900 rounded-xl p-8">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-xl font-semibold text-white">API Integration Example</h3>
                    <button class="text-gray-400 hover:text-white" onclick="copyCode()">
                        <i class="fas fa-copy"></i>
                    </button>
                </div>
                <pre class="text-green-400 overflow-x-auto"><code id="code-example">POST /api/log
{
  "project_key": "your-project-uuid",
  "log_timestamp": "2023-10-01T12:00:00Z",
  "app_env": "production",
  "level": "info",
  "class_name": "App\\Services\\UserService",
  "method_name": "createUser",
  "line_number": 42,
  "message": "User created successfully",
  "data": {"user_id": 123, "email": "user@example.com"},
  "user": {"id": 1, "name": "Admin User"}
}</code></pre>
            </div>
        </div>
    </section>

    <!-- Log Levels Section -->
    <section class="py-20 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mb-4">
                    Comprehensive Log Levels
                </h2>
                <p class="text-xl text-gray-600 max-w-2xl mx-auto mb-6">
                    LogArc supports all standard logging levels for complete application monitoring.
                </p>
            </div>

            <div class="grid md:grid-cols-4 gap-6">
                <div class="text-center p-6 bg-gray-50 rounded-lg">
                    <div class="w-12 h-12 bg-gray-500 rounded-lg flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-bug text-white"></i>
                    </div>
                    <h3 class="font-semibold text-gray-900">Debug</h3>
                    <p class="text-sm text-gray-600">Detailed debugging information</p>
                </div>

                <div class="text-center p-6 bg-blue-50 rounded-lg">
                    <div class="w-12 h-12 bg-blue-500 rounded-lg flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-info-circle text-white"></i>
                    </div>
                    <h3 class="font-semibold text-gray-900">Info</h3>
                    <p class="text-sm text-gray-600">General information messages</p>
                </div>

                <div class="text-center p-6 bg-yellow-50 rounded-lg">
                    <div class="w-12 h-12 bg-yellow-500 rounded-lg flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-exclamation-triangle text-white"></i>
                    </div>
                    <h3 class="font-semibold text-gray-900">Warning</h3>
                    <p class="text-sm text-gray-600">Warning conditions</p>
                </div>

                <div class="text-center p-6 bg-red-50 rounded-lg">
                    <div class="w-12 h-12 bg-red-500 rounded-lg flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-exclamation-circle text-white"></i>
                    </div>
                    <h3 class="font-semibold text-gray-900">Error</h3>
                    <p class="text-sm text-gray-600">Error conditions</p>
                </div>
            </div>

            <div class="grid md:grid-cols-4 gap-6 mt-6">
                <div class="text-center p-6 bg-orange-50 rounded-lg">
                    <div class="w-12 h-12 bg-orange-500 rounded-lg flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-exclamation text-white"></i>
                    </div>
                    <h3 class="font-semibold text-gray-900">Critical</h3>
                    <p class="text-sm text-gray-600">Critical conditions</p>
                </div>


                <div class="text-center p-6 bg-red-50 rounded-lg">
                    <div class="w-12 h-12 bg-red-800 rounded-lg flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-bell text-white"></i>
                    </div>
                    <h3 class="font-semibold text-gray-900">Alert</h3>
                    <p class="text-sm text-gray-600">Action must be taken immediately</p>
                </div>


                <div class="text-center p-6 bg-red-50 rounded-lg">
                    <div class="w-12 h-12 bg-red-900 rounded-lg flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-fire text-white"></i>
                    </div>
                    <h3 class="font-semibold text-gray-900">Emergency</h3>
                    <p class="text-sm text-gray-600">System is unusable</p>
                </div>


                <div class="text-center p-6 bg-gray-50 rounded-lg">
                    <div class="w-12 h-12 bg-gray-400 rounded-lg flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-bell text-white"></i>
                    </div>
                    <h3 class="font-semibold text-gray-900">Notice</h3>
                    <p class="text-sm text-gray-600">Normal but significant events</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Frameworks & Packages Section -->
    <section class="py-20 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <h2 class="text-4xl md:text-5xl font-bold text-gray-900 mb-6">
                    Built With & Powered By
                </h2>
                <p class="text-xl text-gray-600 max-w-3xl mx-auto">
                    LogArc is built using modern, reliable technologies that ensure performance, security, and
                    scalability.
                </p>
            </div>

            <div class="grid grid-cols-2 md:grid-cols-4 gap-8 mb-16">
                <div class="text-center">
                    <div class="w-20 h-20 bg-red-100 rounded-xl flex items-center justify-center mx-auto mb-4">
                        <i class="fab fa-laravel text-4xl text-red-600"></i>
                    </div>
                    <h3 class="text-lg font-semibold text-gray-900 mb-2">
                        <a href="https://laravel.com" target="_blank" rel="noopener noreferrer"
                           class="hover:text-red-600 transition-colors">
                            Laravel
                        </a>
                    </h3>
                    <p class="text-gray-600 text-sm">PHP Framework</p>
                </div>

                <div class="text-center">
                    <div class="w-20 h-20 bg-blue-100 rounded-xl flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-layer-group text-4xl text-blue-600"></i>
                    </div>
                    <h3 class="text-lg font-semibold text-gray-900 mb-2">
                        <a href="https://filamentphp.com" target="_blank" rel="noopener noreferrer"
                           class="hover:text-blue-600 transition-colors">
                            Filament
                        </a>
                    </h3>
                    <p class="text-gray-600 text-sm">Admin Panel</p>
                </div>

                <div class="text-center">
                    <div class="w-20 h-20 bg-cyan-100 rounded-xl flex items-center justify-center mx-auto mb-4">
                        <i class="fab fa-css3-alt text-4xl text-cyan-600"></i>
                    </div>
                    <h3 class="text-lg font-semibold text-gray-900 mb-2">
                        <a href="https://tailwindcss.com" target="_blank" rel="noopener noreferrer"
                           class="hover:text-cyan-600 transition-colors">
                            Tailwind CSS
                        </a>
                    </h3>
                    <p class="text-sm text-gray-600">CSS Framework</p>
                </div>

                <div class="text-center">
                    <div class="w-20 h-20 bg-orange-100 rounded-xl flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-font-awesome text-4xl text-orange-600"></i>
                    </div>
                    <h3 class="text-lg font-semibold text-gray-900 mb-2">
                        <a href="https://fontawesome.com" target="_blank" rel="noopener noreferrer"
                           class="hover:text-orange-600 transition-colors">
                            Font Awesome
                        </a>
                    </h3>
                    <p class="text-sm text-gray-600">Icon Library</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Framework Integrations Section -->
    <section class="py-20 bg-gray-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <h2 class="text-4xl md:text-5xl font-bold text-gray-900 mb-6">
                    Framework Integrations
                </h2>
                <p class="text-xl text-gray-600 max-w-3xl mx-auto">
                    LogArc is built with Laravel and provides seamless integration. More framework support coming soon!
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8 max-w-4xl mx-auto">
                <!-- Laravel - Primary Integration -->
                <div class="text-center">
                    <div class="w-24 h-24 bg-red-100 rounded-xl flex items-center justify-center mx-auto mb-6">
                        <i class="fab fa-laravel text-4xl text-red-600"></i>
                    </div>
                    <h3 class="text-xl font-semibold text-gray-900 mb-3">Laravel</h3>
                    <p class="text-gray-600 mb-4">Full native support with built-in logging integration</p>
                    <div class="flex items-center justify-center space-x-3">
                    <span
                        class="bg-green-100 text-green-800 px-3 py-1 rounded-full text-sm font-medium">Available Now</span>
                        <a href="https://github.com/LogArcOfficial/logarc-laravel" target="_blank"
                           rel="noopener noreferrer"
                           class="inline-flex items-center text-blue-600 hover:text-blue-700 transition-colors">
                            <i class="fab fa-github mr-2"></i>
                            <span class="text-sm font-medium">View on GitHub</span>
                        </a>
                    </div>
                </div>

                <!-- Node.js - Coming Soon -->
                <div class="text-center opacity-60">
                    <div class="w-24 h-24 bg-green-100 rounded-xl flex items-center justify-center mx-auto mb-6">
                        <i class="fab fa-node-js text-4xl text-green-600"></i>
                    </div>
                    <h3 class="text-xl font-semibold text-gray-900 mb-3">Node.js</h3>
                    <p class="text-gray-600 mb-4">JavaScript runtime support coming soon</p>
                    <span
                        class="bg-yellow-100 text-yellow-800 px-3 py-1 rounded-full text-sm font-medium">Coming Soon</span>
                </div>

                <!-- Python - Coming Soon -->
                <div class="text-center opacity-60">
                    <div class="w-24 h-24 bg-blue-100 rounded-xl flex items-center justify-center mx-auto mb-6">
                        <i class="fab fa-python text-4xl text-blue-600"></i>
                    </div>
                    <h3 class="text-xl font-semibold text-gray-900 mb-3">Python</h3>
                    <p class="text-gray-600 mb-4">Python framework support planned</p>
                    <span
                        class="bg-yellow-100 text-yellow-800 px-3 py-1 rounded-full text-sm font-medium">Coming Soon</span>
                </div>
            </div>

            <div class="text-center mt-12">
                <p class="text-gray-600 mb-6">
                    LogArc works with any application that can make HTTP requests via our REST API
                </p>
            </div>
        </div>
    </section>

    <x-cta/>
@endsection
