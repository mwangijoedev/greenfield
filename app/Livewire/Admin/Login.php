<?php

namespace App\Livewire\Admin;

use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class Login extends Component
{
    public string $email = '';
    public string $password = '';
    public bool $remember = false;
    public string $errorMessage = '';

    public function login()
    {
        $validated = $this->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);
        
        if (Auth::attempt([
            'email' => $validated['email'],
            'password' => $validated['password'],
        ])) {
            session()->regenerate();
            return redirect()->intended('/dashboard');
        }else{

        $this->errorMessage = 'Invalid credentials. Please try again.';
        }
    }

    public function render()
    {
        return view('livewire.admin.login');
    }
}
