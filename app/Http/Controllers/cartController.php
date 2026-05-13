<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\Review;
use Illuminate\Support\Facades\Auth;
use Stripe\Checkout\Session;
use Stripe\Customer;
use Stripe\Stripe;
use App\Http\Controllers\StripeController;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;


class cartController extends Controller
{
    public $products =[];
    public $reviewTab = false;
    public $message;

     public function show(){
        if(session('products') !== null ){
            $this->products = session('products');
        }
        return view('cart.cart-summary',[
            'products'=>$this->products,
            'reviewTab'=>$this->reviewTab,
        ]);
    }
    public function removeFromCart(Request $request)
    {
        $old = session('products');

        unset($old[$request->index]);

        $new = array_values($old);

        session(['products'=>$new]);
        
        return back()->with('success', 'Item removed from cart');
    }

    public function submitOrder(){

        if(session()->has('products') === false){
            return redirect('/products')->with('status', 'kindly add products to cart');
        }

        $products = session('products');
       
            //send one email to the user
            // Mail::to(Auth::user()->email)->send(new OrderConfirmation($order));
            //another email to the Admin
            // $admin = User::where('role', 'admin')->first();
            // Mail::to($admin->email)->send(new OrderConfirmation($order));
            //end of emails

        //payment processing using stripe
            //calculating overal totals

            $totals = [];
            $lineItems = [];
            foreach ($products as $product ) {
                $total=$product['quantity'] * $product['price'];
                $totals[] = $total;
                $lineItems[] = [
                'price_data' => [
                    'currency' => 'kes',
                    'product_data' => [
                        'name' => $product['name'],
                    ],
                    'unit_amount' => $product['price'] * 100,//in cents
                ],
                'quantity' => $product['quantity'],
                ];
            }

            $sumtotals = $this->totals($totals);

            //initate stripe session and retrieve the session url
            $session = $this->checkout($lineItems);


            Order::create([
                'products' => json_encode($products),
                'status' => 'unpaid',
                'total' => $sumtotals,
                'session_id' => $session->id,  
            ]);
 
            return redirect($session->url);
    }

    protected function totals(array $totals){
        $total = 0;
        for ($i=0; $i <= (count($totals)-1) ; $i++) { 
            $total += $totals[$i];
        }
        return $total;
    }

    //STRIPE checkout
    public function checkout(array $lineItems){
        $stripe = new \Stripe\StripeClient(config('stripe.sk'));

        $session = $stripe->checkout->sessions->create([
        'line_items' => $lineItems,
        'mode' => 'payment',
        'success_url' => route('checkout.success', [], true)."?session_id={CHECKOUT_SESSION_ID}", //second paarameter is arguments "empty" and the 3rd "true" is to set it as an absoute path while the concuntination asks stripe to include the sessionid while redirecting back to the success page
        'cancel_url' => route('checkout.cancel',[], true),
        ]);
        return $session;
    }



   public function success(Request $request){

        Stripe::setApiKey(config('stripe.sk'));

        $sessionId = $request->get('session_id');
        if (!$sessionId) {
            throw new \Exception('Missing session_id in request');
        }

        $session = Session::retrieve($sessionId);
        if (!$session) {
            throw new NotFoundHttpException('Session not found');
        }

        // Option 1: Customer was created manually
        if ($session->customer) {
            $customer = Customer::retrieve($session->customer);
            $customerName = $customer->name;
        } 
        // Option 2: Only customer_email was used
        else if ($session->customer_details) {
            $customerName = $session->customer_details->name;
        } 
        else {
            throw new NotFoundHttpException('No customer info found');
        }

        $order = Order::where('session_id', $sessionId)->where('status', 'unpaid')->first();
        if(!$order){
            throw new NotFoundHttpException('Order Not Found');
        }

        $order ->update([
            'status' => 'paid',
            'user_name' =>$customerName,
        ]);

        session()->forget('products');

        return view('checkout.success', compact('order'));
    }

    //relocate this review logic into the review controller
    public function leaveAReview(Request $request){
       session(['open_review_form'=>true]);
       return back();
    }
    public function submitReview(Request $request){
        $this->message = $request->validate([
            'message'=>'required|min:20'
        ]);
        Review::create([
            'user_id'=>Auth::user()->id,
            'message' => $this->message['message'],
        ]);
        
        session(['open_review_form' => false]);
        return back()->with('status', 'Submited. Thank You !!');
    }
    
}
