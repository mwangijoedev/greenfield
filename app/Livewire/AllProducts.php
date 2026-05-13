<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\product;
use Livewire\WithPagination;

class AllProducts extends Component
{
    use WithPagination;

    public $category;
    public $perPage = 6;
    public $quantity = 1;
    public $search='';


    protected $queryString = ['category']; // Allows URL to track category state

    public function mount()
    {
        if (!$this->category) {
            $this->category = product::distinct()->pluck('category')->first();
        }
    }

    public function addToCart()
    {
        $this->validate([
            'quantity' => 'required|integer|min:1',
        ]);

        // Logic to add item(s) to cart...

        session()->flash('success', 'Item(s) added to cart.');
    }

    public function updatingCategory()
    {
        $this->resetPage();
    }

    public function render()
    {
        $categories = product::distinct()->pluck('category');

        return view('livewire.all-products', [
            'categories' => $categories,
            'products' => product::search($this->search)->where('category', $this->category)
                    ->latest()->paginate($this->perPage),
        ]);
    }
}
