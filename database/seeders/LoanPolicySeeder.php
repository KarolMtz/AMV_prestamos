<?php

namespace Database\Seeders;

use App\Models\Collector;
use App\Models\CollectorCondition;
use App\Models\LoanRate;
use Illuminate\Database\Seeder;

class LoanPolicySeeder extends Seeder
{
    public function run(): void
    {
        $rates = [
            8 => 40.00,
            10 => 50.00,
            12 => 60.00,
            14 => 70.00,
            16 => 80.00,
            18 => 90.00,
            20 => 94.00,
        ];

        foreach ($rates as $quincenas => $tasa) {
            LoanRate::updateOrCreate(
                [
                    'quincenas' => $quincenas,
                    'vigente_desde' => '2026-12-08',
                ],
                [
                    'tasa_total_pct' => $tasa,
                    'vigente_hasta' => null,
                    'estatus' => 'activa',
                ]
            );
        }

        foreach (Collector::where('status', 'active')->get() as $collector) {
            CollectorCondition::updateOrCreate(
                [
                    'collector_id' => $collector->id,
                    'vigente_desde' => '2026-12-08',
                ],
                [
                    'empresa_pct' => 40.00,
                    'colocador_pct' => 60.00,
                    'vigente_hasta' => null,
                    'estatus' => 'activa',
                ]
            );
        }
    }
}
