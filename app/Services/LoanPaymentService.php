<?php

namespace App\Services;

use App\Models\Loan;
use App\Models\LoanPayment;
use App\Models\LoanPaymentAllocation;
use App\Models\LoanInstallment;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class LoanPaymentService
{
    public function register(Loan $loan, User $user, array $data): LoanPayment
    {
        return DB::transaction(function () use ($loan, $user, $data) {
            $lockedLoan = Loan::query()
                ->whereKey($loan->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($lockedLoan->estatus !== Loan::STATUS_ACTIVE) {
                throw ValidationException::withMessages([
                    'monto' => 'Solo se pueden registrar pagos para créditos activos.',
                ]);
            }

            $installments = LoanInstallment::query()
                ->where('loan_id', $lockedLoan->id)
                ->orderBy('numero')
                ->lockForUpdate()
                ->get();

            $amountCents = $this->toCents($data['monto']);
            $outstandingCents = 0;

            foreach ($installments as $installment) {
                $outstandingCents += $this->toCents($installment->capital_programado)
                    - $this->toCents($installment->capital_pagado ?? 0);

                $outstandingCents += $this->toCents($installment->interes_programado)
                    - $this->toCents($installment->interes_pagado ?? 0);
            }

            if ($amountCents > $outstandingCents) {
                throw ValidationException::withMessages([
                    'monto' => 'El pago no puede exceder el saldo pendiente del crédito.',
                ]);
            }

            $payment = $lockedLoan->payments()->create([
                'registered_by_user_id' => $user->id,
                'monto' => $this->fromCents($amountCents),
                'fecha_pago' => $data['fecha_pago'],
                'metodo' => $data['metodo'],
                'referencia' => $data['referencia'] ?? null,
                'notas' => $data['notas'] ?? null,
            ]);

            $remainingCents = $amountCents;

            foreach ($installments as $installment) {
                if ($remainingCents <= 0) {
                    break;
                }

                $interestDue = $this->toCents($installment->interes_programado)
                    - $this->toCents($installment->interes_pagado ?? 0);

                $capitalDue = $this->toCents($installment->capital_programado)
                    - $this->toCents($installment->capital_pagado ?? 0);

                if ($interestDue <= 0 && $capitalDue <= 0) {
                    continue;
                }

                // Orden de aplicación: interés de la cuota y luego capital.
                $interestApplied = min($remainingCents, max(0, $interestDue));
                $remainingCents -= $interestApplied;

                $capitalApplied = min($remainingCents, max(0, $capitalDue));
                $remainingCents -= $capitalApplied;

                if ($interestApplied === 0 && $capitalApplied === 0) {
                    continue;
                }

                $newInterestPaid = $this->toCents($installment->interes_pagado ?? 0)
                    + $interestApplied;

                $newCapitalPaid = $this->toCents($installment->capital_pagado ?? 0)
                    + $capitalApplied;

                $installmentFullyPaid =
                    $newInterestPaid >= $this->toCents($installment->interes_programado)
                    && $newCapitalPaid >= $this->toCents($installment->capital_programado);

                $installment->update([
                    'interes_pagado' => $this->fromCents($newInterestPaid),
                    'capital_pagado' => $this->fromCents($newCapitalPaid),
                    'estatus' => $installmentFullyPaid
                        ? LoanInstallment::STATUS_PAID
                        : (
                            $installment->vence_el->isPast()
                                ? LoanInstallment::STATUS_OVERDUE
                                : LoanInstallment::STATUS_PENDING
                        ),
                    'pagada_en' => $installmentFullyPaid ? now() : null,
                ]);

                LoanPaymentAllocation::create([
                    'loan_payment_id' => $payment->id,
                    'loan_installment_id' => $installment->id,
                    'capital_aplicado' => $this->fromCents($capitalApplied),
                    'interes_aplicado' => $this->fromCents($interestApplied),
                ]);
            }

            $allPaid = LoanInstallment::query()
                ->where('loan_id', $lockedLoan->id)
                ->where('estatus', '!=', LoanInstallment::STATUS_PAID)
                ->doesntExist();

            if ($allPaid) {
                $lockedLoan->update([
                    'estatus' => Loan::STATUS_COMPLETED,
                ]);
            }

            return $payment->load('allocations.installment');
        });
    }

    private function toCents(string|int|float|null $amount): int
    {
        $formatted = number_format((float) $amount, 2, '.', '');
        [$whole, $decimal] = explode('.', $formatted);

        return ((int) $whole * 100) + (int) $decimal;
    }

    private function fromCents(int $amount): string
    {
        return sprintf('%d.%02d', intdiv($amount, 100), $amount % 100);
    }
}