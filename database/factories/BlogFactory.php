<?php

namespace Database\Factories;

use App\Models\Blog;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Blog>
 */
class BlogFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'title' => fake()->sentence(),
            'slug' => Str::slug(fake()->unique()->sentence()),
            'content' => '<p>'.fake()->paragraph().'</p>',
            'thumbnail' => null,
            'status' => 'draft',
            'user_id' => User::factory(),
        ];
    }
}
