<?php

namespace App\Livewire;

use App\Models\Review;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class ReviewsComponent extends Component
{
    public $showForm = false;
    public $message;

    public function showReviewForm(){
        if(session()->has('products') || Auth::user()->role === 'admin' ){
            $this->showForm = true;
        }else{
            session()->flash('error','Add products to cart to enable this feature !');
        }
    }
    public function submitReview(){
        $this->message = $this->validate([
            'message'=>'required'
        ]);
        Review::create([
            'user_id'=>Auth::user()->id,
            'message'=>$this->message['message'],
        ]);
        $this->showForm = false;
        session()->flash('status', 'Submited. Thankyou !!');
    }

    public function delete($id){
        $review = Review::find($id);

        if ($review) {
            $review->delete();
        }
         session()->flash('status', 'Review deleted !');
    }
    public function render()
    {
        return view('livewire.reviews-component',[
            'reviews'=>Review::with('user')->get(),
        ]);
    }
}
