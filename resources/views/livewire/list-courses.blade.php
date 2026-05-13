<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    
    <div class="sm:flex sm:items-center sm:justify-between mb-8">
        <div>
            <h1 class="text-3xl font-extrabold text-green-900 tracking-tight">Course Catalog</h1>
            <p class="mt-2 text-sm text-green-700">Manage all available courses at Greenfield Institute.</p>
        </div>
        <div class="mt-4 sm:mt-0">
            <a href="{{ route('courses.create') }}" wire:navigate class="inline-flex items-center px-4 py-2 bg-green-600 border border-transparent rounded-md font-semibold text-white hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-green-500 focus:ring-offset-2 transition ease-in-out duration-150 shadow-sm">
                <flux:icon.plus class="w-5 h-5 mr-2" />
                Add New Course
            </a>
        </div>
    </div>

    @if (session()->has('success'))
        <div class="mb-6 p-4 rounded-md bg-green-50 border-l-4 border-green-500 shadow-sm">
            <div class="flex">
                <div class="flex-shrink-0">
                    <flux:icon.check-circle class="h-5 w-5 text-green-600" />
                </div>
                <div class="ml-3">
                    <p class="text-sm font-medium text-green-900">
                        {{ session('success') }}
                    </p>
                </div>
            </div>
        </div>
    @endif

    @if (session()->has('error'))
        <div class="mb-6 p-4 rounded-md bg-red-50 border-l-4 border-red-500 shadow-sm">
            <div class="flex">
                <div class="flex-shrink-0">
                    <flux:icon.exclamation-circle class="h-5 w-5 text-red-600" />
                </div>
                <div class="ml-3">
                    <p class="text-sm font-medium text-red-900">
                        {{ session('error') }}
                    </p>
                </div>
            </div>
        </div>
    @endif

    @if ($errors->any())
        <div class="mb-6 p-4 rounded-md bg-red-50 border-l-4 border-red-500 shadow-sm">
            <h3 class="text-sm font-medium text-red-900 mb-2">There were some errors with your request:</h3>
            <ul class="list-disc list-inside text-sm text-red-800 space-y-1">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="bg-white shadow-sm ring-1 ring-green-900/5 sm:rounded-xl overflow-hidden">
        <ul role="list" class="divide-y divide-green-100">
            @forelse ($courses as $course)
                <li class="p-4 sm:p-6 hover:bg-green-50/50 transition duration-150 ease-in-out">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                        
                        <div class="flex-1">
                            <div class="flex items-center gap-3">
                                <h2 class="text-lg font-bold text-green-900">{{ $course->title }}</h2>
                                <span class="inline-flex items-center rounded-full bg-green-100 px-2.5 py-0.5 text-xs font-semibold text-green-800 border border-green-200">
                                    {{ $course->code }}
                                </span>
                            </div>
                            
                            <p class="mt-2 text-sm text-gray-600 line-clamp-2">
                                {{ $course->description ?: 'No description provided.' }}
                            </p>
                            
                            <div class="mt-3 flex items-center gap-4 text-sm text-green-700 font-medium">
                                <div class="flex items-center gap-1.5">
                                    <flux:icon.users class="w-4 h-4 text-green-500" />
                                    <span>Capacity: {{ $course->capacity }}</span>
                                </div>
                                <div class="flex items-center gap-1.5">
                                    <flux:icon.calendar class="w-4 h-4 text-green-500" />
                                    <span>Added {{ $course->created_at->format('M j, Y') }}</span>
                                </div>
                            </div>
                        </div>

                        <div class="flex items-center gap-2 mt-4 sm:mt-0 border-t sm:border-t-0 border-green-100 pt-4 sm:pt-0">
                            <a href="{{ route('courses.roster', $course->id) }}" wire:navigate class="inline-flex items-center p-2 text-green-600 hover:bg-green-100 hover:text-green-900 rounded-md transition-colors" title="View Roster">
                                <flux:icon.users class="w-5 h-5" />
                            </a>
                            <a href="{{ route('courses.edit', $course->id) }}" wire:navigate class="inline-flex items-center p-2 text-green-600 hover:bg-green-100 hover:text-green-900 rounded-md transition-colors" title="Edit Course">
                                <flux:icon.pencil-square class="w-5 h-5" />
                                <span class="sr-only">Edit</span>
                            </a>

                            <button 
                                wire:click="deleteCourse({{ $course->id }})"
                                wire:confirm="Are you sure you want to delete '{{ $course->title }}'? This will permanently remove it from the catalog."
                                class="inline-flex items-center p-2 text-red-500 hover:bg-red-100 hover:text-red-700 rounded-md transition-colors"
                                title="Delete Course"
                            >
                                <flux:icon.trash class="w-5 h-5" />
                                <span class="sr-only">Delete</span>
                            </button>
                        </div>
                    </div>
                </li>
            @empty
                <li class="p-12 text-center">
                    <div class="inline-flex items-center justify-center w-16 h-16 rounded-full bg-green-50 mb-4">
                        <flux:icon.book-open class="h-8 w-8 text-green-400" />
                    </div>
                    <h3 class="text-lg font-semibold text-green-900">No courses found</h3>
                    <p class="mt-2 text-sm text-green-600">Get started by adding the first course to the catalog.</p>
                    <div class="mt-6">
                        <a href="{{ route('courses.create') }}" wire:navigate class="inline-flex items-center px-4 py-2 bg-green-600 border border-transparent rounded-md font-semibold text-white hover:bg-green-700">
                            <flux:icon.plus class="w-5 h-5 mr-2" />
                            Add New Course
                        </a>
                    </div>
                </li>
            @endforelse
        </ul>
    </div>

    <div class="mt-6">
        {{ $courses->links() }}
    </div>
</div>