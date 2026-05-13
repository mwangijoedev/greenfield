<?php

namespace App\Livewire;

use App\Models\User;
use Livewire\Component;
use App\Models\Order;
use Livewire\WithPagination;

class AllOrdersComponent extends Component
{
    use WithPagination;

    public $perPage = 5;
    public $search = '';

    public function render()
    {
        return view('livewire.all-orders-component', [
            'orders' => Order::search($this->search)->paginate($this->perPage),
        ]);
    }
}
