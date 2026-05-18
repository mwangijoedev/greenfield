<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Greenfield Institute — Course Registration</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-white font-sans antialiased">

    {{-- Nav --}}
    <header class="w-full border-b border-gray-100 px-6 py-4">
        <div class="max-w-6xl mx-auto flex items-center justify-between">
            <span class="text-lg font-bold text-gray-900 tracking-tight">
                Greenfield <span class="text-green-600">Institute</span>
            </span>
            <a href="/login"
               class="px-4 py-2 text-sm font-medium bg-green-600 text-white rounded-lg hover:bg-green-700 transition">
                Sign In
            </a>
        </div>
    </header>

    {{-- Hero --}}
    <section class="max-w-6xl mx-auto px-6 py-24 flex flex-col lg:flex-row items-center gap-16">

        {{-- Left: Copy --}}
        <div class="flex-1 text-center lg:text-left">
            <span class="inline-block text-xs font-semibold tracking-widest text-green-600 uppercase mb-4">
                Course Registration System
            </span>
            <h1 class="text-5xl font-extrabold text-gray-900 leading-tight tracking-tight">
                Register for courses.<br />
                <span class="text-green-600">Effortlessly.</span>
            </h1>
            <p class="mt-6 text-lg text-gray-500 leading-relaxed max-w-lg mx-auto lg:mx-0">
                Greenfield Institute's student portal lets you browse available courses,
                manage your registrations, and track your enrolments — all in one place.
            </p>
            <div class="mt-10 flex flex-col sm:flex-row gap-3 justify-center lg:justify-start">
                <a href="/login"
                   class="px-6 py-3 bg-green-600 text-white font-semibold rounded-lg hover:bg-green-700 transition text-sm">
                    Get Started
                </a>
                <a href="/register"
                   class="px-6 py-3 border border-gray-300 text-gray-700 font-semibold rounded-lg hover:bg-gray-50 transition text-sm">
                    Create an Account
                </a>
            </div>
        </div>

        {{-- Right: Feature Cards --}}
        <div class="flex-1 grid grid-cols-1 sm:grid-cols-2 gap-4 w-full">

            <div class="bg-green-50 border border-green-100 rounded-xl p-5">
                <div class="w-9 h-9 bg-green-100 rounded-lg flex items-center justify-center mb-3">
                    <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.042A8.967 8.967 0 006 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 016 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 016-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0018 18a8.967 8.967 0 00-6 2.292m0-14.25v14.25" />
                    </svg>
                </div>
                <h3 class="text-sm font-semibold text-gray-900">Browse Courses</h3>
                <p class="text-xs text-gray-500 mt-1 leading-relaxed">Explore all available courses and filter by name or instructor.</p>
            </div>

            <div class="bg-blue-50 border border-blue-100 rounded-xl p-5">
                <div class="w-9 h-9 bg-blue-100 rounded-lg flex items-center justify-center mb-3">
                    <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
                <h3 class="text-sm font-semibold text-gray-900">Easy Registration</h3>
                <p class="text-xs text-gray-500 mt-1 leading-relaxed">Register or unregister from courses with a single click.</p>
            </div>

            <div class="bg-yellow-50 border border-yellow-100 rounded-xl p-5">
                <div class="w-9 h-9 bg-yellow-100 rounded-lg flex items-center justify-center mb-3">
                    <svg class="w-5 h-5 text-yellow-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 12h16.5m-16.5 3.75h16.5M3.75 19.5h16.5M5.625 4.5h12.75a1.875 1.875 0 010 3.75H5.625a1.875 1.875 0 010-3.75z" />
                    </svg>
                </div>
                <h3 class="text-sm font-semibold text-gray-900">Track Enrolments</h3>
                <p class="text-xs text-gray-500 mt-1 leading-relaxed">View all your active course registrations in one dashboard.</p>
            </div>

            <div class="bg-purple-50 border border-purple-100 rounded-xl p-5">
                <div class="w-9 h-9 bg-purple-100 rounded-lg flex items-center justify-center mb-3">
                    <svg class="w-5 h-5 text-purple-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 6h9.75M10.5 6a1.5 1.5 0 11-3 0m3 0a1.5 1.5 0 10-3 0M3.75 6H7.5m3 12h9.75m-9.75 0a1.5 1.5 0 01-3 0m3 0a1.5 1.5 0 00-3 0m-3.75 0H7.5m9-6h3.75m-3.75 0a1.5 1.5 0 01-3 0m3 0a1.5 1.5 0 00-3 0m-9.75 0h9.75" />
                    </svg>
                </div>
                <h3 class="text-sm font-semibold text-gray-900">Admin Controls</h3>
                <p class="text-xs text-gray-500 mt-1 leading-relaxed">Administrators can manage courses and monitor all student registrations.</p>
            </div>

        </div>
    </section>

    {{-- Footer --}}
    <footer class="border-t border-gray-100 py-6 text-center text-xs text-gray-400">
        © {{ date('Y') }} Greenfield Institute. All rights reserved.
    </footer>

</body>
</html>