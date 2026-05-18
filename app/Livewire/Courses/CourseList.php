<?php

namespace App\Livewire\Courses;

use App\Models\Course;
use App\Models\Registration;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;
use Livewire\WithPagination;

class CourseList extends Component
{
    use WithPagination;

    public string $search = '';

    // Reset pagination when search changes
    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function register(int $courseId): void
    {
        $course = Course::findOrFail($courseId);

        if ($course->isFull()) {
            $this->dispatch('notify', type: 'error', message: 'Sorry, this course is full.');
            return;
        }

        $alreadyRegistered = Registration::where('user_id', Auth::id())
            ->where('course_id', $courseId)
            ->exists();

        if ($alreadyRegistered) {
            $this->dispatch('notify', type: 'error', message: 'You are already registered for this course.');
            return;
        }

        Registration::create([
            'user_id'   => Auth::id(),
            'course_id' => $courseId,
        ]);

        $this->dispatch('notify', type: 'success', message: "Registered for {$course->title}.");
    }

    public function unregister(int $courseId): void
    {
        Registration::where('user_id', Auth::id())
            ->where('course_id', $courseId)
            ->delete();

        $course = Course::findOrFail($courseId);

        $this->dispatch('notify', type: 'success', message: "Unregistered from {$course->title}.");
    }

    public function render()
    {
        $registeredCourseIds = Registration::where('user_id', Auth::id())
            ->pluck('course_id');

        $courses = Course::query()
            ->when($this->search, fn($q) =>
                $q->where('title', 'like', "%{$this->search}%")
                  ->orWhere('instructor', 'like', "%{$this->search}%")
            )
            ->withCount('registrations')
            ->latest()
            ->paginate(9);

        return view('livewire.courses.course-list', [
            'courses'             => $courses,
            'registeredCourseIds' => $registeredCourseIds,
        ]);
    }
}