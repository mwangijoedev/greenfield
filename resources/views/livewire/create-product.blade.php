<div>
  <header>
    <h2 class="text-4xl text-center font-audiowide text-brand-gold my-6 tracking-wider">Add a Glow Product</h2>
  </header>

  <div class="bg-pink-100/60 md:mx-40 md:mb-20 rounded-lg p-4 md:p-10">
    <form wire:submit.prevent="save" wire:confirm="Add this product?" enctype="multipart/form-data" class="space-y-6">
      @csrf

      <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

        <!-- Product Name -->
        <div>
          <label for="name" class="text-sm text-brand-purple font-semibold">Product Name</label>
          <input type="text" wire:model="name" name="name" id="name" placeholder="Bloom and Glow"
            class="mt-1 w-full rounded-md border border-purple-300 bg-white px-4 py-2 text-black placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-yellow-400 shadow-sm" />
          <x-input-error :messages="$errors->get('name')" class="mt-1 text-xs text-red-500" />
        </div>

        <!-- Description -->
        <div>
          <label for="description" class="text-sm text-brand-purple font-semibold">Product Description</label>
          <textarea name="description" wire:model="description" id="description" rows="4"
            class="mt-1 w-full rounded-md border border-purple-300 bg-white px-4 py-2 text-black placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-yellow-400 shadow-sm"></textarea>
          <x-input-error :messages="$errors->get('description')" class="mt-1 text-xs text-red-500" />
        </div>

        <!-- Price -->
        <div>
          <label for="price" class="text-sm text-brand-purple font-semibold">Price (KES)</label>
          <input type="number" wire:model="price" name="price" id="price" step="1000" placeholder="1500"
            class="mt-1 w-full rounded-md border border-purple-300 bg-white px-4 py-2 text-black placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-yellow-400 shadow-sm" />
          <x-input-error :messages="$errors->get('price')" class="mt-1 text-xs text-red-500" />
        </div>

        <!-- Category -->
        <div>
          <label for="category" class="text-sm text-brand-purple font-semibold">Category</label>
          <select wire:model="category" name="category" id="category"
            class="mt-1 w-full rounded-md border border-purple-300 bg-white px-4 py-2 text-black focus:outline-none focus:ring-2 focus:ring-yellow-400 shadow-sm">
            <option value="">-- Select Category --</option>
            <option value="Skincare">Skincare</option>
            <option value="Haircare">Haircare</option>
            <option value="Makeup">Makeup</option>
            <option value="Fragrance">Fragrance</option>
            <option value="Wellness">Wellness</option>
          </select>
          <x-input-error :messages="$errors->get('category')" class="mt-1 text-xs text-red-500" />
        </div>

        <!-- Available Products -->
        <div>
          <label for="available" class="text-sm text-brand-purple font-semibold">Availabile Products</label>
          <input type="number" wire:model="available" name="available" id="available" placeholder="20"
            class="mt-1 w-full rounded-md border border-purple-300 bg-white px-4 py-2 text-black placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-yellow-400 shadow-sm" />
          <x-input-error :messages="$errors->get('available')" class="mt-1 text-xs text-red-500" />
        </div>

        <!-- Image -->
        <div>
          <label for="image" class="text-sm text-brand-purple font-semibold">Upload Product Image</label>
          <input type="file" wire:model="image" name="image" id="image" accept="image/*"
            class="mt-1 w-full file:bg-purple-500 file:text-white file:border-0 file:px-4 file:py-2 rounded-md bg-white border border-purple-300 shadow-sm focus:outline-none focus:ring-2 focus:ring-yellow-400" />
          <x-input-error :messages="$errors->get('image')" class="mt-1 text-xs text-red-500" />
        </div>

      </div>

      <!-- Actions -->
      <div class="flex flex-col md:flex-row justify-end gap-4 mt-6">
        <button type="submit"
          class="bg-yellow-500 text-white font-semibold px-6 py-2 rounded-md shadow-md hover:bg-yellow-600 transition-all">
          Save
        </button>
        <a href="/dashboard"
          class="bg-red-400 text-white font-semibold px-6 py-2 rounded-md shadow-md hover:bg-red-600 transition-all text-center">
          Cancel
        </a>
      </div>
    </form>
  </div>
</div>
