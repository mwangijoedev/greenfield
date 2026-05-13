<nav x-data="{ open: false }" class="bg-gradient-to-b from-white to-brand-pink shadow-md">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="flex justify-between h-16">
      <div class="flex items-center">
        <!-- logo section  -->
        <a href="/" class="block">
          <div class="flex-start p-15 bg-no-repeat  bg-contain bg-center" style="background-image: url('{{  asset('images/glowlogo2.png') }}');"></div>
        </a>
      </div>
      <div class="hidden md:flex space-x-8 items-center">
        <a href="/" wire:navigate class="text-brand-gold hover:text-brand-gold/80 font-medium">Home</a>
        <a href="/about" wire:navigate class="text-brand-gold hover:text-brand-gold/80 font-medium">About</a>
        <a href="/products" wire:navigate class="text-brand-gold hover:text-brand-gold/80 font-medium">Product Gallery</a>
        <a href="/testimonials" wire:navigate class="text-brand-gold hover:text-brand-gold/80 font-medium">Testimonials</a>
        <a href="/contact" wire:navigate class="text-brand-gold hover:text-brand-gold/80 font-medium">Contact Us</a>
      </div>
      <div class="md:hidden flex items-center">
        <button @click="open = !open" class="text-purple-700 focus:outline-none">
          <!-- Mobile menu icon -->
          <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
              d="M4 6h16M4 12h16M4 18h16"/>
          </svg>
        </button>
      </div>
    </div>
  </div>

  <!-- Mobile menu -->
  <div x-show="open" x-transition class="md:hidden px-2 pt-2 pb-3 space-y-1">
    <a href="/" wire:navigate class="block text-purple-700 hover:text-yellow-600 font-medium">Home</a>
    <a href="/about" wire:navigate class="block text-purple-700 hover:text-yellow-600 font-medium">About</a>
    <a href="/products" wire:navigate class="block text-purple-700 hover:text-yellow-600 font-medium">Product Gallery</a>
    <a href="/testimonials" wire:navigate class="block text-purple-700 hover:text-yellow-600 font-medium">Testimonials</a>
    <a href="/contact" wire:navigate class="block text-purple-700 hover:text-yellow-600 font-medium">Contact Us</a>
  </div>
</nav>
