<?php

namespace App\Livewire\Courses;

use App\Models\Registration;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class MyRegistrations extends Component
{
    public function unregister(int $courseId): void
    {
        Registration::where('user_id', Auth::id())
            ->where('course_id', $courseId)
            ->delete();

        $this->dispatch('notify', type: 'success', message: 'Successfully unregistered.');
    }

    public function render()
    {
        $registrations = Registration::with('course')
            ->where('user_id', Auth::id())
            ->latest()
            ->get();

        return view('livewire.courses.my-registrations', [
            'registrations' => $registrations,
        ]);
    }
}