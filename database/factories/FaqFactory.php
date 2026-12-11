<?php

namespace Database\Factories;

use App\Models\Faq;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Faq>
 */
class FaqFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'question' => ['en' => fake()->sentence().'?', 'id' => fake()->sentence().'?'],
            'answer' => ['en' => fake()->sentence(), 'id' => fake()->sentence()],
            'category' => 'General',
        ];
    }
}
