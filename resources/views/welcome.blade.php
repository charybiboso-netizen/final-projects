<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'CleanSwift') }} - Professional Laundry Services</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700,800&display=swap" rel="stylesheet" />
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @endif
</head>
<body class="font-sans antialiased text-gray-900">
    <div class="min-h-screen bg-white">
        <header class="border-b border-gray-100">
            <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex items-center justify-between h-16">
                    <a href="/" class="flex items-center gap-2">
                        <svg class="w-7 h-7 text-blue-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 21l-6-4.5V8l6-4.5L18 8v8.5L12 21z"/><path d="M12 12l3-2.25M12 12l-3-2.25M12 12v4.5"/></svg>
                        <span class="text-xl font-bold tracking-tight">Clean<span class="text-blue-600">Swift</span></span>
                    </a>
                    <nav class="hidden md:flex items-center gap-6">
                        <a href="#services" class="text-sm text-gray-500 hover:text-gray-900 transition">Services</a>
                        <a href="#how-it-works" class="text-sm text-gray-500 hover:text-gray-900 transition">How It Works</a>
                        <a href="#pricing" class="text-sm text-gray-500 hover:text-gray-900 transition">Pricing</a>
                        @if (Route::has('login'))
                            @auth
                                <a href="{{ url('/dashboard') }}" class="text-sm font-medium text-white bg-blue-600 px-4 py-2 rounded-lg hover:bg-blue-700 transition">Dashboard</a>
                            @else
                                <a href="{{ route('login') }}" class="text-sm text-gray-500 hover:text-gray-900 transition">Log in</a>
                                @if (Route::has('register'))
                                    <a href="{{ route('register') }}" class="text-sm font-medium text-white bg-blue-600 px-4 py-2 rounded-lg hover:bg-blue-700 transition">Sign up</a>
                                @endif
                            @endauth
                        @endif
                    </nav>
                    <button class="md:hidden p-2" onclick="document.getElementById('menu').classList.toggle('hidden')">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
                    </button>
                </div>
            </div>
            <div id="menu" class="hidden md:hidden border-t border-gray-100 bg-white">
                <div class="px-4 py-3 space-y-2">
                    <a href="#services" class="block text-sm text-gray-600 py-1">Services</a>
                    <a href="#how-it-works" class="block text-sm text-gray-600 py-1">How It Works</a>
                    <a href="#pricing" class="block text-sm text-gray-600 py-1">Pricing</a>
                    @auth
                        <a href="{{ url('/dashboard') }}" class="block text-sm font-medium text-white bg-blue-600 px-4 py-2 rounded text-center">Dashboard</a>
                    @else
                        <a href="{{ route('login') }}" class="block text-sm text-gray-600 py-1">Log in</a>
                        <a href="{{ route('register') }}" class="block text-sm font-medium text-white bg-blue-600 px-4 py-2 rounded text-center">Sign up</a>
                    @endauth
                </div>
            </div>
        </header>

        <section class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-20 lg:py-28">
            <div class="max-w-3xl mx-auto text-center">
                <h1 class="text-4xl sm:text-5xl lg:text-6xl font-extrabold tracking-tight leading-tight">
                    Fresh Laundry,<br>
                    <span class="text-blue-600">Delivered to Your Door</span>
                </h1>
                <p class="mt-4 text-lg sm:text-xl text-gray-500 max-w-xl mx-auto leading-relaxed">
                    Professional laundry care with free pickup and delivery. 
                    We wash, dry, fold, and iron — so you don't have to.
                </p>
                <div class="mt-8 flex flex-col sm:flex-row gap-3 justify-center">
                    @if (Route::has('register'))
                        <a href="{{ route('register') }}" class="bg-blue-600 text-white px-6 py-3 rounded-lg font-semibold hover:bg-blue-700 transition shadow-sm">Book a Pickup</a>
                    @endif
                    <a href="#how-it-works" class="border border-gray-300 text-gray-700 px-6 py-3 rounded-lg font-semibold hover:border-gray-400 transition">How It Works</a>
                </div>
                <div class="mt-12 flex items-center justify-center gap-6 sm:gap-10 text-gray-400 text-sm">
                    <div class="text-center"><div class="text-2xl font-bold text-gray-900">10K+</div><div>Happy Customers</div></div>
                    <div class="w-px h-10 bg-gray-200"></div>
                    <div class="text-center"><div class="text-2xl font-bold text-gray-900">50K+</div><div>Loads Washed</div></div>
                    <div class="w-px h-10 bg-gray-200"></div>
                    <div class="text-center"><div class="text-2xl font-bold text-gray-900">4.9</div><div>Avg. Rating</div></div>
                </div>
            </div>
        </section>

        <section id="services" class="border-t border-gray-100">
            <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-20 lg:py-24">
                <div class="text-center mb-12">
                    <h2 class="text-3xl font-bold tracking-tight">Our Services</h2>
                    <p class="mt-2 text-gray-500">Professional care for every fabric</p>
                </div>
                <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-4">
                    <div class="bg-gray-50 rounded-xl p-6 hover:bg-blue-50 transition">
                        <h3 class="font-semibold">Wash & Fold</h3>
                        <p class="mt-1 text-sm text-gray-500 leading-relaxed">Machine washed with care, neatly folded and ready to wear.</p>
                    </div>
                    <div class="bg-gray-50 rounded-xl p-6 hover:bg-indigo-50 transition">
                        <h3 class="font-semibold">Wash & Iron</h3>
                        <p class="mt-1 text-sm text-gray-500 leading-relaxed">Complete care with professional pressing for a crisp finish.</p>
                    </div>
                    <div class="bg-gray-50 rounded-xl p-6 hover:bg-purple-50 transition">
                        <h3 class="font-semibold">Dry Cleaning</h3>
                        <p class="mt-1 text-sm text-gray-500 leading-relaxed">Expert care for delicate fabrics, suits, and special garments.</p>
                    </div>
                    <div class="bg-gray-50 rounded-xl p-6 hover:bg-green-50 transition">
                        <h3 class="font-semibold">Express Service</h3>
                        <p class="mt-1 text-sm text-gray-500 leading-relaxed">Same-day turnaround for urgent laundry needs.</p>
                    </div>
                </div>
            </div>
        </section>

        <section id="how-it-works" class="bg-gray-50 border-t border-gray-100">
            <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-20 lg:py-24">
                <div class="text-center mb-12">
                    <h2 class="text-3xl font-bold tracking-tight">How It Works</h2>
                    <p class="mt-2 text-gray-500">Clean laundry in four simple steps</p>
                </div>
                <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-6">
                    <div class="text-center">
                        <div class="w-12 h-12 bg-blue-600 text-white rounded-xl flex items-center justify-center text-lg font-bold mx-auto">1</div>
                        <h3 class="mt-3 font-semibold">Schedule Pickup</h3>
                        <p class="mt-1 text-sm text-gray-500 leading-relaxed">Pick a date and time. We'll come to your door.</p>
                    </div>
                    <div class="text-center">
                        <div class="w-12 h-12 bg-indigo-600 text-white rounded-xl flex items-center justify-center text-lg font-bold mx-auto">2</div>
                        <h3 class="mt-3 font-semibold">We Pick Up</h3>
                        <p class="mt-1 text-sm text-gray-500 leading-relaxed">Our staff picks up your laundry bag.</p>
                    </div>
                    <div class="text-center">
                        <div class="w-12 h-12 bg-purple-600 text-white rounded-xl flex items-center justify-center text-lg font-bold mx-auto">3</div>
                        <h3 class="mt-3 font-semibold">We Clean</h3>
                        <p class="mt-1 text-sm text-gray-500 leading-relaxed">Professional washing, drying, and folding.</p>
                    </div>
                    <div class="text-center">
                        <div class="w-12 h-12 bg-green-600 text-white rounded-xl flex items-center justify-center text-lg font-bold mx-auto">4</div>
                        <h3 class="mt-3 font-semibold">Enjoy</h3>
                        <p class="mt-1 text-sm text-gray-500 leading-relaxed">Fresh laundry delivered back to your door.</p>
                    </div>
                </div>
            </div>
        </section>

        <section id="pricing" class="border-t border-gray-100">
            <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-20 lg:py-24">
                <div class="text-center mb-12">
                    <h2 class="text-3xl font-bold tracking-tight">Simple Pricing</h2>
                    <p class="mt-2 text-gray-500">No hidden fees. Pay only for what you need.</p>
                </div>
                <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-4">
                    <div class="border border-gray-200 rounded-xl p-6 hover:border-blue-400 transition">
                        <div class="text-xs font-semibold text-blue-600 uppercase tracking-wider">Wash & Fold</div>
                        <div class="mt-2 text-3xl font-bold">$2.50<span class="text-base text-gray-400 font-normal">/kg</span></div>
                        <ul class="mt-4 space-y-2 text-sm text-gray-500">
                            <li class="flex items-center gap-2"><svg class="w-3.5 h-3.5 text-green-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>Separated by color</li>
                            <li class="flex items-center gap-2"><svg class="w-3.5 h-3.5 text-green-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>Neatly folded</li>
                            <li class="flex items-center gap-2"><svg class="w-3.5 h-3.5 text-green-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>Free pickup & delivery</li>
                        </ul>
                        <a href="{{ route('register') }}" class="mt-5 block text-center text-sm font-medium text-gray-700 border border-gray-200 py-2 rounded-lg hover:border-blue-400 hover:text-blue-600 transition">Choose</a>
                    </div>
                    <div class="border border-gray-200 rounded-xl p-6 hover:border-indigo-400 transition">
                        <div class="text-xs font-semibold text-indigo-600 uppercase tracking-wider">Wash & Iron</div>
                        <div class="mt-2 text-3xl font-bold">$4.00<span class="text-base text-gray-400 font-normal">/kg</span></div>
                        <ul class="mt-4 space-y-2 text-sm text-gray-500">
                            <li class="flex items-center gap-2"><svg class="w-3.5 h-3.5 text-green-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>Steam ironed</li>
                            <li class="flex items-center gap-2"><svg class="w-3.5 h-3.5 text-green-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>On hangers or folded</li>
                            <li class="flex items-center gap-2"><svg class="w-3.5 h-3.5 text-green-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>Free pickup & delivery</li>
                        </ul>
                        <a href="{{ route('register') }}" class="mt-5 block text-center text-sm font-medium text-gray-700 border border-gray-200 py-2 rounded-lg hover:border-indigo-400 hover:text-indigo-600 transition">Choose</a>
                    </div>
                    <div class="border border-gray-200 rounded-xl p-6 hover:border-purple-400 transition">
                        <div class="text-xs font-semibold text-purple-600 uppercase tracking-wider">Dry Clean</div>
                        <div class="mt-2 text-3xl font-bold">$8.00<span class="text-base text-gray-400 font-normal">/piece</span></div>
                        <ul class="mt-4 space-y-2 text-sm text-gray-500">
                            <li class="flex items-center gap-2"><svg class="w-3.5 h-3.5 text-green-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>Stain treatment</li>
                            <li class="flex items-center gap-2"><svg class="w-3.5 h-3.5 text-green-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>Delicate fabric care</li>
                            <li class="flex items-center gap-2"><svg class="w-3.5 h-3.5 text-green-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>Free pickup & delivery</li>
                        </ul>
                        <a href="{{ route('register') }}" class="mt-5 block text-center text-sm font-medium text-gray-700 border border-gray-200 py-2 rounded-lg hover:border-purple-400 hover:text-purple-600 transition">Choose</a>
                    </div>
                    <div class="border-2 border-blue-600 rounded-xl p-6 relative">
                        <div class="absolute -top-2.5 right-4 bg-blue-600 text-white text-[10px] font-semibold px-2 py-0.5 rounded">POPULAR</div>
                        <div class="text-xs font-semibold text-green-600 uppercase tracking-wider">Express</div>
                        <div class="mt-2 text-3xl font-bold">$5.00<span class="text-base text-gray-400 font-normal">/kg</span></div>
                        <ul class="mt-4 space-y-2 text-sm text-gray-500">
                            <li class="flex items-center gap-2"><svg class="w-3.5 h-3.5 text-green-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>Same-day turnaround</li>
                            <li class="flex items-center gap-2"><svg class="w-3.5 h-3.5 text-green-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>Priority handling</li>
                            <li class="flex items-center gap-2"><svg class="w-3.5 h-3.5 text-green-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>Free pickup & delivery</li>
                        </ul>
                        <a href="{{ route('register') }}" class="mt-5 block text-center text-sm font-medium text-white bg-blue-600 py-2 rounded-lg hover:bg-blue-700 transition">Choose</a>
                    </div>
                </div>
            </div>
        </section>

        <section class="bg-gray-900 text-white">
            <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-20 lg:py-24 text-center">
                <h2 class="text-3xl font-bold tracking-tight">Ready for Fresh Laundry?</h2>
                <p class="mt-2 text-gray-400 max-w-md mx-auto">Join thousands of happy customers. Schedule your first pickup today.</p>
                @if (Route::has('register'))
                    <a href="{{ route('register') }}" class="mt-6 inline-block bg-blue-600 text-white px-6 py-3 rounded-lg font-semibold hover:bg-blue-700 transition">Get Started</a>
                @endif
            </div>
        </section>

        <footer class="border-t border-gray-100">
            <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
                <div class="flex flex-col sm:flex-row items-center justify-between gap-4">
                    <a href="/" class="flex items-center gap-2 text-sm">
                        <svg class="w-5 h-5 text-blue-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 21l-6-4.5V8l6-4.5L18 8v8.5L12 21z"/><path d="M12 12l3-2.25M12 12l-3-2.25M12 12v4.5"/></svg>
                        <span class="font-bold">CleanSwift</span>
                    </a>
                    <div class="flex items-center gap-6 text-sm text-gray-500">
                        <a href="#services" class="hover:text-gray-900 transition">Services</a>
                        <a href="#how-it-works" class="hover:text-gray-900 transition">How It Works</a>
                        <a href="#pricing" class="hover:text-gray-900 transition">Pricing</a>
                    </div>
                    <div class="text-sm text-gray-400">
                        &copy; {{ date('Y') }} CleanSwift. All rights reserved.
                    </div>
                </div>
            </div>
        </footer>
    </div>
</body>
</html>
