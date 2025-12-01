<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Course>
 */
class CourseFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            //
            'name' => $this->faker->words(3, true),
            'description' => $this->faker->paragraph,
            'duration' => $this->faker->numberBetween(10, 100),
            'price' => $this->faker->randomFloat(2, 100, 1000),
            'course_code' => strtoupper($this->faker->bothify('???###')),
            'department' => $this->faker->randomElement(['Computer Science', 'Mathematics', 'Physics', 'Chemistry', 'Biology']),
            'semester' => $this->faker->randomElement(['Fall', 'Spring', 'Summer']),

        ];
    }
}
