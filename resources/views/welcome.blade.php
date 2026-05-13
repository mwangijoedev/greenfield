<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Greenfield Institute | Course Registration</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700,800&display=swap" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased text-green-900 bg-white min-h-screen flex flex-col selection:bg-green-500 selection:text-white">

    <header class="bg-white/80 backdrop-blur-md border-b border-green-100 sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">
                
                <div class="flex-shrink-0 flex items-center gap-2">
                    <div class="bg-green-600 p-1.5 rounded-lg">
                        <flux:icon.academic-cap class="w-6 h-6 text-white" />
                    </div>
                    <span class="font-extrabold text-xl tracking-tight text-green-950">Greenfield Institute</span>
                </div>

                <div class="flex items-center gap-4">
                    @if (Route::has('login'))
                        @auth
                            @can('view-admin')
                                <a href="{{ route('courses.index') }}" class="inline-flex items-center justify-center px-4 py-2 border border-transparent rounded-md font-semibold text-sm text-white bg-green-600 hover:bg-green-700 shadow-sm transition-colors">
                                    Admin Dashboard
                                </a>
                            @else
                                <a href="{{ route('student.portal') }}" class="inline-flex items-center justify-center px-4 py-2 border border-transparent rounded-md font-semibold text-sm text-white bg-green-600 hover:bg-green-700 shadow-sm transition-colors">
                                    My Portal
                                </a>
                            @endcan
                        @else
                            <a href="{{ route('login') }}" class="text-sm font-semibold text-green-700 hover:text-green-900 transition-colors">
                                Log in
                            </a>
                            
                            @if (Route::has('register'))
                                <a href="{{ route('register') }}" class="inline-flex items-center justify-center px-4 py-2 border border-green-200 rounded-md font-semibold text-sm text-green-700 bg-green-50 hover:bg-green-100 hover:border-green-300 transition-colors">
                                    Register
                                </a>
                            @endif
                        @endauth
                    @endif
                </div>
            </div>
        </div>
    </header>

    <main class="flex-grow">
        
        <div class="relative overflow-hidden bg-green-50/50">
            <div class="absolute -top-24 -right-24 w-96 h-96 rounded-full bg-green-200/50 blur-3xl opacity-50 pointer-events-none"></div>
            <div class="absolute top-32 -left-24 w-72 h-72 rounded-full bg-green-300/30 blur-3xl opacity-50 pointer-events-none"></div>

            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-20 pb-24 sm:pt-32 sm:pb-32 relative z-10 text-center">
                <h1 class="mx-auto max-w-4xl font-extrabold text-4xl sm:text-5xl lg:text-6xl tracking-tight text-green-950">
                    Modernizing Your <br class="hidden sm:block" />
                    <span class="text-transparent bg-clip-text bg-gradient-to-r from-green-600 to-green-400">Academic Journey</span>
                </h1>
                
                <p class="mx-auto mt-6 max-w-2xl text-lg sm:text-xl text-green-700 leading-relaxed">
                    Welcome to the new Greenfield Institute Course Registration portal. Say goodbye to messy spreadsheets and email chains. Register for classes instantly, view your schedule in real-time, and secure your academic future.
                </p>

                <div class="mt-10 flex flex-col sm:flex-row items-center justify-center gap-4">
                    @auth
                        <a href="{{ auth()->user()->role === 'admin' ? route('courses.index') : route('student.portal') }}" class="w-full sm:w-auto inline-flex items-center justify-center px-8 py-3.5 border border-transparent rounded-lg font-bold text-base text-white bg-green-600 hover:bg-green-700 shadow-md hover:shadow-lg transition-all">
                            Continue to Dashboard
                            <flux:icon.arrow-right class="ml-2 w-5 h-5" />
                        </a>
                    @else
                        <a href="{{ route('register') }}" class="w-full sm:w-auto inline-flex items-center justify-center px-8 py-3.5 border border-transparent rounded-lg font-bold text-base text-white bg-green-600 hover:bg-green-700 shadow-md hover:shadow-lg transition-all">
                            Create Student Account
                        </a>
                        <a href="{{ route('login') }}" class="w-full sm:w-auto inline-flex items-center justify-center px-8 py-3.5 border-2 border-green-200 rounded-lg font-bold text-base text-green-800 bg-white hover:bg-green-50 hover:border-green-300 transition-all">
                            Sign In
                        </a>
                    @endauth
                </div>
            </div>
        </div>

        <div class="py-20 bg-white border-t border-green-100">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="text-center mb-16">
                    <h2 class="text-sm font-bold text-green-600 uppercase tracking-widest">Why the upgrade?</h2>
                    <p class="mt-2 text-3xl font-extrabold text-green-900">A Better Way to Enroll</p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-10 lg:gap-16">
                    
                    <div class="flex flex-col items-center text-center">
                        <div class="flex items-center justify-center w-16 h-16 rounded-2xl bg-green-100 text-green-600 mb-6 shadow-inner ring-1 ring-green-200">
                            <flux:icon.bolt class="w-8 h-8" />
                        </div>
                        <h3 class="text-xl font-bold text-green-900 mb-3">Instant Registration</h3>
                        <p class="text-green-700 leading-relaxed">No more waiting for administrative confirmation. Register for your courses with a single click and see your schedule update immediately.</p>
                    </div>

                    <div class="flex flex-col items-center text-center">
                        <div class="flex items-center justify-center w-16 h-16 rounded-2xl bg-green-100 text-green-600 mb-6 shadow-inner ring-1 ring-green-200">
                            <flux:icon.chart-pie class="w-8 h-8" />
                        </div>
                        <h3 class="text-xl font-bold text-green-900 mb-3">Real-Time Capacity</h3>
                        <p class="text-green-700 leading-relaxed">Say goodbye to duplicate registrations and overbooked classes. Our system tracks course availability down to the exact second.</p>
                    </div>

                    <div class="flex flex-col items-center text-center">
                        <div class="flex items-center justify-center w-16 h-16 rounded-2xl bg-green-100 text-green-600 mb-6 shadow-inner ring-1 ring-green-200">
                            <flux:icon.shield-check class="w-8 h-8" />
                        </div>
                        <h3 class="text-xl font-bold text-green-900 mb-3">Centralized & Secure</h3>
                        <p class="text-green-700 leading-relaxed">All your academic data is stored securely in one place. Easily view your past history, current schedule, and upcoming catalog.</p>
                    </div>

                </div>
            </div>
        </div>

    </main>

    <footer class="bg-green-950 py-12 border-t border-green-900">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col md:flex-row items-center justify-between gap-6 text-center md:text-left">
            
            <div class="flex items-center justify-center md:justify-start gap-2">
                <flux:icon.academic-cap class="w-6 h-6 text-green-500" />
                <span class="font-bold text-lg text-white">Greenfield Institute</span>
            </div>

            <p class="text-green-400 text-sm">
                &copy; {{ date('Y') }} Greenfield Institute Course Registration MVP. All rights reserved.
            </p>

            <div class="flex items-center gap-4 text-sm font-medium text-green-300">
                <a href="#" class="hover:text-white transition-colors">Help & Support</a>
                <span>&middot;</span>
                <a href="#" class="hover:text-white transition-colors">Privacy Policy</a>
            </div>
        </div>
    </footer>

</body>
</html>