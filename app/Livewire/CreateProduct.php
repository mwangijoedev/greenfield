<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\WithFileUploads;
use Illuminate\Support\Facades\Storage;
use App\Models\product;

class CreateProduct extends Component
{
    use WithFileUploads;

    public $name;
    public $description;
    public $price;
    public $category;
    public $available;
    public $image;
   

    protected $rules = [
        'name' => 'required|string|max:255',
        'description' => 'required|string|max:2000',
        'price' => 'required|numeric|min:0',
        'category' => 'required|string',
        'available' => 'required|integer',
        'image' => 'required|image|max:2048', // 2MB max
    ];

    public function save()
    {
        $this->validate();

        $paths = [];

        foreach (['image'] as $imageField) {
            if ($this->$imageField) {
                $paths[$imageField] = $this->$imageField->store('products', 'public');
            } else {
                $paths[$imageField] = null;
            }
        }

        product::create([
            'name' => $this->name,
            'description' => $this->description,
            'price' => $this->price,
            'category' => $this->category,
            'available' => $this->available,
            'image' => $paths['image'],
        ]);

        session()->flash('success', 'Product saved successfully!');
        return redirect('/products'); // Or wherever you want
    }

    public function render()
    {
        return view('livewire.create-product');
    }
}
