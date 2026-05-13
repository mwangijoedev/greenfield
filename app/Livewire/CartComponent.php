<?php

// namespace App\Livewire;

// use App\Models\Order;
// use App\Models\product;
// use App\Models\User;
// use Livewire\Component;
// use Illuminate\Support\Facades\Mail;
// use App\Mail\OrderConfirmation;
// use Illuminate\Support\Facades\Auth;
// use App\Models\Review;
 

// class CartComponent extends Component
// {
//     public $products =[];
//     public $reviewTab = false;
//     public $message;
    // public function removeFromCart($index)
    // {
    //     $old = session('products');

    //     unset($old[$index]);

    //     $new = array_values($old);

    //     session(['products'=>$new]);
        
    //     session()->flash('success', 'Item removed from cart.');
    // }

    // public function submitOrder(){
    //     //Store the cart data into an Order-model for future reference and analytics
    //     $products = session('products');
      
    //     //store the order in the db
    //     foreach ($products as $product) {
    //         Order::create([
    //         'products' => json_encode($product),
    //         'total'=>$product['quantity'] * $product['price'],
    //         ]);
    //     }
        
    //     session()->forget('products');
        
    //     session()->flash('success', 'Your order is being processed!');
    //     //send one email to the user
    //     // Mail::to(Auth::user()->email)->send(new OrderConfirmation($order));
    //     //another email to the Admin
    //     // $admin = User::where('role', 'admin')->first();
    //     // Mail::to($admin->email)->send(new OrderConfirmation($order));
    //     //end of emails
    //     session()->flash('status', 'Thankyou For Choosing glow');

    // }

//     protected function totals(array $totals){
//         $total = 0;
//         for ($i=0; $i <= (count($totals)-1) ; $i++) { 
//             $total += $totals[$i];
//         }
//         return $total;
//     }
//     public function leaveAReview(){
//         $this->reviewTab = true;
//     }
//     public function submitReview(){
//         $this->message = $this->validate([
//             'message'=>'required'
//         ]);
//         Review::create([
//             'user_id'=>Auth::user()->id,
//             'message' => $this->message['message'],
//         ]);
//         $this->reviewTab = false;
//         session()->flash('status', 'Submited. Thankyou !!');
//     }
//     public function render()
//     {
//         if(session('products') !== null ){
//             $this->products = session('products');
//         }
//         return view('livewire.cart-component',[
//             'products'=>$this->products,
//         ]);
        
//     }
// }
 