<?php

namespace App\Livewire;

use Livewire\Component;

class SidebarNav extends Component
{
    public $isOpen = false;

    public function toggleSidebar()
    {
        $this->isOpen = !$this->isOpen;
    }

    public function render()
    {
        return view('livewire.sidebar-nav');
    }
}