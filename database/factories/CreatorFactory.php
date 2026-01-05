<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Creator>
 */
class CreatorFactory extends Factory
{
    public function definition(): array
    {
        return [
            'instagram_user_pk' => fake()->randomNumber(9),
            'instagram_username' => fake()->userName(),
            'instagram_full_name' => fake()->name(),
            'instagram_follower_count' => fake()->randomNumber(4),
            'instagram_biography' => fake()->text(100),
            'instagram_media_count' => fake()->numberBetween(0, 5000),
            'instagram_external_url' => fake()->url(),
            'instagram_contact_email' => fake()->email(),
            'instagram_contact_phone_number' => fake()->phoneNumber(),
            'profile_img_path' => '/path/to/image'
        ];
    }
}
