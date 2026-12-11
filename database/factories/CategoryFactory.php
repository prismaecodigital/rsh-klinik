<?php

namespace Database\Factories;

use App\Models\Category;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Category>
 */
class CategoryFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => ['en' => fake()->unique()->word(), 'id' => fake()->unique()->word()],
            'slug' => ['en' => fake()->unique()->slug(), 'id' => fake()->unique()->slug()],
            'cat_desc' => ['en' => fake()->sentence(), 'id' => fake()->sentence()],
        ];
    }
}
