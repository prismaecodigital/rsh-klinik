<?php

namespace Database\Factories;

use App\Models\Submission;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Submission>
 */
class SubmissionFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'hash_id' => fake()->unique()->md5(),
            'name' => fake()->name(),
            'phone_number' => fake()->phoneNumber(),
            'source' => 'online',
            'payload' => ['message' => fake()->sentence()],
        ];
    }
}
