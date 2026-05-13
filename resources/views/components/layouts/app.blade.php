<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <title>{{ $title ?? 'Course Registration | Greenfield Institute' }}</title>
    
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    </head>
<body class="min-h-screen flex flex-col bg-green-50/40 font-sans antialiased text-green-950"> 

    <nav class="bg-green-800 text-white shadow-md border-b border-green-700">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16 items-center">
                
                <div class="flex-shrink-0 flex items-center gap-2">
                    <flux:icon.academic-cap class="w-8 h-8 text-green-300" />
                    <span class="font-bold text-xl tracking-tight">Greenfield Institute</span>
                </div>
                
                <div class="hidden sm:flex space-x-4 items-center">
                    @can('view-admin')
                        <a href="{{ route('courses.index') }}" wire:navigate class="px-4 py-2 rounded-md...">
                            Course Catalog
                        </a>
                        <div class="flex items-center gap-2 text-sm text-green-100">
                            <flux:icon.user-circle class="w-5 h-5" />
                            <span>Admin View</span>
                        </div>
                    @else
                        <a href="{{ route('student.portal') }}" wire:navigate class="px-4 py-2 rounded-md...">
                            My Portal
                        </a>
                        <div class="flex items-center gap-2 text-sm text-green-100">
                            <flux:icon.academic-cap class="w-5 h-5" />
                            <span>Student View</span>
                        </div>
                    @endcan
                </div>
                
                <div class="flex sm:hidden">
                    <button type="button" class="text-green-200 hover:text-white focus:outline-none">
                        <flux:icon.bars-3 class="h-6 w-6" />
                    </button>
                </div>
            </div>
        </div>
    </nav>

    <div id="app" class="flex flex-col flex-grow w-full">
        @persist('main-navigation')
            <livewire:sidebar-nav/>
        @endpersist
        {{-- Page Content Slot --}}
        <main class="flex-grow w-full">
            {{ $slot }}
        </main>
        
    </div>

    <footer class="bg-white border-t border-green-200 mt-auto shadow-[0_-4px_6px_-1px_rgba(0,0,0,0.05)]">
        <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8 flex flex-col sm:flex-row justify-between items-center gap-4">
            <p class="text-sm text-green-700 font-medium">
                &copy; {{ date('Y') }} Greenfield Institute. All rights reserved.
            </p>
            <p class="text-sm text-green-500">
                Course Registration MVP
            </p>
        </div>
    </footer>

</body>
</html>