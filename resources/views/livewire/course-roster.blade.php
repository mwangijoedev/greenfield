<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-8">
    
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 border-b border-green-200 pb-5">
        <div>
            <a href="{{ route('courses.index') }}" wire:navigate class="inline-flex items-center text-sm font-medium text-green-600 hover:text-green-800 transition-colors mb-2">
                <flux:icon.arrow-left class="w-4 h-4 mr-1" />
                Back to Catalog
            </a>
            <h1 class="text-3xl font-extrabold text-green-900 tracking-tight">Course Roster</h1>
            <div class="mt-2 flex items-center gap-3">
                <span class="text-lg font-medium text-green-800">{{ $course->title }}</span>
                <span class="inline-flex items-center rounded-md bg-green-100 px-2.5 py-0.5 text-sm font-semibold text-green-800 border border-green-200">
                    {{ $course->code }}
                </span>
            </div>
        </div>

        <div class="bg-white px-4 py-3 rounded-lg shadow-sm ring-1 ring-green-900/5 flex items-center gap-4 border-l-4 {{ $enrolledCount >= $course->capacity ? 'border-red-500' : 'border-green-500' }}">
            <div class="p-2 rounded-full {{ $enrolledCount >= $course->capacity ? 'bg-red-50 text-red-600' : 'bg-green-50 text-green-600' }}">
                <flux:icon.users class="w-6 h-6" />
            </div>
            <div>
                <p class="text-xs font-medium text-gray-500 uppercase tracking-wider">Enrollment</p>
                <p class="text-xl font-bold {{ $enrolledCount >= $course->capacity ? 'text-red-700' : 'text-green-900' }}">
                    {{ $enrolledCount }} <span class="text-sm font-normal text-gray-500">/ {{ $course->capacity }}</span>
                </p>
            </div>
        </div>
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

    <div class="bg-white shadow-sm ring-1 ring-green-900/5 sm:rounded-xl overflow-hidden">
        @if($students->isEmpty())
            <div class="p-12 text-center">
                <div class="inline-flex items-center justify-center w-16 h-16 rounded-full bg-green-50 mb-4">
                    <flux:icon.user-minus class="h-8 w-8 text-green-400" />
                </div>
                <h3 class="text-lg font-semibold text-green-900">No students enrolled</h3>
                <p class="mt-2 text-sm text-green-600">This course currently has no active registrations.</p>
            </div>
        @else
            <div class="hidden sm:block overflow-x-auto">
                <table class="min-w-full divide-y divide-green-200">
                    <thead class="bg-green-50">
                        <tr>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-green-800 uppercase tracking-wider">Student Name</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-green-800 uppercase tracking-wider">Email Address</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-green-800 uppercase tracking-wider">Registered On</th>
                            <th scope="col" class="relative px-6 py-3"><span class="sr-only">Actions</span></th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-green-50">
                        @foreach ($students as $student)
                            <tr class="hover:bg-green-50/50 transition-colors">
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-green-900">
                                    {{ $student->name }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">
                                    {{ $student->email }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">
                                    {{ $student->pivot->created_at->format('M j, Y g:i A') }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                    <button 
                                        wire:click="removeStudent({{ $student->id }})"
                                        wire:confirm="Are you sure you want to remove {{ $student->name }} from this course?"
                                        class="text-red-600 hover:text-red-900 transition-colors"
                                    >
                                        Remove
                                    </button>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="block sm:hidden border-t border-green-100">
                <ul role="list" class="divide-y divide-green-50">
                    @foreach ($students as $student)
                        <li class="p-4 hover:bg-green-50/50">
                            <div class="flex justify-between items-start mb-2">
                                <div>
                                    <p class="text-sm font-bold text-green-900">{{ $student->name }}</p>
                                    <p class="text-xs text-gray-600">{{ $student->email }}</p>
                                </div>
                                <button 
                                    wire:click="removeStudent({{ $student->id }})"
                                    wire:confirm="Remove {{ $student->name }}?"
                                    class="p-1.5 text-red-500 hover:bg-red-50 rounded-md transition-colors"
                                    title="Remove Student"
                                >
                                    <flux:icon.trash class="w-4 h-4" />
                                </button>
                            </div>
                            <div class="flex items-center text-xs text-green-600 mt-2">
                                <flux:icon.calendar class="w-3.5 h-3.5 mr-1" />
                                Registered: {{ $student->pivot->created_at->format('M j, Y') }}
                            </div>
                        </li>
                    @endforeach
                </ul>
            </div>
        @endif
    </div>

    <div class="mt-4">
        {{ $students->links() }}
    </div>
</div>