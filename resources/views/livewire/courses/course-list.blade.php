<div>
    {{-- Notification --}}
    <div
        x-data="{ show: false, message: '', type: '' }"
        x-on:notify.window="
            message = $event.detail.message;
            type    = $event.detail.type;
            show    = true;
            setTimeout(() => show = false, 3000)
        "
        x-show="show"
        x-transition
        x-cloak
        :class="type === 'success' ? 'bg-green-100 text-green-800 border-green-300' : 'bg-red-100 text-red-800 border-red-300'"
        class="mb-6 px-4 py-3 rounded-lg border text-sm font-medium"
    >
        <span x-text="message"></span>
    </div>

    {{-- Header + Search --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
        <h2 class="text-2xl font-bold text-gray-900">Available Courses</h2>
        <input
            wire:model.live.debounce.300ms="search"
            type="text"
            placeholder="Search by title or instructor..."
            class="w-full sm:w-72 px-4 py-2 text-sm border border-gray-300 rounded-lg shadow-sm focus:outline-none focus:ring-2 focus:ring-green-500"
        />
    </div>

    {{-- Course Grid --}}
    @if ($courses->isEmpty())
        <p class="text-gray-500 text-sm">No courses found.</p>
    @else
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach ($courses as $course)
                @php $isRegistered = $registeredCourseIds->contains($course->id); @endphp

                <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-5 flex flex-col justify-between">
                    <div>
                        <h3 class="text-base font-semibold text-gray-900">{{ $course->title }}</h3>
                        <p class="text-xs text-gray-500 mt-1">{{ $course->instructor }}</p>
                        <p class="text-sm text-gray-600 mt-3 leading-relaxed">{{ $course->description }}</p>
                    </div>

                    <div class="mt-4 flex items-center justify-between">
                        {{-- Spots --}}
                        <span class="text-xs {{ $course->spotsRemaining() === 0 ? 'text-red-500' : 'text-gray-400' }}">
                            {{ $course->spotsRemaining() }} / {{ $course->capacity }} spots left
                        </span>

                        {{-- Action Button --}}
                        @if ($isRegistered)
                            <button
                                wire:click="unregister({{ $course->id }})"
                                wire:confirm="Unregister from this course?"
                                class="text-xs px-3 py-1.5 rounded-lg bg-red-50 text-red-600 border border-red-200 hover:bg-red-100 transition">
                                Unregister
                            </button>
                        @elseif ($course->isFull())
                            <span class="text-xs px-3 py-1.5 rounded-lg bg-gray-100 text-gray-400 border border-gray-200">
                                Full
                            </span>
                        @else
                            <button
                                wire:click="register({{ $course->id }})"
                                class="text-xs px-3 py-1.5 rounded-lg bg-green-600 text-white hover:bg-green-700 transition">
                                Register
                            </button>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>

        <div class="mt-8">
            {{ $courses->links() }}
        </div>
    @endif
</div>