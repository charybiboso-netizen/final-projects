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
                        @auth
                            <a href="{{ url('/dashboard') }}" class="text-sm font-medium text-white bg-blue-600 px-4 py-2 rounded-lg hover:bg-blue-700 transition">Dashboard</a>
                        @endauth
                    </nav>
                    <button class="md:hidden p-2" onclick="document.getElementById('menu').classList.toggle('hidden')">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
                    </button>
                </div>
            </div>
            <div id="menu" class="hidden md:hidden border-t border-gray-100 bg-white">
                <div class="px-4 py-3 space-y-2">
                    @auth
                        <a href="{{ url('/dashboard') }}" class="block text-sm font-medium text-white bg-blue-600 px-4 py-2 rounded text-center">Dashboard</a>
                    @endauth
                </div>
            </div>
        </header>

        <section class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-20 lg:py-28">
            <div class="max-w-3xl mx-auto text-center">
                <h1 class="text-4xl sm:text-5xl lg:text-6xl font-extrabold tracking-tight leading-tight">
                    Clean Clothes,<br>
                    <span class="text-blue-600">Zero Hassle</span>
                </h1>
                <p class="mt-4 text-lg sm:text-xl text-gray-500 max-w-xl mx-auto leading-relaxed">
                    Fast, reliable, and affordable laundry service. We wash, dry, fold, and care for your clothes with freshness you can trust.
                </p>
                <div class="mt-6 flex items-center justify-center gap-4 text-sm font-medium">
                    <button onclick="showModal('services-modal')" class="inline-flex items-center gap-3 bg-green-500 text-white px-8 py-4 rounded-xl hover:bg-green-600 transition shadow-md text-base font-semibold cursor-pointer">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                        Services
                    </button>
                    <button onclick="showModal('pricing-modal')" class="inline-flex items-center gap-3 bg-yellow-500 text-white px-8 py-4 rounded-xl hover:bg-yellow-600 transition shadow-md text-base font-semibold cursor-pointer">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        Pricing
                    </button>
                    @if (Route::has('login'))
                        @guest
                            <a href="{{ route('login') }}" class="inline-flex items-center gap-3 bg-amber-800 text-white px-8 py-4 rounded-xl hover:bg-amber-900 transition shadow-md text-base font-semibold">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"/></svg>
                                Log in
                            </a>
                            @if (Route::has('register'))
                                <a href="{{ route('register') }}" class="inline-flex items-center gap-3 bg-blue-600 text-white px-8 py-4 rounded-xl hover:bg-blue-700 transition shadow-md text-base font-semibold">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/></svg>
                                Sign up
                            </a>
                            @endif
                        @endguest
                    @endif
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

        
        
        <!-- Services Modal -->
        <div id="services-modal" class="fixed inset-0 bg-black/50 z-50 hidden items-center justify-center p-4" onclick="hideModal('services-modal')">
            <div class="bg-white rounded-2xl max-w-4xl w-full max-h-[90vh] overflow-y-auto p-8" onclick="event.stopPropagation()">
                <div class="flex justify-between items-center mb-8">
                    <div>
                        <h2 class="text-3xl font-bold tracking-tight">Our Services</h2>
                        <p class="mt-1 text-gray-500">Professional care for every fabric</p>
                    </div>
                    <button onclick="hideModal('services-modal')" class="text-gray-400 hover:text-gray-600 p-2">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>
                <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-4">
                    <div class="bg-gray-50 rounded-xl p-6 hover:bg-blue-50 transition">
                        <div class="w-10 h-10 bg-blue-100 text-blue-600 rounded-lg flex items-center justify-center mb-3">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-6l-2-2H5a2 2 0 00-2 2z"/></svg>
                        </div>
                        <h3 class="font-semibold">Wash & Fold</h3>
                        <p class="mt-1 text-sm text-gray-500 leading-relaxed">Machine washed with care, neatly folded and ready to wear.</p>
                    </div>
                    <div class="bg-gray-50 rounded-xl p-6 hover:bg-indigo-50 transition">
                        <div class="w-10 h-10 bg-indigo-100 text-indigo-600 rounded-lg flex items-center justify-center mb-3">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                        </div>
                        <h3 class="font-semibold">Wash & Iron</h3>
                        <p class="mt-1 text-sm text-gray-500 leading-relaxed">Complete care with professional pressing for a crisp finish.</p>
                    </div>
                    <div class="bg-gray-50 rounded-xl p-6 hover:bg-purple-50 transition">
                        <div class="w-10 h-10 bg-purple-100 text-purple-600 rounded-lg flex items-center justify-center mb-3">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z"/></svg>
                        </div>
                        <h3 class="font-semibold">Dry Cleaning</h3>
                        <p class="mt-1 text-sm text-gray-500 leading-relaxed">Expert care for delicate fabrics, suits, and special garments.</p>
                    </div>
                    <div class="bg-gray-50 rounded-xl p-6 hover:bg-green-50 transition">
                        <div class="w-10 h-10 bg-green-100 text-green-600 rounded-lg flex items-center justify-center mb-3">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        </div>
                        <h3 class="font-semibold">Express Service</h3>
                        <p class="mt-1 text-sm text-gray-500 leading-relaxed">Same-day turnaround for urgent laundry needs.</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Pricing Modal -->
        <div id="pricing-modal" class="fixed inset-0 bg-black/50 z-50 hidden items-center justify-center p-4" onclick="hideModal('pricing-modal')">
            <div class="bg-white rounded-2xl max-w-5xl w-full max-h-[90vh] overflow-y-auto p-8" onclick="event.stopPropagation()">
                <div class="flex justify-between items-center mb-8">
                    <div>
                        <h2 class="text-3xl font-bold tracking-tight">Simple Pricing</h2>
                        <p class="mt-1 text-gray-500">No hidden fees. Pay only for what you need.</p>
                    </div>
                    <button onclick="hideModal('pricing-modal')" class="text-gray-400 hover:text-gray-600 p-2">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>
                <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-4">
                    <div class="border border-gray-200 rounded-xl p-6 hover:border-blue-400 transition">
                        <div class="text-xs font-semibold text-blue-600 uppercase tracking-wider">Wash & Fold</div>
                        <div class="mt-2 text-3xl font-bold">₱125<span class="text-base text-gray-400 font-normal">/kg</span></div>
                        <ul class="mt-4 space-y-2 text-sm text-gray-500">
                            <li class="flex items-center gap-2"><svg class="w-3.5 h-3.5 text-green-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>Separated by color</li>
                            <li class="flex items-center gap-2"><svg class="w-3.5 h-3.5 text-green-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>Neatly folded</li>
                            <li class="flex items-center gap-2"><svg class="w-3.5 h-3.5 text-green-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>Free pickup & delivery</li>
                        </ul>
                        <a href="{{ route('register') }}" class="mt-5 block text-center text-sm font-medium text-gray-700 border border-gray-200 py-2 rounded-lg hover:border-blue-400 hover:text-blue-600 transition">Choose</a>
                    </div>
                    <div class="border border-gray-200 rounded-xl p-6 hover:border-indigo-400 transition">
                        <div class="text-xs font-semibold text-indigo-600 uppercase tracking-wider">Wash & Iron</div>
                        <div class="mt-2 text-3xl font-bold">₱200<span class="text-base text-gray-400 font-normal">/kg</span></div>
                        <ul class="mt-4 space-y-2 text-sm text-gray-500">
                            <li class="flex items-center gap-2"><svg class="w-3.5 h-3.5 text-green-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>Steam ironed</li>
                            <li class="flex items-center gap-2"><svg class="w-3.5 h-3.5 text-green-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>On hangers or folded</li>
                            <li class="flex items-center gap-2"><svg class="w-3.5 h-3.5 text-green-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>Free pickup & delivery</li>
                        </ul>
                        <a href="{{ route('register') }}" class="mt-5 block text-center text-sm font-medium text-gray-700 border border-gray-200 py-2 rounded-lg hover:border-indigo-400 hover:text-indigo-600 transition">Choose</a>
                    </div>
                    <div class="border border-gray-200 rounded-xl p-6 hover:border-purple-400 transition">
                        <div class="text-xs font-semibold text-purple-600 uppercase tracking-wider">Dry Clean</div>
                        <div class="mt-2 text-3xl font-bold">₱400<span class="text-base text-gray-400 font-normal">/piece</span></div>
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
                        <div class="mt-2 text-3xl font-bold">₱250<span class="text-base text-gray-400 font-normal">/kg</span></div>
                        <ul class="mt-4 space-y-2 text-sm text-gray-500">
                            <li class="flex items-center gap-2"><svg class="w-3.5 h-3.5 text-green-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>Same-day turnaround</li>
                            <li class="flex items-center gap-2"><svg class="w-3.5 h-3.5 text-green-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>Priority handling</li>
                            <li class="flex items-center gap-2"><svg class="w-3.5 h-3.5 text-green-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>Free pickup & delivery</li>
                        </ul>
                        <a href="{{ route('register') }}" class="mt-5 block text-center text-sm font-medium text-white bg-blue-600 py-2 rounded-lg hover:bg-blue-700 transition">Choose</a>
                    </div>
                </div>
            </div>
        </div>

        <script>
            function showModal(id) { document.getElementById(id).classList.remove('hidden'); document.getElementById(id).classList.add('flex'); }
            function hideModal(id) { document.getElementById(id).classList.add('hidden'); document.getElementById(id).classList.remove('flex'); }
        </script>
    </div>
</body>
</html>
