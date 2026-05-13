<?php

namespace App\Livewire;

use App\Models\Course;
use Livewire\Component;
use Livewire\Attributes\Validate;

class CreateCourse extends Component
{
    // Real-time validation rules defined directly on the properties
    #[Validate('required|string|max:255')]
    public $title = '';

    #[Validate('required|string|max:255|unique:courses,code')]
    public $code = '';

    #[Validate('nullable|string')]
    public $description = '';

    #[Validate('required|integer|min:1')]
    public $capacity = 50; // Default capacity set to 50 based on schema

    /**
     * Handle the form submission
     */
    public function save()
    {
        // Executes the validation rules defined above
        $this->validate();

        // Create the new course
        Course::create([
            'title' => $this->title,
            'code' => $this->code,
            'description' => $this->description,
            'capacity' => $this->capacity,
        ]);

        // Flash a success message to the session
        session()->flash('success', "Course '{$this->title}' was successfully added to the catalog.");

        // Redirect back to the course listing page using Livewire's SPA navigation
        return $this->redirectRoute('courses.index', navigate: true);
    }

    public function render()
    {
        return view('livewire.create-course');
    }
}