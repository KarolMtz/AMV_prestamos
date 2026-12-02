<?php

namespace Database\Seeders;

use App\Models\Collector;
use Illuminate\Database\Seeder;

class CollectorSeeder extends Seeder
{
    public function run(): void
    {
        Collector::updateOrCreate(
            ['code' => 'COL-DEMO-001'],
            [
                'name' => 'Colocador Demo Uno',
                'phone' => null,
                'address' => null,
                'status' => 'active',
            ],
        );

        Collector::updateOrCreate(
            ['code' => 'COL-DEMO-002'],
            [
                'name' => 'Colocador Demo Dos',
                'phone' => null,
                'address' => null,
                'status' => 'active',
            ],
        );
    }
}