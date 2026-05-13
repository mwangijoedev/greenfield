<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\User>
 */
class UserFactory extends Factory
{
    protected static ?string $password;

    public function definition(): array
    {
        return [
            'name' => fake()->name(),

            'email' => fake()->unique()->safeEmail(),

            'password' => static::$password ??= Hash::make('password'),

            'role' => 'student',
        ];
    }

    /**
     * Admin state
     */
    public function admin(): static
    {
        return $this->state(fn (array $attributes) => [
            'role' => 'admin',
        ]);
    }

    public function testUser(): static 
    {
        return $this->state(fn (array $attributes) => [
            'name' => 'Joe',
            'email' => 'mwangi74.joe@gmail.com',
            'password' => Hash::make('password'),
            'role' => 'student',
        ]);
    }
}