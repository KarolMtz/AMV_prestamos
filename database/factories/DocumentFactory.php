<?php

namespace Database\Factories;

use App\Models\Client;
use App\Models\Document;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Document>
 */
class DocumentFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'client_id' => Client::factory(),
            'type' => fake()->randomElement(['ine_front', 'ine_back']),
            'file_path' => fake()->filePath(),
            'verified' => false,
        ];
    }

    public function configure(): static
    {
        return $this->afterMaking(function (Document $document): void {
            $document->collector_id = $document->client->collector_id;
        });
    }
}
