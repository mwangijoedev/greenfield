<?php

namespace App\Livewire;

use Illuminate\Support\Facades\Auth;
use Livewire\Component;
use App\Models\product;

class ViewProduct extends Component
{
    public $product;
    public $id;
    public $quantity = 1;




    public function addToCart()
    {
        $this->render();
        $this->validate([
            'quantity' => 'required|integer|min:1',
        ]);

        if($this->product->available < $this->quantity){
            session()->flash('error', 'The items you added exceed the quantity in stock');
        }else{
            session()->push('products',[
                'name'=>$this->product->name,
                'quantity'=>$this->quantity,
                'price'=>$this->product->price,
                'category'=>$this->product->category,
            ]); 
            
            session()->flash('success', $this->quantity.' '.$this->product->name.' '.'Item(s) added to cart.');
        }
    }

  
    public function render()
    {
        $this->product = product::where('id', $this->id)->firstOrFail();
        return view('livewire.view-product',[
            'product'=> $this->product,
        ]);

    }
}
