<div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    
    <div class="mb-8 flex items-center justify-between">
        <div>
            <h1 class="text-3xl font-extrabold text-green-900 tracking-tight">Create New Course</h1>
            <p class="mt-2 text-sm text-green-700">Add a new course offering to the Greenfield Institute catalog.</p>
        </div>
        <div>
            <a href="{{ route('courses.index') }}" wire:navigate class="inline-flex items-center text-sm font-medium text-green-600 hover:text-green-800 transition-colors">
                <flux:icon.arrow-left class="w-4 h-4 mr-1" />
                Back to Catalog
            </a>
        </div>
    </div>

    @if ($errors->any())
        <div class="mb-6 p-4 rounded-md bg-red-50 border-l-4 border-red-500 shadow-sm">
            <div class="flex items-start">
                <flux:icon.exclamation-triangle class="h-5 w-5 text-red-600 mt-0.5 mr-3 flex-shrink-0" />
                <div>
                    <h3 class="text-sm font-medium text-red-900 mb-2">Please correct the following errors before proceeding:</h3>
                    <ul class="list-disc list-inside text-sm text-red-800 space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>
    @endif

    <div class="bg-white shadow-sm ring-1 ring-green-900/5 sm:rounded-xl overflow-hidden">
        <form wire:submit="save" class="p-6 sm:p-8 space-y-6">
            
            <div>
                <label for="title" class="block text-sm font-medium text-green-900">Course Title <span class="text-red-500">*</span></label>
                <div class="mt-1 relative rounded-md shadow-sm">
                    <input 
                        type="text" 
                        id="title" 
                        wire:model.blur="title"
                        class="block w-full rounded-md border-green-200 text-green-900 focus:border-green-500 focus:ring-green-500 sm:text-sm @error('title') border-red-300 text-red-900 focus:border-red-500 focus:ring-red-500 @enderror" 
                        placeholder="e.g. Introduction to Computer Science"
                    >
                </div>
                @error('title')
                    <p class="mt-2 text-sm text-red-600 flex items-center gap-1">
                        <flux:icon.exclamation-circle class="w-4 h-4" /> {{ $message }}
                    </p>
                @enderror
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                <div>
                    <label for="code" class="block text-sm font-medium text-green-900">Course Code <span class="text-red-500">*</span></label>
                    <div class="mt-1 relative rounded-md shadow-sm">
                        <input 
                            type="text" 
                            id="code" 
                            wire:model.blur="code"
                            class="block w-full rounded-md border-green-200 text-green-900 focus:border-green-500 focus:ring-green-500 sm:text-sm uppercase @error('code') border-red-300 text-red-900 focus:border-red-500 focus:ring-red-500 @enderror" 
                            placeholder="e.g. CS101"
                        >
                    </div>
                    @error('code')
                        <p class="mt-2 text-sm text-red-600 flex items-center gap-1">
                            <flux:icon.exclamation-circle class="w-4 h-4" /> {{ $message }}
                        </p>
                    @else
                        <p class="mt-2 text-xs text-green-600">Must be a unique identifier.</p>
                    @enderror
                </div>

                <div>
                    <label for="capacity" class="block text-sm font-medium text-green-900">Maximum Capacity <span class="text-red-500">*</span></label>
                    <div class="mt-1 relative rounded-md shadow-sm">
                        <input 
                            type="number" 
                            id="capacity" 
                            wire:model.blur="capacity"
                            min="1"
                            class="block w-full rounded-md border-green-200 text-green-900 focus:border-green-500 focus:ring-green-500 sm:text-sm @error('capacity') border-red-300 text-red-900 focus:border-red-500 focus:ring-red-500 @enderror" 
                        >
                    </div>
                    @error('capacity')
                        <p class="mt-2 text-sm text-red-600 flex items-center gap-1">
                            <flux:icon.exclamation-circle class="w-4 h-4" /> {{ $message }}
                        </p>
                    @enderror
                </div>
            </div>

            <div>
                <label for="description" class="block text-sm font-medium text-green-900">Course Description</label>
                <div class="mt-1 relative rounded-md shadow-sm">
                    <textarea 
                        id="description" 
                        wire:model.blur="description"
                        rows="4" 
                        class="block w-full rounded-md border-green-200 text-green-900 focus:border-green-500 focus:ring-green-500 sm:text-sm @error('description') border-red-300 text-red-900 focus:border-red-500 focus:ring-red-500 @enderror"
                        placeholder="Provide a brief overview of what this course entails..."
                    ></textarea>
                </div>
                @error('description')
                    <p class="mt-2 text-sm text-red-600 flex items-center gap-1">
                        <flux:icon.exclamation-circle class="w-4 h-4" /> {{ $message }}
                    </p>
                @enderror
            </div>

            <div class="pt-4 border-t border-green-100 flex items-center justify-end gap-4">
                <a href="{{ route('courses.index') }}" wire:navigate class="text-sm font-medium text-green-700 hover:text-green-900 transition-colors">
                    Cancel
                </a>
                
                <button 
                    type="submit" 
                    class="inline-flex items-center px-6 py-2.5 bg-green-600 border border-transparent rounded-md font-semibold text-white hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-green-500 focus:ring-offset-2 transition ease-in-out duration-150 disabled:opacity-50 disabled:cursor-not-allowed shadow-sm"
                    wire:loading.attr="disabled"
                >
                    <flux:icon.document-check class="w-5 h-5 mr-2" wire:loading.remove wire:target="save" />
                    
                    <svg wire:loading wire:target="save" class="animate-spin -ml-1 mr-2 h-5 w-5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                    </svg>
                    
                    <span wire:loading.remove wire:target="save">Save Course</span>
                    <span wire:loading wire:target="save">Saving...</span>
                </button>
            </div>
        </form>
    </div>
</div>