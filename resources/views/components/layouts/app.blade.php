<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>{{ config('app.name', 'Greenfield Institute') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>
<body class="min-h-screen bg-gray-100 font-sans antialiased">

    {{-- Top Navigation --}}
    <nav class="bg-white border-b border-gray-200 shadow-sm">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-16">

                {{-- Brand --}}
                <span class="text-xl font-bold text-gray-900 tracking-tight">
                    Greenfield <span class="text-green-600">Institute</span>
                </span>

                {{-- Nav Links --}}
                <div class="flex items-center gap-6 text-sm font-medium text-gray-600">

                    @can('view-admin')
                        <a href="/admin/courses"
                           class="hover:text-green-600 transition {{ request()->is('admin/*') ? 'text-green-600 font-semibold' : '' }}">
                            Dashboard
                        </a>
                    @else
                        <a href="/courses"
                           class="hover:text-green-600 transition {{ request()->is('courses*') ? 'text-green-600 font-semibold' : '' }}">
                            Courses
                        </a>
                        <a href="/my-registrations"
                           class="hover:text-green-600 transition {{ request()->is('my-registrations') ? 'text-green-600 font-semibold' : '' }}">
                            My Registrations
                        </a>
                    @endcan

                    {{-- User + Logout --}}
                    <div class="flex items-center gap-3 ml-4 pl-4 border-l border-gray-200">
                        <span class="text-gray-400">{{ auth()->user()->name }}</span>
                        <form method="POST" action="/logout">
                            @csrf
                            <button type="submit"
                                    class="text-red-500 hover:text-red-700 transition">
                                Logout
                            </button>
                        </form>
                    </div>
                </div>

            </div>
        </div>
    </nav>

    {{-- Page Content --}}
    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        {{ $slot }}
    </main>

    @livewireScripts
</body>
</html>