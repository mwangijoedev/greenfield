<div class="max-w-md mx-auto mt-10 p-6 bg-white shadow rounded-xl">
    <h2 class="text-xl font-semibold mb-4">Welcome</h2>

    @if ($errorMessage)
        <div class="mb-4 text-red-600">{{ $errorMessage }}</div>
    @endif

    <form wire:submit.prevent="login" class="space-y-4">
        <div>
            <label for="email" class="block text-sm font-medium">Email</label>
            <input type="email" id="email" wire:model="email" class="w-full border rounded px-3 py-2" />
            @error('email') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
        </div>

        <div>
            <label for="password" class="block text-sm font-medium">Password</label>
            <input type="password" id="password" wire:model="password" class="w-full border rounded px-3 py-2" />
            @error('password') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
        </div>

        <div class="flex items-center">
            <input type="checkbox" id="remember" wire:model="remember" class="mr-2">
            <label for="remember">Remember me</label>
        </div>

        <button type="submit" class="bg-black text-white px-4 py-2 rounded w-full">
            Login
        </button>
    </form>
</div>
