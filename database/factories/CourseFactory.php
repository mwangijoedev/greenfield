<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class CourseFactory extends Factory
{
    private static array $courses = [
        ['Introduction to Programming',     'Fundamentals of programming logic and problem solving.'],
        ['Web Development Basics',          'HTML, CSS, and JavaScript for beginners.'],
        ['Database Systems',                'Relational databases, SQL, and data modelling.'],
        ['Object-Oriented Programming',     'OOP principles using a modern language.'],
        ['Data Structures & Algorithms',    'Core CS concepts for efficient problem solving.'],
        ['Software Engineering',            'SDLC, agile methodologies, and project management.'],
        ['Mobile App Development',          'Building cross-platform mobile applications.'],
        ['Cloud Computing',                 'Introduction to cloud services and deployment.'],
        ['Cybersecurity Fundamentals',      'Security principles, threats, and best practices.'],
        ['Machine Learning Basics',         'Supervised and unsupervised learning concepts.'],
    ];

    public function definition(): array
    {
        [$title, $description] = fake()->unique()->randomElement(self::$courses);

        return [
            'title'       => $title,
            'description' => $description,
            'instructor'  => fake()->name(),
            'capacity'    => fake()->numberBetween(20, 50),
        ];
    }
}