<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-12">
    
    <div class="border-b border-green-200 pb-5">
        <h1 class="text-3xl font-extrabold text-green-900 tracking-tight">Student Portal</h1>
        <p class="mt-2 text-sm text-green-700">Manage your schedule and browse available courses.</p>
    </div>

    @if (session()->has('success'))
        <div class="p-4 rounded-md bg-green-50 border-l-4 border-green-500 shadow-sm">
            <div class="flex">
                <flux:icon.check-circle class="h-5 w-5 text-green-600 flex-shrink-0" />
                <div class="ml-3">
                    <p class="text-sm font-medium text-green-900">{{ session('success') }}</p>
                </div>
            </div>
        </div>
    @endif

    @if (session()->has('error'))
        <div class="p-4 rounded-md bg-red-50 border-l-4 border-red-500 shadow-sm">
            <div class="flex">
                <flux:icon.exclamation-circle class="h-5 w-5 text-red-600 flex-shrink-0" />
                <div class="ml-3">
                    <p class="text-sm font-medium text-red-900">{{ session('error') }}</p>
                </div>
            </div>
        </div>
    @endif

    <section>
        <div class="flex items-center gap-2 mb-4">
            <flux:icon.academic-cap class="w-6 h-6 text-green-700" />
            <h2 class="text-xl font-bold text-green-900">My Schedule</h2>
        </div>

        @if($enrolledCourses->isEmpty())
            <div class="bg-white rounded-xl shadow-sm ring-1 ring-green-900/5 p-8 text-center">
                <flux:icon.clipboard-document-list class="mx-auto h-12 w-12 text-green-200 mb-3" />
                <h3 class="text-sm font-medium text-green-900">No current enrollments</h3>
                <p class="mt-1 text-sm text-green-500">You haven't registered for any courses yet. Browse the catalog below to get started.</p>
            </div>
        @else
            <div class="bg-white shadow-sm ring-1 ring-green-900/5 sm:rounded-xl overflow-hidden">
                <ul role="list" class="divide-y divide-green-100">
                    @foreach ($enrolledCourses as $course)
                        <li class="p-4 sm:p-6 hover:bg-green-50/30 transition duration-150">
                            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                                <div class="flex-1">
                                    <div class="flex items-center gap-3">
                                        <h3 class="text-lg font-bold text-green-900">{{ $course->title }}</h3>
                                        <span class="inline-flex items-center rounded-full bg-green-100 px-2.5 py-0.5 text-xs font-semibold text-green-800 border border-green-200">
                                            {{ $course->code }}
                                        </span>
                                    </div>
                                    <p class="mt-1 text-sm text-gray-600 line-clamp-1">{{ $course->description }}</p>
                                </div>
                                
                                <div class="flex items-center gap-4">
                                    <button 
                                        wire:click="dropCourse({{ $course->id }})"
                                        wire:confirm="Are you sure you want to drop {{ $course->title }}? You will lose your seat in this class."
                                        class="inline-flex items-center px-3 py-2 border border-red-200 text-sm leading-4 font-medium rounded-md text-red-700 bg-white hover:bg-red-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500 transition-colors"
                                    >
                                        <flux:icon.minus-circle class="w-4 h-4 mr-1.5" wire:loading.remove wire:target="dropCourse({{ $course->id }})" />
                                        
                                        <svg wire:loading wire:target="dropCourse({{ $course->id }})" class="animate-spin -ml-1 mr-1.5 h-4 w-4 text-red-700" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
                                        
                                        <span wire:loading.remove wire:target="dropCourse({{ $course->id }})">Drop Course</span>
                                        <span wire:loading wire:target="dropCourse({{ $course->id }})">Dropping...</span>
                                    </button>
                                </div>
                            </div>
                        </li>
                    @endforeach
                </ul>
            </div>
        @endif
    </section>

    <section>
        <div class="flex items-center gap-2 mb-4">
            <flux:icon.book-open class="w-6 h-6 text-green-700" />
            <h2 class="text-xl font-bold text-green-900">Available Courses</h2>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @forelse ($availableCourses as $course)
                @php
                    $isFull = $course->users_count >= $course->capacity;
                @endphp
                
                <div class="bg-white rounded-xl shadow-sm ring-1 ring-green-900/5 p-6 flex flex-col justify-between hover:shadow-md transition-shadow">
                    <div>
                        <div class="flex justify-between items-start mb-3">
                            <span class="inline-flex items-center rounded-md bg-green-50 px-2 py-1 text-xs font-medium text-green-700 ring-1 ring-inset ring-green-600/20">
                                {{ $course->code }}
                            </span>
                            
                            <span class="inline-flex items-center text-xs font-medium {{ $isFull ? 'text-red-600' : 'text-green-600' }}">
                                <flux:icon.users class="w-3.5 h-3.5 mr-1" />
                                {{ $course->users_count }} / {{ $course->capacity }} Full
                            </span>
                        </div>
                        
                        <h3 class="text-lg font-bold text-green-900 mb-2">{{ $course->title }}</h3>
                        <p class="text-sm text-gray-600 line-clamp-3 mb-6">
                            {{ $course->description ?: 'No description provided for this course.' }}
                        </p>
                    </div>

                    <div class="mt-auto pt-4 border-t border-green-50">
                        <button 
                            wire:click="register({{ $course->id }})"
                            @if($isFull) disabled @endif
                            class="w-full inline-flex justify-center items-center px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white {{ $isFull ? 'bg-gray-400 cursor-not-allowed' : 'bg-green-600 hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500 transition-colors' }}"
                        >
                            @if($isFull)
                                <flux:icon.x-circle class="w-4 h-4 mr-2" />
                                Class Full
                            @else
                                <flux:icon.plus-circle class="w-4 h-4 mr-2" wire:loading.remove wire:target="register({{ $course->id }})" />
                                
                                <svg wire:loading wire:target="register({{ $course->id }})" class="animate-spin -ml-1 mr-2 h-4 w-4 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
                                
                                <span wire:loading.remove wire:target="register({{ $course->id }})">Register Now</span>
                                <span wire:loading wire:target="register({{ $course->id }})">Processing...</span>
                            @endif
                        </button>
                    </div>
                </div>
            @empty
                <div class="col-span-full bg-white rounded-xl shadow-sm ring-1 ring-green-900/5 p-12 text-center">
                    <flux:icon.magnifying-glass class="mx-auto h-12 w-12 text-green-200 mb-3" />
                    <h3 class="text-lg font-medium text-green-900">No courses available</h3>
                    <p class="mt-1 text-sm text-green-500">You are either registered for all available courses, or the catalog is currently empty.</p>
                </div>
            @endforelse
        </div>

        <div class="mt-8">
            {{ $availableCourses->links() }}
        </div>
    </section>

</div>