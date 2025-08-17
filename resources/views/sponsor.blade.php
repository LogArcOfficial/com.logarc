@extends('layout.app')
@section('content')
    <!-- Hero Section -->
    <section class="bg-gradient-to-br from-blue-600 to-blue-800 text-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-24">
            <div class="text-center">
                <h1 class="text-4xl md:text-6xl font-bold mb-6">
                    Become a Sponsor
                </h1>
                <p class="text-xl md:text-2xl mb-8 text-blue-100 max-w-3xl mx-auto">
                    Support LogArc and help keep powerful application monitoring free forever for all developers.
                </p>
                <div class="flex flex-col sm:flex-row gap-4 justify-center">
                    <a href="#sponsorship-tiers"
                       class="bg-white text-blue-600 px-8 py-4 rounded-md text-lg font-semibold hover:bg-gray-100 transition-colors">
                        View Sponsorship Tiers
                    </a>
                    <a href="/contact"
                       class="border-2 border-white text-white px-8 py-4 rounded-md text-lg font-semibold hover:bg-white hover:text-blue-600 transition-colors">
                        Contact Us
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- Why Sponsor Section -->
    <section class="py-20 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mb-4">
                    Why Sponsor LogArc?
                </h2>
                <p class="text-xl text-gray-600 max-w-2xl mx-auto">
                    Your sponsorship helps us maintain and improve LogArc while providing you with valuable exposure to
                    our developer community.
                </p>
            </div>

            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
                <div class="text-center">
                    <div class="w-20 h-20 bg-blue-100 rounded-full flex items-center justify-center mx-auto mb-6">
                        <i class="fas fa-users text-3xl text-blue-600"></i>
                    </div>
                    <h3 class="text-xl font-semibold text-gray-900 mb-4">Developer Community</h3>
                    <p class="text-gray-600">
                        Reach thousands of developers who use LogArc for their application monitoring needs.
                    </p>
                </div>

                <div class="text-center">
                    <div class="w-20 h-20 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-6">
                        <i class="fas fa-heart text-3xl text-green-600"></i>
                    </div>
                    <h3 class="text-xl font-semibold text-gray-900 mb-4">Social Impact</h3>
                    <p class="text-gray-600">
                        Help democratize powerful tools and make them accessible to developers everywhere.
                    </p>
                </div>

                <div class="text-center">
                    <div class="w-20 h-20 bg-purple-100 rounded-full flex items-center justify-center mx-auto mb-6">
                        <i class="fas fa-bullseye text-3xl text-purple-600"></i>
                    </div>
                    <h3 class="text-xl font-semibold text-gray-900 mb-4">Brand Recognition</h3>
                    <p class="text-gray-600">
                        Get your logo and company information featured prominently on our platform.
                    </p>
                </div>

                <div class="text-center">
                    <div class="w-20 h-20 bg-orange-100 rounded-full flex items-center justify-center mx-auto mb-6">
                        <i class="fas fa-handshake text-3xl text-orange-600"></i>
                    </div>
                    <h3 class="text-xl font-semibold text-gray-900 mb-4">Partnership</h3>
                    <p class="text-gray-600">
                        Build relationships with our team and community for potential collaborations.
                    </p>
                </div>

                <div class="text-center">
                    <div class="w-20 h-20 bg-red-100 rounded-full flex items-center justify-center mx-auto mb-6">
                        <i class="fas fa-chart-line text-3xl text-red-600"></i>
                    </div>
                    <h3 class="text-xl font-semibold text-gray-900 mb-4">Growth</h3>
                    <p class="text-gray-600">
                        Support a growing platform that's becoming the go-to solution for application monitoring.
                    </p>
                </div>

                <div class="text-center">
                    <div class="w-20 h-20 bg-indigo-100 rounded-full flex items-center justify-center mx-auto mb-6">
                        <i class="fas fa-star text-3xl text-indigo-600"></i>
                    </div>
                    <h3 class="text-xl font-semibold text-gray-900 mb-4">Exclusive Benefits</h3>
                    <p class="text-gray-600">
                        Enjoy special perks and early access to new features and announcements.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- Sponsorship Tiers Section -->
    <section id="sponsorship-tiers" class="py-20 bg-gray-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mb-4">
                    Sponsorship Tiers
                </h2>
                <p class="text-xl text-gray-600 max-w-2xl mx-auto">
                    Choose the sponsorship level that best fits your company's goals and budget.
                </p>
            </div>

            <div class="grid md:grid-cols-3 gap-8">
                <!-- Community Supporter -->
                <div class="bg-white rounded-xl shadow-sm border-2 border-gray-200 p-8">
                    <div class="text-center mb-8">
                        <div class="w-16 h-16 bg-green-500 rounded-lg flex items-center justify-center mx-auto mb-4">
                            <i class="fas fa-leaf text-2xl text-white"></i>
                        </div>
                        <h3 class="text-2xl font-bold text-gray-900 mb-2">Community Supporter</h3>
                        <p class="text-gray-600">Perfect for startups and small companies</p>
                    </div>

                    <div class="space-y-4 mb-8">
                        <div class="flex items-center">
                            <i class="fas fa-check text-green-500 mr-3"></i>
                            <span class="text-gray-700">Logo on sponsors page</span>
                        </div>
                        <div class="flex items-center">
                            <i class="fas fa-check text-green-500 mr-3"></i>
                            <span class="text-gray-700">Company description</span>
                        </div>
                        <div class="flex items-center">
                            <i class="fas fa-check text-green-500 mr-3"></i>
                            <span class="text-gray-700">Social media recognition</span>
                        </div>
                        <div class="flex items-center">
                            <i class="fas fa-check text-green-500 mr-3"></i>
                            <span class="text-gray-700">Quarterly newsletter mention</span>
                        </div>
                    </div>

                    <div class="text-center">
                        <p class="text-2xl font-bold text-gray-900 mb-4">$100/month</p>
                        <a href="/contact?subject=sponsorship&tier=community"
                           class="inline-block bg-green-500 text-white px-6 py-3 rounded-lg font-medium hover:bg-green-600 transition-colors w-full">
                            Become a Community Supporter
                        </a>
                    </div>
                </div>

                <!-- Featured Sponsor -->
                <div class="bg-white rounded-xl shadow-lg border-2 border-blue-500 p-8 relative">
                    <div class="absolute -top-4 left-1/2 transform -translate-x-1/2">
                        <span
                            class="bg-blue-500 text-white px-4 py-2 rounded-full text-sm font-semibold">Most Popular</span>
                    </div>

                    <div class="text-center mb-8">
                        <div class="w-16 h-16 bg-blue-500 rounded-lg flex items-center justify-center mx-auto mb-4">
                            <i class="fas fa-star text-2xl text-white"></i>
                        </div>
                        <h3 class="text-2xl font-bold text-gray-900 mb-2">Featured Sponsor</h3>
                        <p class="text-gray-600">Great for growing companies</p>
                    </div>

                    <div class="space-y-4 mb-8">
                        <div class="flex items-center">
                            <i class="fas fa-check text-green-500 mr-3"></i>
                            <span class="text-gray-700">Everything in Community Supporter</span>
                        </div>
                        <div class="flex items-center">
                            <i class="fas fa-check text-green-500 mr-3"></i>
                            <span class="text-gray-700">Logo on landing page</span>
                        </div>
                        <div class="flex items-center">
                            <i class="fas fa-check text-green-500 mr-3"></i>
                            <span class="text-gray-700">Dedicated sponsor spotlight</span>
                        </div>
                        <div class="flex items-center">
                            <i class="fas fa-check text-green-500 mr-3"></i>
                            <span class="text-gray-700">Monthly blog feature</span>
                        </div>
                        <div class="flex items-center">
                            <i class="fas fa-check text-green-500 mr-3"></i>
                            <span class="text-gray-700">Priority support access</span>
                        </div>
                    </div>

                    <div class="text-center">
                        <p class="text-2xl font-bold text-gray-900 mb-4">$500/month</p>
                        <a href="/contact?subject=sponsorship&tier=featured"
                           class="inline-block bg-blue-500 text-white px-6 py-3 rounded-lg font-medium hover:bg-blue-600 transition-colors w-full">
                            Become a Featured Sponsor
                        </a>
                    </div>
                </div>

                <!-- Premium Partner -->
                <div class="bg-white rounded-xl shadow-sm border-2 border-purple-500 p-8">
                    <div class="text-center mb-8">
                        <div class="w-16 h-16 bg-purple-500 rounded-lg flex items-center justify-center mx-auto mb-4">
                            <i class="fas fa-crown text-2xl text-white"></i>
                        </div>
                        <h3 class="text-2xl font-bold text-gray-900 mb-2">Premium Partner</h3>
                        <p class="text-gray-600">For established companies</p>
                    </div>

                    <div class="space-y-4 mb-8">
                        <div class="flex items-center">
                            <i class="fas fa-check text-green-500 mr-3"></i>
                            <span class="text-gray-700">Everything in Featured Sponsor</span>
                        </div>
                        <div class="flex items-center">
                            <i class="fas fa-check text-green-500 mr-3"></i>
                            <span class="text-gray-700">Top placement on all pages</span>
                        </div>
                        <div class="flex items-center">
                            <i class="fas fa-check text-green-500 mr-3"></i>
                            <span class="text-gray-700">Custom integration showcase</span>
                        </div>
                        <div class="flex items-center">
                            <i class="fas fa-check text-green-500 mr-3"></i>
                            <span class="text-gray-700">Quarterly strategy calls</span>
                        </div>
                        <div class="flex items-center">
                            <i class="fas fa-check text-green-500 mr-3"></i>
                            <span class="text-gray-700">Exclusive event invitations</span>
                        </div>
                    </div>

                    <div class="text-center">
                        <p class="text-2xl font-bold text-gray-900 mb-4">$1,000/month</p>
                        <a href="/contact?subject=sponsorship&tier=premium"
                           class="inline-block bg-purple-500 text-white px-6 py-3 rounded-lg font-medium hover:bg-purple-600 transition-colors w-full">
                            Become a Premium Partner
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
