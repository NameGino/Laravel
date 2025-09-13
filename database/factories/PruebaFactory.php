<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Model>
 */
class PruebaFactory extends Factory #Para usar la convencion de nombres, se debe llamar igual que el modelo que queremos usar.
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            "name" => fake()->name(),
            "slug" => fake()->slug(),
            "content" => fake()->text(),
            "category" => fake()->word(),
            "published_at" => now(),
        ];
    }   
}
