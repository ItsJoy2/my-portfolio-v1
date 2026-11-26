<?php

namespace Database\Factories;

use App\Models\Skill;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Skill>
 */
class SkillFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->randomElement(['PHP', 'Laravel', 'JavaScript']),
            'category' => fake()->randomElement(['Backend', 'Frontend', 'Tools']),
            'description' => fake()->sentence(),
            'icon' => null,
        ];
    }
}
