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
                    <p class="text-sm text-gray-600">$10/month</p>
                </div>

                <div class="text-center p-6 bg-gray-50 rounded-lg">
                    <div class="w-16 h-16 bg-blue-500 rounded-lg flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-star text-2xl text-white"></i>
                    </div>
                    <h3 class="text-lg font-semibold text-gray-900 mb-2">Featured Sponsor</h3>
                    <p class="text-sm text-gray-600">$50/month</p>
                </div>

                <div class="text-center p-6 bg-gray-50 rounded-lg">
                    <div class="w-16 h-16 bg-purple-500 rounded-lg flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-crown text-2xl text-white"></i>
                    </div>
                    <h3 class="text-lg font-semibold text-gray-900 mb-2">Premium Partner</h3>
                    <p class="text-sm text-gray-600">$100/month</p>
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
                @forelse($sponsors->where('tier', 'premium') as $sponsor)
                    <x-sponsor.sponsor-card :sponsor="$sponsor"/>
                @empty
                    <div class="col-span-full text-center py-12">
                        <div class="bg-white p-8 rounded-xl shadow-sm border-2 border-dashed border-purple-200">
                            <div class="w-24 h-24 bg-purple-50 rounded-lg flex items-center justify-center mx-auto mb-6">
                                <i class="fas fa-crown text-3xl text-purple-400"></i>
                            </div>
                            <h3 class="text-xl font-semibold text-gray-900 mb-2">No Premium Partners Yet</h3>
                            <p class="text-gray-600 mb-4">Be the first to become a Premium Partner!</p>
                            <a href="{{ route('sponsor') }}" class="inline-block bg-purple-500 text-white px-6 py-3 rounded-lg font-medium hover:bg-purple-600 transition-colors">
                                Become a Premium Partner
                            </a>
                        </div>
                    </div>
                @endforelse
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
                @forelse($sponsors->where('tier', 'featured') as $sponsor)
                    <x-sponsor.sponsor-card :sponsor="$sponsor"/>
                @empty
                    <div class="col-span-full text-center py-12">
                        <div class="bg-white p-8 rounded-xl shadow-sm border-2 border-dashed border-blue-200">
                            <div class="w-24 h-24 bg-blue-50 rounded-lg flex items-center justify-center mx-auto mb-6">
                                <i class="fas fa-star text-3xl text-blue-400"></i>
                            </div>
                            <h3 class="text-xl font-semibold text-gray-900 mb-2">No Featured Sponsors Yet</h3>
                            <p class="text-gray-600 mb-4">Be the first to become a Featured Sponsor!</p>
                            <a href="{{ route('sponsor') }}" class="inline-block bg-blue-500 text-white px-6 py-3 rounded-lg font-medium hover:bg-blue-600 transition-colors">
                                Become a Featured Sponsor
                            </a>
                        </div>
                    </div>
                @endforelse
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
                @forelse($sponsors->where('tier', 'community') as $sponsor)
                    <x-sponsor.sponsor-card :sponsor="$sponsor"/>
                @empty
                    <div class="col-span-full text-center py-12">
                        <div class="bg-white p-8 rounded-xl shadow-sm border-2 border-dashed border-green-200">
                            <div class="w-24 h-24 bg-green-50 rounded-lg flex items-center justify-center mx-auto mb-6">
                                <i class="fas fa-leaf text-3xl text-green-400"></i>
                            </div>
                            <h3 class="text-xl font-semibold text-gray-900 mb-2">No Community Supporters Yet</h3>
                            <p class="text-gray-600 mb-4">Be the first to become a Community Supporter!</p>
                            <a href="{{ route('sponsor') }}" class="inline-block bg-green-500 text-white px-6 py-3 rounded-lg font-medium hover:bg-green-600 transition-colors">
                                Become a Community Supporter
                            </a>
                        </div>
                    </div>
                @endforelse
            </div>
        </div>
    </section>
    <x-cta/>
@endsection¬
