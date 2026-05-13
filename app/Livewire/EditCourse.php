<?php

namespace App\Livewire;

use App\Models\Course;
use Livewire\Component;

class EditCourse extends Component
{
    // We bind the full course model to the component
    public Course $course;

    // Form properties
    public $title;
    public $code;
    public $description;
    public $capacity;

    /**
     * Mount lifecycle hook runs once when the component is loaded.
     * We use it to populate the form fields with the existing course data.
     */
    public function mount(Course $course)
    {
        $this->course = $course;
        
        $this->title = $course->title;
        $this->code = $course->code;
        $this->description = $course->description;
        $this->capacity = $course->capacity;
    }

    /**
     * Define dynamic validation rules.
     * We use a method instead of #[Validate] attributes here so we can 
     * cleanly append the current course's ID to the unique rule exclusion.
     */
    public function rules()
    {
        return [
            'title' => 'required|string|max:255',
            'code' => 'required|string|max:255|unique:courses,code,' . $this->course->id,
            'description' => 'nullable|string',
            'capacity' => 'required|integer|min:1',
        ];
    }

    /**
     * Handle the form submission to update the course.
     */
    public function update()
    {
        // Executes the rules() method
        $this->validate();

        // Update the existing model
        $this->course->update([
            'title' => $this->title,
            'code' => $this->code,
            'description' => $this->description,
            'capacity' => $this->capacity,
        ]);

        // Flash a success message to the session
        session()->flash('success', "Course '{$this->title}' was successfully updated.");

        // Redirect back to the course listing page
        return $this->redirectRoute('courses.index', navigate: true);
    }

    public function render()
    {
        return view('livewire.edit-course');
    }
}