<?php

namespace Database\Factories;

use App\Models\Setting;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Setting>
 */
class SettingFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'site_title' => fake()->company().' Portfolio',
            'meta_description' => fake()->sentence(),
            'hero_kicker' => 'Hello, I am',
            'hero_heading' => fake()->name(),
            'hero_role' => 'Full Stack Developer',
            'hero_subheading' => fake()->sentence(),
            'about_heading' => 'About me',
            'about_content' => fake()->paragraph(),
            'contact_email' => fake()->safeEmail(),
            'contact_phone' => null,
            'contact_location' => null,
            'github_url' => null,
            'linkedin_url' => null,
            'facebook_url' => null,
            'instagram_url' => null,
            'telegram_url' => null,
            'whatsapp_url' => null,
        ];
    }
}
