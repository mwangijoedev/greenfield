<?php

namespace App\Livewire;

use App\Models\User;
use App\Models\Course;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;
use Livewire\WithPagination;

class CourseRegistration extends Component
{
    use WithPagination;

    /**
     * Register the authenticated user for a specific course.
     */
    public function register($courseId)
    {
        $id = Auth::user()->id;
        $user = User::find($id);
        $course = Course::withCount('users')->findOrFail($courseId);

        // 1. Check if the user is already registered (Fail-safe)
        if ($user->courses()->where('course_id', $courseId)->exists()) {
            session()->flash('error', "You are already registered for {$course->title}.");
            return;
        }

        // 2. Check if the course has reached its capacity
        if ($course->users_count >= $course->capacity) {
            session()->flash('error', "Registration failed. {$course->title} has reached its maximum capacity.");
            return;
        }

        // 3. Attach the user to the course (Creates the Registration record)
        $user->courses()->attach($courseId);

        session()->flash('success', "You have successfully registered for {$course->title}.");
    }

    /**
     * Drop a course the user is currently enrolled in.
     */
    public function dropCourse($courseId)
    {
        $id = Auth::user()->id;
        $user = User::find($id);
        $course = Course::findOrFail($courseId);

        // Detach the user from the course (Deletes the Registration record)
        $user->courses()->detach($courseId);

        session()->flash('success', "You have successfully dropped {$course->title}.");
    }

    public function render()
    {
        $id = Auth::user()->id;
        $user = User::find($id);

        // Get IDs of courses the user is already enrolled in
        $enrolledCourseIds = $user ? $user->courses->pluck('id')->toArray() : [];

        // Fetch enrolled courses with real-time user counts
        $enrolledCourses = $user 
            ? $user->courses()->withCount('users')->get() 
            : collect();

        // Fetch available courses (excluding ones already enrolled in)
        $availableCourses = Course::withCount('users')
            ->whereNotIn('id', $enrolledCourseIds)
            ->latest()
            ->paginate(6);

        return view('livewire.course-registration', [
            'enrolledCourses' => $enrolledCourses,
            'availableCourses' => $availableCourses,
        ]);
    }
}