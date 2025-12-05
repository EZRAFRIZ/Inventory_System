<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Shine and Smile Dental Supply - Inventory Management</title>

    <script src="https://cdn.tailwindcss.com"></script>

    <script src="https://unpkg.com/lucide@latest"></script>

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Inter', 'sans-serif'],
                    },
                    colors: {
                        'primary-mint': '#34D399',
                        'secondary-mint': '#6EE7B7',
                        'light-bg': '#FFFFFF',
                        'dark-text': '#1F2937',
                    },
                    boxShadow: {
                        '3xl': '0 35px 60px -15px rgba(0, 0, 0, 0.3)',
                    }
                }
            }
        }
    </script>
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background-color: #FFFFFF;
        }
        .container {
            max-width: 1280px;
        }
        .feature-icon {
            stroke-width: 1.5;
        }
    </style>
</head>
<body class="bg-light-bg text-dark-text min-h-screen">

    <div class="container mx-auto px-4 sm:px-6 lg:px-8">

        <header class="py-6 flex justify-between items-center">
            <div class="flex items-center space-x-2">
                <svg class="w-8 h-8 text-primary-mint" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M8 12h8" />
                </svg>
                <span class="text-2xl font-extrabold text-dark-text tracking-tight">Shine & Smile Inventory Supply Management</span>
            </div>


            @if (Route::has('login'))
                <nav class="space-x-4 flex items-center">
                    @auth

                        <a href="{{ url('/dashboard') }}" class="inline-block px-4 py-2 text-sm font-semibold text-primary-mint border-2 border-primary-mint rounded-xl hover:bg-primary-mint hover:text-white transition duration-200">
                            Dashboard
                        </a>
                    @else

                        <a href="{{ route('login') }}" class="inline-block px-4 py-2 text-sm font-semibold text-primary-mint border-2 border-primary-mint rounded-xl hover:bg-primary-mint hover:text-white transition duration-200">
                            Log In
                        </a>
                        @if (Route::has('register'))
                            <a href="{{ route('register') }}" class="inline-block px-4 py-2 text-sm font-semibold rounded-xl text-white bg-primary-mint shadow-md hover:bg-secondary-mint transition duration-200">
                                Register
                            </a>
                        @endif
                    @endauth
                </nav>
            @endif
        </header>


        <main class="pt-16 pb-24 lg:pt-32 lg:pb-40 text-center">
            <h1 class="text-5xl sm:text-6xl lg:text-7xl font-extrabold tracking-tight text-dark-text">
                Inventory for Dental <span class="text-primary-mint">Excellence.</span>
            </h1>
            <p class="mt-6 text-lg sm:text-xl text-gray-600 max-w-3xl mx-auto">
                The Shine and Smile Inventory System efficiently tracks and manages stock levels, ensuring the availability of products with a focus on user-friendly simplicity for quick updates and reporting.
            </p>

            <div class="mt-10 flex flex-col sm:flex-row justify-center space-y-4 sm:space-y-0 sm:space-x-4">

                @if (Route::has('register'))
                    <a href="{{ route('register') }}" class="inline-flex items-center justify-center px-8 py-3 border border-transparent text-base font-semibold rounded-xl text-white bg-primary-mint shadow-lg hover:bg-secondary-mint transition duration-200 transform hover:scale-[1.02]">
                        Start Your Free Trial
                    </a>
                @endif
                <a href="#demo" class="inline-flex items-center justify-center px-8 py-3 border border-gray-300 text-base font-semibold rounded-xl text-dark-text bg-white hover:bg-gray-100 transition duration-200">
                    View a Demo
                </a>
            </div>

            <div class="mt-20">
                <div class="bg-white rounded-2xl shadow-xl overflow-hidden border border-gray-200 max-w-5xl mx-auto p-4 sm:p-6 lg:p-8">
                    <div class="text-left text-sm text-gray-500 mb-4 flex space-x-2">
                        <span class="bg-red-400 h-3 w-3 rounded-full"></span>
                        <span class="bg-yellow-400 h-3 w-3 rounded-full"></span>
                        <span class="bg-green-400 h-3 w-3 rounded-full"></span>
                    </div>

                    <div class="h-64 sm:h-96 w-full bg-light-bg rounded-lg border-2 border-dashed border-gray-200 p-4 sm:p-6 lg:p-8">
                        <div class="flex justify-between items-center mb-6 border-b pb-4">
                            <h3 class="text-xl font-bold text-dark-text flex items-center">
                                <i data-lucide="layout-dashboard" class="w-5 h-5 mr-2 text-primary-mint"></i>
                                Current Inventory Snapshot
                            </h3>
                            <button class="text-sm font-medium text-gray-500 hover:text-primary-mint transition duration-150 flex items-center">
                                <i data-lucide="eye" class="w-4 h-4 mr-1"></i>
                                View Full Report
                            </button>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

                            <div class="bg-gray-50 p-4 rounded-xl shadow-sm border border-gray-100">
                                <div class="flex items-center justify-between">
                                    <p class="text-sm text-gray-500 font-medium">Total Unique Items</p>
                                    <i data-lucide="package-search" class="w-5 h-5 text-primary-mint"></i>
                                </div>
                                <p class="text-3xl font-extrabold mt-2 text-dark-text">145</p>
                                <p class="text-xs text-gray-400 mt-1">Products currently tracked</p>
                            </div>

                            <div class="bg-red-50 p-4 rounded-xl shadow-sm border border-red-100">
                                <div class="flex items-center justify-between">
                                    <p class="text-sm text-red-600 font-medium">Low Stock Alerts</p>
                                    <i data-lucide="alert-triangle" class="w-5 h-5 text-red-500"></i>
                                </div>
                                <p class="text-3xl font-extrabold mt-2 text-red-600">7</p>
                                <p class="text-xs text-red-400 mt-1">Items needing immediate reorder</p>
                            </div>

                            <div class="bg-yellow-50 p-4 rounded-xl shadow-sm border border-yellow-100">
                                <div class="flex items-center justify-between">
                                    <p class="text-sm text-yellow-600 font-medium">Expiring Next 30 Days</p>
                                    <i data-lucide="calendar-x" class="w-5 h-5 text-yellow-500"></i>
                                </div>
                                <p class="text-3xl font-extrabold mt-2 text-yellow-600">3</p>
                                <p class="text-xs text-yellow-400 mt-1">Batches approaching expiry</p>
                            </div>
                        </div>

                        <div class="mt-6">
                            <h4 class="text-lg font-semibold text-dark-text mb-2">Top 5 Stock Levels (Simulated)</h4>
                            <ul class="space-y-1 text-sm text-gray-600">
                                <li class="flex justify-between items-center py-1 border-b border-gray-100">
                                    <span>Composite Resin (A2 Shade)</span>
                                    <span class="font-medium text-primary-mint">12 Units</span>
                                </li>
                                <li class="flex justify-between items-center py-1 border-b border-gray-100">
                                    <span>Disposable Exam Gloves (L)</span>
                                    <span class="font-medium">45 Boxes</span>
                                </li>
                                <li class="flex justify-between items-center py-1 border-b border-gray-100">
                                    <span>Fluoride Varnish</span>
                                    <span class="font-medium">200 Doses</span>
                                </li>
                                <li class="flex justify-between items-center py-1 border-b border-gray-100">
                                    <span>Sterilization Pouches (Medium)</span>
                                    <span class="font-medium">10 Boxes</span>
                                </li>
                                <li class="flex justify-between items-center py-1">
                                    <span>Anesthetic Cartridges (2%)</span>
                                    <span class="font-medium text-red-500">2 Boxes (LOW)</span>
                                </li>
                            </ul>
                        </div>
                    </div>

                </div>
            </div>
        </main>

        <section class="py-20">
            <h2 class="text-3xl font-bold text-center mb-16">Features Designed for <span class="text-primary-mint">Modern Practices</span></h2>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-10">
                <div class="bg-white p-8 rounded-xl shadow-md border border-gray-100 transform hover:shadow-lg transition duration-300">
                    <div class="bg-primary-mint/10 p-3 rounded-xl inline-block mb-4">
                        <i data-lucide="scan" class="feature-icon w-6 h-6 text-primary-mint"></i>
                    </div>
                    <h3 class="text-xl font-semibold mb-3 text-dark-text">Real-Time Visibility</h3>
                    <p class="text-gray-600">
                        Instantly know the exact location and quantity of every dental item, from burs to bonding agents, across all storage locations.
                    </p>
                </div>

                <div class="bg-white p-8 rounded-xl shadow-md border border-gray-100 transform hover:shadow-lg transition duration-300">
                    <div class="bg-primary-mint/10 p-3 rounded-xl inline-block mb-4">
                        <i data-lucide="bell-ring" class="feature-icon w-6 h-6 text-primary-mint"></i>
                    </div>
                    <h3 class="text-xl font-semibold mb-3 text-dark-text">Smart Low-Stock Alerts</h3>
                    <p class="text-gray-600">
                        Set custom minimum stock levels for critical supplies and receive automated alerts before you run out.
                    </p>
                </div>

                <div class="bg-white p-8 rounded-xl shadow-md border border-gray-100 transform hover:shadow-lg transition duration-300">
                    <div class="bg-primary-mint/10 p-3 rounded-xl inline-block mb-4">
                        <i data-lucide="bar-chart-3" class="feature-icon w-6 h-6 text-primary-mint"></i>
                    </div>
                    <h3 class="text-xl font-semibold mb-3 text-dark-text">Expiration Tracking & Analytics</h3>
                    <p class="text-gray-600">
                        Generate comprehensive reports on inventory turnover and track expiration dates to minimize costly waste.
                    </p>
                </div>

            </div>
        </section>

    </div>

    <footer class="bg-white border-t border-gray-200 mt-12 py-8">
        <div class="container mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <p class="text-sm text-gray-500">
                &copy; 2025 Shine & Smile Supply Manager. All rights reserved. | <a href="#" class="hover:underline">Privacy Policy</a>
            </p>
            <p class="mt-1 text-xs text-gray-400">
                Inventory solutions tailored for dental professionals.
            </p>
        </div>
    </footer>

    <script>
        lucide.createIcons();
    </script>
</body>
</html>
