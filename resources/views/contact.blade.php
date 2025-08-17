@extends('layout.app')
@section('content')
    <!-- Hero Section -->
    <section class="bg-gradient-to-br from-blue-600 to-blue-800 text-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-24">
            <div class="text-center">
                <h1 class="text-4xl md:text-6xl font-bold mb-6">
                    Get in Touch
                </h1>
                <p class="text-xl md:text-2xl mb-8 text-blue-100 max-w-3xl mx-auto">
                    Have questions about LogArc? Need help with integration? Want to become a sponsor? We'd love to hear from you.
                </p>
            </div>
        </div>
    </section>

    <!-- Contact Form Section -->
    <section class="py-20 bg-white">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mb-4">
                    Send Us a Message
                </h2>
                <p class="text-xl text-gray-600 max-w-2xl mx-auto">
                    Fill out the form below and we'll get back to you as soon as possible.
                </p>
            </div>

            <!-- Contact Form -->
            <div class="bg-white rounded-xl p-8 shadow-sm">
                <h3 class="text-2xl font-bold text-gray-900 mb-6 text-center">Send us a Message</h3>

                <!-- Demo Error Alert -->
                <div class="mb-6 p-4 bg-red-50 border border-red-200 rounded-lg">
                    <div class="flex">
                        <div class="flex-shrink-0">
                            <i class="fas fa-exclamation-circle text-red-400"></i>
                        </div>
                        <div class="ml-3">
                            <h3 class="text-sm font-medium text-red-800">
                                There were 3 error(s) with your submission:
                            </h3>
                            <div class="mt-2 text-sm text-red-700">
                                <ul class="list-disc pl-5 space-y-1">
                                    <li>The name field is required.</li>
                                    <li>The email field must be a valid email address.</li>
                                    <li>The message field is required.</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Demo Success Alert -->
                <div class="mb-6 p-4 bg-green-50 border border-green-200 rounded-lg">
                    <div class="flex">
                        <div class="flex-shrink-0">
                            <i class="fas fa-check-circle text-green-400"></i>
                        </div>
                        <div class="ml-3">
                            <p class="text-sm font-medium text-green-800">
                                Thank you! Your message has been sent successfully. We'll get back to you within 24 hours.
                            </p>
                        </div>
                    </div>
                </div>

                <form class="space-y-6">
                    <div class="grid md:grid-cols-2 gap-6">
                        <div>
                            <label for="first_name" class="block text-sm font-medium text-gray-700 mb-2">First Name</label>
                            <input type="text" id="first_name" name="first_name" required class="w-full px-4 py-3 border border-red-300 bg-red-50 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-red-500 transition-colors" placeholder="Enter your first name">
                            <p class="mt-1 text-sm text-red-600">The name field is required.</p>
                        </div>
                        <div>
                            <label for="last_name" class="block text-sm font-medium text-gray-700 mb-2">Last Name</label>
                            <input type="text" id="last_name" name="last_name" required class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors" placeholder="Enter your last name">
                        </div>
                    </div>

                    <div>
                        <label for="email" class="block text-sm font-medium text-gray-700 mb-2">Email Address</label>
                        <input type="email" id="email" name="email" required class="w-full px-4 py-3 border border-red-300 bg-red-50 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-red-500 transition-colors" placeholder="Enter your email address">
                        <p class="mt-1 text-sm text-red-600">The email field must be a valid email address.</p>
                    </div>

                    <div>
                        <label for="company" class="block text-sm font-medium text-gray-700 mb-2">Company (Optional)</label>
                        <input type="text" id="company" name="company" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors" placeholder="Enter your company name">
                    </div>

                    <div>
                        <label for="subject" class="block text-sm font-medium text-gray-700 mb-2">Subject</label>
                        <select id="subject" name="subject" required class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors">
                            <option value="">Select a subject</option>
                            <option value="general">General Inquiry</option>
                            <option value="support">Technical Support</option>
                            <option value="integration">Integration Help</option>
                            <option value="sponsorship">Sponsorship Opportunity</option>
                            <option value="partnership">Partnership Inquiry</option>
                            <option value="feedback">Feedback & Suggestions</option>
                            <option value="other">Other</option>
                        </select>
                    </div>

                    <div>
                        <label for="message" class="block text-sm font-medium text-gray-700 mb-2">Message</label>
                        <textarea id="message" name="message" rows="6" required class="w-full px-4 py-3 border border-red-300 bg-red-50 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-red-500 transition-colors" placeholder="Tell us how we can help you..."></textarea>
                        <p class="mt-1 text-sm text-red-600">The message field is required.</p>
                    </div>
                    <x-turnstile />

                    <div class="text-center">
                        <button type="submit" class="bg-blue-600 text-white px-8 py-4 rounded-lg text-lg font-semibold hover:bg-blue-700 transition-colors">
                            Send Message
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </section>

    <!-- Contact Information Section -->
    <section class="py-20 bg-gray-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mb-4">
                    Other Ways to Reach Us
                </h2>
                <p class="text-xl text-gray-600 max-w-2xl mx-auto">
                    Prefer a different method of communication? Here are other ways to get in touch.
                </p>
            </div>

            <div class="grid md:grid-cols-3 gap-8">
                <div class="bg-white p-8 rounded-xl shadow-sm text-center">
                    <div class="w-16 h-16 bg-blue-600 rounded-lg flex items-center justify-center mx-auto mb-6">
                        <i class="fas fa-envelope text-2xl text-white"></i>
                    </div>
                    <h3 class="text-xl font-semibold text-gray-900 mb-4">Email Us</h3>
                    <p class="text-gray-600 mb-4">
                        Send us an email for general inquiries and support.
                    </p>
                    <a href="mailto:hello@logarc.com" class="text-blue-600 hover:text-blue-800 font-medium">
                        hello@logarc.com
                    </a>
                </div>

                <div class="bg-white p-8 rounded-xl shadow-sm text-center">
                    <div class="w-16 h-16 bg-green-500 rounded-lg flex items-center justify-center mx-auto mb-6">
                        <i class="fab fa-github text-2xl text-white"></i>
                    </div>
                    <h3 class="text-xl font-semibold text-gray-900 mb-4">GitHub</h3>
                    <p class="text-gray-600 mb-4">
                        Report issues, request features, or contribute to our open-source project.
                    </p>
                    <a href="https://github.com/logarc" class="text-blue-600 hover:text-blue-800 font-medium">
                        github.com/logarc
                    </a>
                </div>

                <div class="bg-white p-8 rounded-xl shadow-sm text-center">
                    <div class="w-16 h-16 bg-purple-500 rounded-lg flex items-center justify-center mx-auto mb-6">
                        <i class="fab fa-discord text-2xl text-white"></i>
                    </div>
                    <h3 class="text-xl font-semibold text-gray-900 mb-4">Discord Community</h3>
                    <p class="text-gray-600 mb-4">
                        Join our community for real-time discussions and support.
                    </p>
                    <a href="https://discord.gg/logarc" class="text-blue-600 hover:text-blue-800 font-medium">
                        discord.gg/logarc
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- FAQ Section -->
    <div class="max-w-4xl mx-auto">
        <div class="bg-white rounded-xl p-8 shadow-sm">
            <h3 class="text-2xl font-bold text-gray-900 mb-6 text-center">Frequently Asked Questions</h3>
            <div class="space-y-4">
                <!-- FAQ Item 1 -->
                <div class="border border-gray-200 rounded-lg">
                    <button class="w-full px-6 py-4 text-left flex items-center justify-between hover:bg-gray-50 transition-colors" onclick="toggleFAQ(1)">
                        <span class="font-semibold text-gray-900">How do I get started with LogArc?</span>
                        <i class="fas fa-chevron-down text-gray-500 transition-transform" id="faq-icon-1"></i>
                    </button>
                    <div class="px-6 pb-4 hidden" id="faq-content-1">
                        <p class="text-gray-600">Getting started is easy! Simply register a project, get your API key, and start sending logs via our REST API. Check out our documentation for detailed integration guides.</p>
                    </div>
                </div>

                <!-- FAQ Item 2 -->
                <div class="border border-gray-200 rounded-lg">
                    <button class="w-full px-6 py-4 text-left flex items-center justify-between hover:bg-gray-50 transition-colors" onclick="toggleFAQ(2)">
                        <span class="font-semibold text-gray-900">Is LogArc really free forever?</span>
                        <i class="fas fa-chevron-down text-gray-500 transition-transform" id="faq-icon-2"></i>
                    </button>
                    <div class="px-6 pb-4 hidden" id="faq-content-2">
                        <p class="text-gray-600">Yes! LogArc is 100% free forever with no hidden costs. We're committed to keeping powerful logging accessible to all developers through community support and sponsorships.</p>
                    </div>
                </div>

                <!-- FAQ Item 3 -->
                <div class="border border-gray-200 rounded-lg">
                    <button class="w-full px-6 py-4 text-left flex items-center justify-between hover:bg-gray-50 transition-colors" onclick="toggleFAQ(3)">
                        <span class="font-semibold text-gray-900">What frameworks does LogArc support?</span>
                        <i class="fas fa-chevron-down text-gray-500 transition-transform" id="faq-icon-3"></i>
                    </button>
                    <div class="px-6 pb-4 hidden" id="faq-content-3">
                        <p class="text-gray-600">Currently, LogArc has full native support for Laravel applications. We're actively working on support for Node.js, Python, and other popular frameworks. Any application can use our REST API.</p>
                    </div>
                </div>

                <!-- FAQ Item 4 -->
                <div class="border border-gray-200 rounded-lg">
                    <button class="w-full px-6 py-4 text-left flex items-center justify-between hover:bg-gray-50 transition-colors" onclick="toggleFAQ(4)">
                        <span class="font-semibold text-gray-900">How can I contribute to LogArc?</span>
                        <i class="fas fa-chevron-down text-gray-500 transition-transform" id="faq-icon-4"></i>
                    </button>
                    <div class="px-6 pb-4 hidden" id="faq-content-4">
                        <p class="text-gray-600">We welcome contributions! You can contribute code, report bugs, suggest features, or become a sponsor. Check out our GitHub repository for contribution guidelines and development setup.</p>
                    </div>
                </div>

                <!-- FAQ Item 5 -->
                <div class="border border-gray-200 rounded-lg">
                    <button class="w-full px-6 py-4 text-left flex items-center justify-between hover:bg-gray-50 transition-colors" onclick="toggleFAQ(5)">
                        <span class="font-semibold text-gray-900">What's the difference between LogArc and other logging services?</span>
                        <i class="fas fa-chevron-down text-gray-500 transition-transform" id="faq-icon-5"></i>
                    </button>
                    <div class="px-6 pb-4 hidden" id="faq-content-5">
                        <p class="text-gray-600">LogArc is completely free, open-source, and community-driven. Unlike paid services, we focus on simplicity, performance, and giving developers full control over their logging infrastructure.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- JavaScript for FAQ functionality -->
    <script>
        function toggleFAQ(id) {
            const content = document.getElementById(`faq-content-${id}`);
            const icon = document.getElementById(`faq-icon-${id}`);

            if (content.classList.contains('hidden')) {
                // Show content
                content.classList.remove('hidden');
                icon.style.transform = 'rotate(180deg)';
            } else {
                // Hide content
                content.classList.add('hidden');
                icon.style.transform = 'rotate(0deg)';
            }
        }
    </script>

@endsection
