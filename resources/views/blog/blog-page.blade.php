

@extends('layouts.app-noLoader')

@section('content')
<div class="min-h-screen bg-pink-50 px-4 py-8 sm:px-6 lg:px-8">
    {{-- Flash messages --}}
    @foreach (['success', 'error', 'status'] as $msg)
        @if (session($msg))
            <div 
                class="fixed top-60 left-1/2 transform -translate-x-1/2 bg-brand-pink/80 text-brand-purple text-sm px-6 py-6 rounded-md shadow-lg font-semibold tracking-wide z-50"
                x-data="{ show: true }" 
                x-show="show" 
                x-init="setTimeout(() => show = false, 7000)">
                <flux:icon.bell-ring class="text-brand-purple mx-auto" />
                <span class="{{ $msg === 'error' ? 'text-red-500':''}}">
                {{ session($msg) }}
                </span>
            </div>
        @endif
    @endforeach
    <h2 class="text-3xl font-audiowide text-brand-gold text-center mb-8">Glow Blog</h2>

    <!-- Admin Blog Form -->
    @if(session('openblogform') === true)

        <div class="max-w-3xl mx-auto bg-white shadow-lg border border-pink-200 rounded-2xl p-6 mb-12">
            <h3 class="text-xl font-bold text-brand-purple mb-4">Post a New Article</h3>

            <form action="/blog" method="POST" class="space-y-6" enctype="multipart/form-data">
                @csrf
                <div>
                    <label class="block font-medium text-sm text-gray-700 mb-1">Title</label>
                    <input  type="text" name="title"
                           class="w-full text-brand-purple border border-pink-300 rounded-xl px-4 py-2 text-sm focus:ring-pink-400 focus:outline-none">
                    @error('title') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                </div>

                <div>
                    <label class="block font-medium text-sm text-gray-700 mb-1">Content</label>
                    <textarea  rows="5" name="content"
                              class="w-full text-brand-purple border border-pink-300 rounded-xl px-4 py-2 text-sm focus:ring-pink-400 focus:outline-none resize-none"></textarea>
                    <x-input-error :messages="$errors->get('content')" class="mt-1 text-xs text-red-500" />
                </div>
                <!-- Image -->
                <div>
                    <label for="image" class="block font-medium text-sm text-gray-700 mb-1">Upload article Image. Best dimentions(900 by 500), Size limit 1mb (compress if necessary)</label>
                    <input type="file"  name="image" id="image" accept="image/*"
                        class="mt-1 w-full text-brand-purple file:bg-brand-purple file:text-white file:border-0 file:px-4 file:py-2 rounded-md bg-white border border-purple-300 shadow-sm focus:outline-none focus:ring-2 focus:ring-yellow-400" />
                    <x-input-error :messages="$errors->get('image')" class="mt-1 text-xs text-red-500" />
                </div>
               @can('access-admin', Auth::user())
                   <div class="text-right">
                    <button type="submit"
                            class="bg-brand-purple cursor-pointer hover:scale-90 text-white px-6 py-1.5 rounded-xl font-semibold transition">
                        <flux:icon.send class="hover:bg-brand-purple/80"/> 
                    </button>
                </div>
               @endcan
                
            </form>
        </div>
    @endif

    <!-- Blog Articles -->
    <div class="grid md:grid-cols-2 gap-8">
        @forelse ($posts as $post)
            <div class="bg-white border border-pink-200 rounded-2xl shadow-md overflow-hidden">
                @if ($post->image)
                    <img src="{{ Storage::url($post->image) }}" alt="{{ $post->title }}" class="w-full h-70 object-cover">
                @endif
                <div class="p-4">
                    <h4 class="font-bold text-brand-purple text-lg mb-2">{{ $post->title }}</h4>
                    <p class="text-sm text-gray-700 line-clamp-4">{{ $post->content }}</p>
                </div>
            </div>
        @empty
            <p class="text-center text-gray-600 col-span-full">No blog posts available yet.</p>
        @endforelse
    </div>
    <form action="/open_form" method="POST" class="mx-auto flex flex-col justify-center items-center ">
        @csrf 
        <button
            type="submit"
            class="max-w-xs sm:w-auto border hover:scale-90 border-brand-purple  text-brand-purple hover:bg-brand-purple/30 px-4 py-2 mt-5 rounded-xl font-semibold transition">
                <flux:icon.notebook-tabs />Add and Article
        </button>
    </form>
    
</div>

@endsection
