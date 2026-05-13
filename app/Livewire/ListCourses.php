<?php

namespace App\Livewire;

use App\Models\Course;
use Livewire\Component;
use Livewire\WithPagination;

class ListCourses extends Component
{
    use WithPagination;

    /**
     * Delete a course by ID.
     */
    public function deleteCourse($id)
    {
        try {
            $course = Course::findOrFail($id);
            $title = $course->title;
            $course->delete();

            session()->flash('success', "Course '{$title}' has been successfully deleted.");
        } catch (\Exception $e) {
            session()->flash('error', 'Unable to delete the course. It may be tied to existing registrations.');
        }
    }

    public function render()
    {
        return view('livewire.list-courses', [
            // Fetching the latest courses with pagination
            'courses' => Course::latest()->paginate(10)
        ]);
    }
}