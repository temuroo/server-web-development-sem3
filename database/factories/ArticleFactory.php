<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class ArticleFactory extends Factory
{
    public function definition(): array
    {
        $images = fake()->randomElement([
            ['preview.webp', 'full.webp'],
            ['preview_2.webp', 'full_2.jpeg'],
        ]);

        return [
            'name' => fake()->sentence(5),
            'date' => fake()->date(),
            'preview_image' => $images[0],
            'full_image' => $images[1],
            'shortDesc' => fake()->sentence(12),
            'desc' => fake()->paragraphs(3, true),
        ];
    }
}
