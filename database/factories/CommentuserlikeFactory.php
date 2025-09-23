<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Commentuserlike>
 */
class CommentuserlikeFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'likestatus'=>$this->faker->numberBetween(-1,1),
            'user_Id'=>$this->faker->numberBetween(1,20),
            'comment_Id'=>$this->faker->numberBetween(1,500)
        ];
    }
}
