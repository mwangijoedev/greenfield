<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Course>
 */
class CourseFactory extends Factory
{
    public function definition(): array
    {
        $subjects = [
            'Web Development',
            'Database Systems',
            'Computer Networks',
            'Cyber Security',
            'Artificial Intelligence',
            'Software Engineering',
            'Operating Systems',
            'Cloud Computing',
            'Mobile App Development',
            'Data Structures',
        ];

        $subject = fake()->randomElement($subjects);

        return [
            'title' => $subject,

            'code' => strtoupper(fake()->unique()->bothify('CSC###')),

            'description' => fake()->paragraph(),

            'capacity' => fake()->numberBetween(20, 80),
        ];
    }
}