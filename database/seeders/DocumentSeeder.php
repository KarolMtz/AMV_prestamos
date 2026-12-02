<?php

namespace Database\Seeders;

use App\Models\Client;
use App\Models\Document;
use Illuminate\Database\Seeder;

class DocumentSeeder extends Seeder
{
    public function run(): void
    {
        $clients = Client::whereIn('name', [
            'Cliente Demo 001',
            'Cliente Demo 002',
            'Cliente Demo 003',
            'Cliente Demo 004',
        ])->get();

        foreach ($clients as $client) {
            foreach (['ine_front', 'ine_back'] as $type) {
                Document::updateOrCreate(
                    [
                        'client_id' => $client->id,
                        'type' => $type,
                    ],
                    [
                        'collector_id' => $client->collector_id,
                        // Ruta de demostración; no presupone que el archivo exista.
                        'file_path' => "demo/clients/{$client->id}/{$type}.pdf",
                        'verified' => false,
                    ],
                );
            }
        }
    }
}