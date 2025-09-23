<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Hkgliforum>
 */
class HkgliforumFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'thread'=> $this->faker->sentence(10),
            'post'=> $this->faker->paragraph(10),
            'views'=> $this->faker->numberBetween(0,50),
            'user_id'=> $this->faker->numberBetween(1,20),
            'category_id'=> $this->faker->numberBetween(1,5),
        ];
    }
}
