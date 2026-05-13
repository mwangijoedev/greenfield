{{-- Left Navigation Sidebar --}}
<div 
    id="left-Navigation" 
    class="fixed top-16 left-0 h-screen z-[100] flex transition-transform duration-300 ease-in-out shadow-2xl {{ $isOpen ? 'translate-x-0' : '-translate-x-full' }}"
>
    {{-- Main Panel (Deep Green Theme) --}}
    <nav class="h-[calc(100vh-4rem)] w-64 bg-green-950 border-r border-green-800 flex flex-col pt-8 pb-4 shadow-[4px_0_24px_rgba(0,0,0,0.2)]">
        
        {{-- Profile & Actions Section --}}
        <div class="flex flex-col items-center px-4 mb-6">
            {{-- Avatar --}}
            <div class="relative mb-4">
                @if (Auth::user()->photo == null)
                    <div class="w-16 h-16 rounded-full border-2 border-green-500/30 bg-green-900 bg-cover bg-center shadow-md flex items-center justify-center text-green-300 font-bold text-xl">
                        {{ substr(Auth::user()->name, 0, 1) }}
                    </div>
                @else
                    <div class="w-16 h-16 rounded-full border-2 border-green-500/30 bg-green-900 bg-cover bg-center shadow-md" style="background-image: url('{{ asset('storage/'.Auth::user()->photo) }}');"></div>
                @endif
            </div>

            <div class="text-center mb-4">
                <p class="text-sm font-bold text-white">{{ Auth::user()->name }}</p>
                <p class="text-xs text-green-400 capitalize">{{ Auth::user()->role }}</p>
            </div>

            {{-- Logout --}}
            <form action="{{ route('logout') }}" method="post" class="w-full">
                @csrf
                <button type="submit" class="w-full py-2 flex justify-center items-center gap-2 rounded-lg text-xs font-medium text-green-300 hover:text-white hover:bg-red-500/80 transition-colors duration-200">
                    <flux:icon.arrow-right-start-on-rectangle class="w-4 h-4"/>
                    <span>Log Out</span>
                </button>
            </form>
        </div>

        {{-- Primary Action Based on Role --}}
        <div class="px-4 mb-6">
            @can('view-admin')
                <a 
                    wire:navigate 
                    href="{{ route('courses.create') }}"  
                    class="flex items-center justify-center gap-2 w-full py-2.5 px-4 bg-green-600 border border-green-500 text-white text-sm font-semibold rounded-lg hover:bg-green-500 transition-all shadow-sm group"
                >
                    <flux:icon.plus-circle class="w-4 h-4"/>
                    <span>Add New Course</span>    
                </a>
            @else
                <a 
                    wire:navigate 
                    href="{{ route('student.portal') }}"  
                    class="flex items-center justify-center gap-2 w-full py-2.5 px-4 bg-green-600 border border-green-500 text-white text-sm font-semibold rounded-lg hover:bg-green-500 transition-all shadow-sm group"
                >
                    <flux:icon.academic-cap class="w-4 h-4"/>
                    <span>My Portal</span>    
                </a>
            @endcan
        </div>

        {{-- Scrollable Links List --}}
        <div class="flex-1 overflow-y-auto px-3 space-y-1 border-t border-green-800/50 pt-4 [&::-webkit-scrollbar]:hidden [-ms-overflow-style:none] [scrollbar-width:none]">
            
            {{-- Admin Only Section --}}
            @can('view-admin')
                <div class="pt-2 pb-2 px-3">
                    <p class="text-[10px] font-bold text-green-500 uppercase tracking-widest">Administration</p>
                </div>
                
                <a wire:navigate href="{{ route('courses.index') }}" wire:current="bg-green-800 text-white border-l-4 border-green-400" class="flex items-center gap-3 w-full py-2.5 px-3 rounded-r-lg text-sm text-green-200 hover:text-white hover:bg-green-800/50 transition-all border-l-4 border-transparent">
                    <flux:icon.book-open class="w-4 h-4"/>
                    <span>Course Catalog</span>
                </a>
            @endcan

            {{-- Settings / General Section --}}
            <div class="pt-4 pb-2 px-3">
                <p class="text-[10px] font-bold text-green-500 uppercase tracking-widest">Account Settings</p>
            </div>

            <a wire:navigate href="{{ route('settings.profile') }}" wire:current="bg-green-800 text-white border-l-4 border-green-400" class="flex items-center gap-3 w-full py-2.5 px-3 rounded-r-lg text-sm text-green-200 hover:text-white hover:bg-green-800/50 transition-all border-l-4 border-transparent">
                <flux:icon.user class="w-4 h-4"/>
                <span>Profile Details</span>
            </a>

            <a wire:navigate href="{{ route('settings.password') }}" wire:current="bg-green-800 text-white border-l-4 border-green-400" class="flex items-center gap-3 w-full py-2.5 px-3 rounded-r-lg text-sm text-green-200 hover:text-white hover:bg-green-800/50 transition-all border-l-4 border-transparent">
                <flux:icon.lock-closed class="w-4 h-4"/>
                <span>Security</span>
            </a>
          
        </div>
    </nav>

    {{-- Pull-tab Toggle Button (Sticks to the right edge) --}}
    <div class="relative flex items-center h-[calc(100vh-4rem)]">
        <button 
            wire:click="toggleSidebar" 
            class="absolute left-0 p-2.5 rounded-r-xl bg-green-900 border border-green-700 border-l-0 text-green-300 hover:text-white hover:bg-green-800 transition-all shadow-[4px_0_15px_rgba(0,0,0,0.2)] cursor-pointer focus:outline-none"
            aria-label="Toggle Navigation"
        >
            @if($isOpen)
                <flux:icon.chevron-left class="w-5 h-5"/>
            @else
                <flux:icon.chevron-right class="w-5 h-5"/>
            @endif
        </button>
    </div>
</div>