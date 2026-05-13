<?php

namespace App\Livewire;

use Livewire\Component;

class DisplayProduct extends Component
{
    public $product;
    public function render()
    {
        return view('livewire.display-product');
    }
}
