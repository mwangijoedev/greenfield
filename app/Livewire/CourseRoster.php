<?php

namespace App\Livewire;

use App\Models\Course;
use Livewire\Component;
use Livewire\WithPagination;

class CourseRoster extends Component
{
    use WithPagination;

    public Course $course;

    /**
     * Mount the component with the specific course.
     */
    public function mount(Course $course)
    {
        $this->course = $course;
    }

    /**
     * Allow an admin to manually remove a student from the course.
     */
    public function removeStudent($userId)
    {
        // Detach the specific user from this course
        $this->course->users()->detach($userId);

        session()->flash('success', 'The student has been successfully removed from this course.');
    }

    public function render()
    {
        // Get the paginated list of students enrolled in this course.
        // We use the pivot table timestamp to show when they registered.
        $students = $this->course->users()
            ->orderByPivot('created_at', 'desc')
            ->paginate(15);

        // Get the current total enrollment count
        $enrolledCount = $this->course->users()->count();

        return view('livewire.course-roster', [
            'students' => $students,
            'enrolledCount' => $enrolledCount,
        ]);
    }
}