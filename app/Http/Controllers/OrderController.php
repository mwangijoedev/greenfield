<?php

namespace App\Http\Controllers;

use App\Models\product;
use Illuminate\Http\Request;
use App\Models\Order;
use function PHPUnit\Framework\isEmpty;
class OrderController extends Controller
{
    public function index(){
        $orders = Order::all();

        if($orders === null){
            return back()->with('status', 'There are currently no orders yet !');
        }
        return view('order.order-summary',[
            'orders' => $orders,
        ]);
    }
}
