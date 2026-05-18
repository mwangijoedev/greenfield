<?php

namespace Database\Seeders;

use App\Models\Course;
use App\Models\Registration;
use App\Models\User;
use Illuminate\Database\Seeder;

class RegistrationSeeder extends Seeder
{
    public function run(): void
    {
        $students = User::where('role', 'student')->get();
        $courses  = Course::all();

        foreach ($students as $student) {
            // Each student registers for 1–3 random courses
            $courses->random(rand(1, 3))
                ->each(function ($course) use ($student) {
                    // Skip if course is full or student already registered
                    $alreadyRegistered = Registration::where('user_id', $student->id)
                        ->where('course_id', $course->id)
                        ->exists();

                    if (!$alreadyRegistered && !$course->isFull()) {
                        Registration::create([
                            'user_id'   => $student->id,
                            'course_id' => $course->id,
                        ]);
                    }
                });
        }
    }
}