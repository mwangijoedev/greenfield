<?php

namespace App\Livewire;

use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Title;
use Livewire\Component;
use App\Models\product;
use Livewire\WithPagination;

#[Title('Dashboard')]
class Dashboard extends Component
{
    use WithPagination;

    public $services;

    protected $paginationTheme = 'tailwind';

    public function render()
    {
        return view('livewire.dashboard', [
            'user'=>Auth::user(),
            'products'=>product::latest()->paginate(5),
        ]);
    }
}
