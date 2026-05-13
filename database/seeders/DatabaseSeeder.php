<?php

namespace Database\Seeders;

use App\Models\Course;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        /*
        | Create Admin Users
        */

        User::factory()
            ->count(2)
            ->admin()
            ->create();

        /*
         Create Student Users
        */

        $students = User::factory()
            ->count(20)
            ->create();
        $students = $students->concat(
            User::factory()->testUser()->count(1)->create()
        );

        /*
         Create Courses
        */

        $courses = Course::factory()
            ->count(10)
            ->create();

        /*
        Register Students To Courses
        */

        foreach ($students as $student) {

            // Each student registers for 2–5 random courses
            $selectedCourses = $courses
                ->random(rand(2, 5))
                ->pluck('id');

            $student->courses()->attach($selectedCourses);
        }

        /*
        supper admin-testing
        */
        User::create([
            'name' => 'System Admin',
            'email' => 'admin@example.com',
            'password' => bcrypt('password'),
            'role' => 'admin',
        ]);
    }
}