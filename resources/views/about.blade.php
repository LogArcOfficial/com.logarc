@extends('layout.app')
@section('content')
<!-- Hero Section -->
<section class="bg-gradient-to-br from-blue-600 to-blue-800 text-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-24">
        <div class="text-center">
            <h1 class="text-4xl md:text-6xl font-bold mb-6">
                About LogArc
            </h1>
            <p class="text-xl md:text-2xl mb-8 text-blue-100 max-w-3xl mx-auto">
                We're on a mission to democratize application monitoring and make powerful logging tools accessible to
                every developer.
            </p>
        </div>
    </div>
</section>

<!-- Mission Section -->
<section class="py-20 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid md:grid-cols-2 gap-12 items-center">
            <div>
                <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mb-6">
                    Our Mission
                </h2>
                <p class="text-lg text-gray-600 mb-6">
                    At LogArc, we believe that powerful application monitoring shouldn't be a luxury reserved for large
                    enterprises. Every developer deserves access to professional-grade logging tools that help them
                    build better, more reliable applications.
                </p>
                <p class="text-lg text-gray-600 mb-6">
                    Our platform provides centralized logging, real-time analytics, and comprehensive debugging tools -
                    all completely free. We're committed to keeping LogArc free forever, supported by our amazing
                    community of sponsors and contributors.
                </p>
                <div class="flex items-center space-x-4">
                    <div class="w-12 h-12 bg-green-500 rounded-full flex items-center justify-center">
                        <i class="fas fa-heart text-white text-xl"></i>
                    </div>
                    <span class="text-lg font-semibold text-gray-900">100% Free Forever</span>
                </div>
            </div>
            <div class="bg-gray-50 p-8 rounded-xl">
                <div class="grid grid-cols-2 gap-6">
                    <div class="text-center">
                        <div class="w-16 h-16 bg-blue-600 rounded-lg flex items-center justify-center mx-auto mb-4">
                            <i class="fas fa-users text-2xl text-white"></i>
                        </div>
                        <h3 class="font-semibold text-gray-900">Community Driven</h3>
                        <p class="text-sm text-gray-600">Built by developers, for developers</p>
                    </div>
                    <div class="text-center">
                        <div class="w-16 h-16 bg-green-500 rounded-lg flex items-center justify-center mx-auto mb-4">
                            <i class="fas fa-shield-alt text-2xl text-white"></i>
                        </div>
                        <h3 class="font-semibold text-gray-900">Open Source</h3>
                        <p class="text-sm text-gray-600">Transparent and trustworthy</p>
                    </div>
                    <div class="text-center">
                        <div class="w-16 h-16 bg-purple-500 rounded-lg flex items-center justify-center mx-auto mb-4">
                            <i class="fas fa-rocket text-2xl text-white"></i>
                        </div>
                        <h3 class="font-semibold text-gray-900">Innovation</h3>
                        <p class="text-sm text-gray-600">Cutting-edge technology</p>
                    </div>
                    <div class="text-center">
                        <div class="w-16 h-16 bg-orange-500 rounded-lg flex items-center justify-center mx-auto mb-4">
                            <i class="fas fa-handshake text-2xl text-white"></i>
                        </div>
                        <h3 class="font-semibold text-gray-900">Partnership</h3>
                        <p class="text-sm text-gray-600">Working with sponsors</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Story Section -->
<section class="py-20 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16">
            <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mb-4">
                Our Story
            </h2>
            <p class="text-xl text-gray-600 max-w-2xl mx-auto">
                How LogArc came to be and why we're passionate about making logging accessible to everyone.
            </p>
        </div>

        <div class="grid md:grid-cols-3 gap-8">
            <div class="bg-white p-8 rounded-xl shadow-sm">
                <div class="w-16 h-16 bg-blue-600 rounded-lg flex items-center justify-center mx-auto mb-6">
                    <span class="text-2xl font-bold text-white">1</span>
                </div>
                <h3 class="text-xl font-semibold text-gray-900 mb-4">The Problem</h3>
                <p class="text-gray-600">
                    We noticed that many developers struggled with fragmented logging solutions, expensive monitoring
                    tools, and complex debugging processes.
                </p>
            </div>

            <div class="bg-white p-8 rounded-xl shadow-sm">
                <div class="w-16 h-16 bg-green-500 rounded-lg flex items-center justify-center mx-auto mb-6">
                    <span class="text-2xl font-bold text-white">2</span>
                </div>
                <h3 class="text-xl font-semibold text-gray-900 mb-4">The Solution</h3>
                <p class="text-gray-600">
                    We built LogArc as a centralized, powerful, and completely free platform that brings
                    enterprise-level monitoring to every developer.
                </p>
            </div>

            <div class="bg-white p-8 rounded-xl shadow-sm">
                <div class="w-16 h-16 bg-purple-500 rounded-lg flex items-center justify-center mx-auto mb-6">
                    <span class="text-2xl font-bold text-white">3</span>
                </div>
                <h3 class="text-xl font-semibold text-gray-900 mb-4">The Future</h3>
                <p class="text-gray-600">
                    We're committed to continuous improvement, community feedback, and keeping LogArc free forever for
                    all developers.
                </p>
            </div>
        </div>
    </div>
</section>

<!-- Values Section -->
<section class="py-20 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16">
            <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mb-4">
                Our Values
            </h2>
            <p class="text-xl text-gray-600 max-w-2xl mx-auto">
                The principles that guide everything we do at LogArc.
            </p>
        </div>

        <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-8">
            <div class="text-center">
                <div class="w-20 h-20 bg-blue-100 rounded-full flex items-center justify-center mx-auto mb-6">
                    <i class="fas fa-universal-access text-3xl text-blue-600"></i>
                </div>
                <h3 class="text-xl font-semibold text-gray-900 mb-4">Accessibility</h3>
                <p class="text-gray-600">
                    We believe powerful tools should be accessible to everyone, regardless of budget or company size.
                </p>
            </div>

            <div class="text-center">
                <div class="w-20 h-20 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-6">
                    <i class="fas fa-code text-3xl text-green-600"></i>
                </div>
                <h3 class="text-xl font-semibold text-gray-900 mb-4">Quality</h3>
                <p class="text-gray-600">
                    We maintain high standards for code quality, performance, and user experience.
                </p>
            </div>

            <div class="text-center">
                <div class="w-20 h-20 bg-purple-100 rounded-full flex items-center justify-center mx-auto mb-6">
                    <i class="fas fa-users text-3xl text-purple-600"></i>
                </div>
                <h3 class="text-xl font-semibold text-gray-900 mb-4">Community</h3>
                <p class="text-gray-600">
                    Our community drives our decisions and helps shape the future of LogArc.
                </p>
            </div>

            <div class="text-center">
                <div class="w-20 h-20 bg-orange-100 rounded-full flex items-center justify-center mx-auto mb-6">
                    <i class="fas fa-lightbulb text-3xl text-orange-600"></i>
                </div>
                <h3 class="text-xl font-semibold text-gray-900 mb-4">Innovation</h3>
                <p class="text-gray-600">
                    We continuously explore new technologies and approaches to improve our platform.
                </p>
            </div>
        </div>
    </div>
</section>
<x-cta/>
@endsection
