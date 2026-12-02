<?php

namespace Database\Seeders;

use App\Models\Client;
use App\Models\Collector;
use Illuminate\Database\Seeder;

class ClientSeeder extends Seeder
{
    public function run(): void
    {
        $clientsByCollector = [
            'COL-DEMO-001' => [
                'Cliente Demo 001',
                'Cliente Demo 002',
            ],
            'COL-DEMO-002' => [
                'Cliente Demo 003',
                'Cliente Demo 004',
            ],
        ];

        foreach ($clientsByCollector as $collectorCode => $clientNames) {
            $collector = Collector::where('code', $collectorCode)->firstOrFail();

            foreach ($clientNames as $name) {
                Client::updateOrCreate(
                    [
                        'collector_id' => $collector->id,
                        'name' => $name,
                    ],
                    [
                        'phone' => null,
                        'address' => null,
                        'status' => 'active',
                    ],
                );
            }
        }
    }
}