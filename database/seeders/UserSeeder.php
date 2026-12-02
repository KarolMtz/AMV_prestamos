<?php

namespace Database\Seeders;

use App\Models\Collector;
use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@amv.test'],
            [
                'name' => 'Administrador Demo',
                'email_verified_at' => now(),
                'password' => 'ChangeMe123!',
                'role' => User::ROLE_ADMIN,
                'collector_id' => null,
                'status' => 'active',
            ],
        );

        foreach (Collector::whereIn('code', [
            'COL-DEMO-001',
            'COL-DEMO-002',
        ])->get() as $collector) {
            $email = strtolower("{$collector->code}@amv.test");

            User::updateOrCreate(
                ['email' => $email],
                [
                    'name' => $collector->name,
                    'email_verified_at' => now(),
                    'password' => 'ChangeMe123!',
                    'role' => User::ROLE_COLOCADOR,
                    'collector_id' => $collector->id,
                    'status' => 'active',
                ],
            );
        }
    }
}