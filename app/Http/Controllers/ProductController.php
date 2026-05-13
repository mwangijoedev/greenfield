<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\product;

class ProductController extends Controller
{
    public function show() {
        return view('products.create-product');
    }
    public function create(Request $request) {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string|max:2000',
            'price' => 'required|numeric|min:0',
            'category' => 'required|string',
            'available' => 'required|integer',
            'image' => 'required|image|max:2048',
        ]);

        $paths['image'] = $request->file('image')->store('products', 'public');

        Product::create([
            'name' => $validated['name'],
            'description' => $validated['description'],
            'price' => $validated['price'],
            'category' => $validated['category'],
            'available' => $validated['available'],
            'image' => $paths['image'],
        ]);

        session()->flash('success', 'Product saved successfully!');
        return redirect('/dashboard'); 
    }    

    public function addToCart(Request $request)
    {
        $product = product::where('id', $request->id)->firstOrFail();

        $validated = $request->validate([
            'quantity' => 'required|integer|min:1',
        ]);

        if($product->available < $validated['quantity']){
            return back()->with('error', 'The items you added exceed the quantity in stock');
        }else{
            session()->push('products',[
                'name'=>$product->name,
                'quantity'=>$validated['quantity'],
                'price'=>$product->price,
                'category'=>$product->category,
            ]); 
            
            return back()->with('success', $validated['quantity'].' '.$product->name.' '.'Item(s) added to cart.');

        }
    }

    public function showEdit(Request $request){
        return view('product.edit',[
            'product'=>product::where('id', $request->id)->firstOrFail(),
        ]);
    }

    public function editProduct(Request $request)
    {
        $validated = $request->validate([
            'name' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'category' => 'nullable|string|max:255',
            'price' => 'nullable|numeric|min:0',
            'available' => 'nullable|integer|min:0',
            'image' => 'nullable|image|max:2048', 
        ]);

        $product = product::where('id', $request->id)->firstOrFail();

        // if ($request->hasFile('image')) {
        //     $imagePath = $request->file('image')->store('products', 'public');
        //     $product->image = $imagePath;
        // }

        
            if ($validated['image'] !== null) {
                $imagePath = $validated['image']->store('products', 'public');
                $product->update([
                    'image'=>$imagePath,
                ]);
            }


        $product->update([
            'name' => $validated['name'] === null ? $product->name : $validated['name'],
            'description' => $validated['description'] === null ? $product->description : $validated['description'],
            'category' => $validated['category'] === null ? $product->category : $validated['category'],
            'price' => $validated['price'] === null ? $product->price : $validated['price'],
            'available' => $validated['available'] === null ? $product->available : $validated['available'],
        ]);

        session()->flash('success', 'Product updated successfully!');
        return redirect('/view'.'/'.$product->id);
    }
}
