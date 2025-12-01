<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Avatar>
 */
class AvatarFactory extends Factory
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
            'image_path' => $this->faker->imageUrl(200, 200, 'people'),
            'profile_id' => \App\Models\Profile::inRandomOrder()->value('id'),
            'is_active' => $this->faker->boolean(50),

        ];
    }
}
