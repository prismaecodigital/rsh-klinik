<?php

namespace Database\Factories;

use App\Models\Article;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Article>
 */
class ArticleFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'category_id' => null,
            'title' => ['en' => fake()->sentence(3), 'id' => fake()->sentence(3)],
            'slug' => ['en' => fake()->unique()->slug(), 'id' => fake()->unique()->slug()],
            'excerpt' => ['en' => fake()->sentence(), 'id' => fake()->sentence()],
            'content' => ['en' => fake()->paragraph(), 'id' => fake()->paragraph()],
            'alt' => null,
            'status' => 'draft',
            'published_at' => null,
        ];
    }

    public function published(): static
    {
        return $this->state(fn () => ['status' => 'published', 'published_at' => now()]);
    }
}
