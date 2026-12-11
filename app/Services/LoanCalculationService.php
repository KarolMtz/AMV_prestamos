<?php

namespace App\Services;

use App\Models\CapitalAssignment;
use App\Models\Collector;
use App\Models\Loan;
use App\Models\LoanRate;
use App\Models\CollectorCondition;
use Carbon\Carbon;

class LoanCalculationService
{
    public function availableCapital(Collector $collector): string
    {
        $assigned = CapitalAssignment::query()
            ->where('collector_id', $collector->id)
            ->whereIn('estatus', [
                CapitalAssignment::STATUS_DELIVERED,
                CapitalAssignment::STATUS_RECONCILED,
            ])
            ->sum('monto');

        $committed = \App\Models\LoanInstallment::query()
            ->whereHas('loan', function ($query) use ($collector) {
                $query->where('collector_id', $collector->id)
                    ->where('estatus', Loan::STATUS_ACTIVE);
            })
            ->selectRaw(
                'COALESCE(SUM(capital_programado - capital_pagado), 0) as saldo'
            )
            ->value('saldo');

        return number_format(max(0, (float) $assigned - (float) $committed), 2, '.', '');
    }

    public function activeRate(int $fortnights): ?LoanRate
    {
        $today = now()->toDateString();

        return LoanRate::query()
            ->where('quincenas', $fortnights)
            ->where('estatus', 'activa')
            ->where('vigente_desde', '<=', $today)
            ->where(function ($query) use ($today) {
                $query->whereNull('vigente_hasta')
                    ->orWhere('vigente_hasta', '>=', $today);
            })
            ->latest('vigente_desde')
            ->first();
    }

    public function activeCondition(Collector $collector): ?CollectorCondition
    {
        $today = now()->toDateString();

        return CollectorCondition::query()
            ->where('collector_id', $collector->id)
            ->where('estatus', 'activa')
            ->where('vigente_desde', '<=', $today)
            ->where(function ($query) use ($today) {
                $query->whereNull('vigente_hasta')
                    ->orWhere('vigente_hasta', '>=', $today);
            })
            ->latest('vigente_desde')
            ->first();
    }

    public function calculate(
        float $capital,
        int $fortnights,
        float $ratePct,
        float $companyPct,
        float $collectorPct,
        string $startDate
    ): array {
        $interest = $capital * ($ratePct / 100);
        $total = $capital + $interest;
        $companyInterest = $interest * ($companyPct / 100);
        $collectorCommission = $interest * ($collectorPct / 100);

        $capitalPerInstallment = $capital / $fortnights;
        $interestPerInstallment = $interest / $fortnights;
        $companyInterestPerInstallment = $companyInterest / $fortnights;
        $collectorCommissionPerInstallment = $collectorCommission / $fortnights;

        $start = Carbon::parse($startDate);
        $installments = [];

        for ($number = 1; $number <= $fortnights; $number++) {
            $installments[] = [
                'numero' => $number,
                'vence_el' => $start->copy()->addDays(14 * ($number - 1)),
                'capital_programado' => round($capitalPerInstallment, 2),
                'interes_programado' => round($interestPerInstallment, 2),
                'interes_empresa_programado' => round($companyInterestPerInstallment, 2),
                'comision_colocador_programada' => round($collectorCommissionPerInstallment, 2),
                'estatus' => 'pendiente',
            ];
        }

        $lastCapital = $capital - (round($capitalPerInstallment, 2) * ($fortnights - 1));
        $installments[$fortnights - 1]['capital_programado'] = round($lastCapital, 2);

        $lastInterest = $interest - (round($interestPerInstallment, 2) * ($fortnights - 1));
        $installments[$fortnights - 1]['interes_programado'] = round($lastInterest, 2);

        $lastCompany = $companyInterest - (round($companyInterestPerInstallment, 2) * ($fortnights - 1));
        $installments[$fortnights - 1]['interes_empresa_programado'] = round($lastCompany, 2);

        $lastCollector = $collectorCommission - (round($collectorCommissionPerInstallment, 2) * ($fortnights - 1));
        $installments[$fortnights - 1]['comision_colocador_programada'] = round($lastCollector, 2);

        return [
            'interes_total' => round($interest, 2),
            'total_pagar' => round($total, 2),
            'installments' => $installments,
        ];
    }
}
