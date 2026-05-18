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

    <h2 class="text-2xl font-bold text-gray-900 mb-6">My Registrations</h2>

    @if ($registrations->isEmpty())
        <div class="text-center py-16 text-gray-400">
            <p class="text-sm">You have not registered for any courses yet.</p>
            <a href="/courses" class="mt-3 inline-block text-green-600 text-sm hover:underline">Browse courses →</a>
        </div>
    @else
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 divide-y divide-gray-100">
            @foreach ($registrations as $reg)
                <div class="flex items-center justify-between px-5 py-4">
                    <div>
                        <p class="text-sm font-semibold text-gray-900">{{ $reg->course->title }}</p>
                        <p class="text-xs text-gray-500 mt-0.5">{{ $reg->course->instructor }}</p>
                    </div>
                    <button
                        wire:click="unregister({{ $reg->course_id }})"
                        wire:confirm="Unregister from this course?"
                        class="text-xs px-3 py-1.5 rounded-lg bg-red-50 text-red-600 border border-red-200 hover:bg-red-100 transition">
                        Unregister
                    </button>
                </div>
            @endforeach
        </div>
    @endif
</div>