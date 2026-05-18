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

    {{-- Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
        <h2 class="text-2xl font-bold text-gray-900">Manage Courses</h2>
        <div class="flex items-center gap-3">
            <input
                wire:model.live.debounce.300ms="search"
                type="text"
                placeholder="Search courses..."
                class="w-60 px-4 py-2 text-sm border border-gray-300 rounded-lg shadow-sm focus:outline-none focus:ring-2 focus:ring-green-500"
            />
            <button
                wire:click="openCreate"
                class="px-4 py-2 bg-green-600 text-white text-sm font-medium rounded-lg hover:bg-green-700 transition">
                + New Course
            </button>
        </div>
    </div>

    {{-- Create / Edit Form --}}
    @if ($showForm)
        <div class="bg-white border border-gray-200 rounded-xl shadow-sm p-6 mb-6">
            <h3 class="text-base font-semibold text-gray-800 mb-4">
                {{ $editingId ? 'Edit Course' : 'New Course' }}
            </h3>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-medium text-gray-600 mb-1">Title</label>
                    <input wire:model="title" type="text"
                           class="w-full px-3 py-2 text-sm border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500" />
                    @error('title') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="block text-xs font-medium text-gray-600 mb-1">Instructor</label>
                    <input wire:model="instructor" type="text"
                           class="w-full px-3 py-2 text-sm border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500" />
                    @error('instructor') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="block text-xs font-medium text-gray-600 mb-1">Capacity</label>
                    <input wire:model="capacity" type="number" min="1"
                           class="w-full px-3 py-2 text-sm border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500" />
                    @error('capacity') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="block text-xs font-medium text-gray-600 mb-1">Description</label>
                    <textarea wire:model="description" rows="2"
                              class="w-full px-3 py-2 text-sm border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500"></textarea>
                    @error('description') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
            </div>

            <div class="flex items-center gap-3 mt-5">
                <button wire:click="save"
                        class="px-5 py-2 bg-green-600 text-white text-sm font-medium rounded-lg hover:bg-green-700 transition">
                    {{ $editingId ? 'Update Course' : 'Create Course' }}
                </button>
                <button wire:click="$set('showForm', false)"
                        class="px-4 py-2 text-sm text-gray-500 hover:text-gray-700 transition">
                    Cancel
                </button>
            </div>
        </div>
    @endif

    {{-- Courses Table --}}
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
        <table class="w-full text-sm">
            <thead class="bg-gray-50 border-b border-gray-200 text-xs font-semibold text-gray-500 uppercase tracking-wide">
                <tr>
                    <th class="px-5 py-3 text-left">Title</th>
                    <th class="px-5 py-3 text-left">Instructor</th>
                    <th class="px-5 py-3 text-center">Capacity</th>
                    <th class="px-5 py-3 text-center">Enrolled</th>
                    <th class="px-5 py-3 text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse ($courses as $course)
                    <tr class="hover:bg-gray-50 transition">
                        <td class="px-5 py-3 font-medium text-gray-900">{{ $course->title }}</td>
                        <td class="px-5 py-3 text-gray-500">{{ $course->instructor }}</td>
                        <td class="px-5 py-3 text-center text-gray-500">{{ $course->capacity }}</td>
                        <td class="px-5 py-3 text-center">
                            <span class="inline-block px-2 py-0.5 rounded-full text-xs font-medium
                                {{ $course->registrations_count >= $course->capacity
                                    ? 'bg-red-100 text-red-600'
                                    : 'bg-green-100 text-green-600' }}">
                                {{ $course->registrations_count }}
                            </span>
                        </td>
                        <td class="px-5 py-3 text-right space-x-2">
                            <button wire:click="openEdit({{ $course->id }})"
                                    class="text-xs px-3 py-1.5 rounded-lg border border-gray-200 hover:bg-gray-100 transition">
                                Edit
                            </button>
                            <button wire:click="delete({{ $course->id }})"
                                    wire:confirm="Delete this course and all its registrations?"
                                    class="text-xs px-3 py-1.5 rounded-lg bg-red-50 text-red-600 border border-red-200 hover:bg-red-100 transition">
                                Delete
                            </button>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-5 py-10 text-center text-gray-400 text-sm">No courses found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        <div class="px-5 py-4 border-t border-gray-100">
            {{ $courses->links() }}
        </div>
    </div>
</div>