<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('loan_installments', function (Blueprint $table) {
            $table->decimal('capital_pagado', 12, 2)->default(0);
            $table->decimal('interes_pagado', 12, 2)->default(0);
            $table->timestamp('pagada_en')->nullable();
        });

        Schema::create('loan_payments', function (Blueprint $table) {
            $table->id();

            $table->foreignId('loan_id')
                ->constrained('loans')
                ->restrictOnDelete();

            $table->foreignId('registered_by_user_id')
                ->constrained('users')
                ->restrictOnDelete();

            $table->decimal('monto', 12, 2);
            $table->date('fecha_pago');
            $table->string('metodo', 30);
            $table->string('referencia')->nullable();
            $table->text('notas')->nullable();
            $table->timestamps();

            $table->index(['loan_id', 'fecha_pago']);
        });

        Schema::create('loan_payment_allocations', function (Blueprint $table) {
            $table->id();

            $table->foreignId('loan_payment_id')
                ->constrained('loan_payments')
                ->cascadeOnDelete();

            $table->foreignId('loan_installment_id')
                ->constrained('loan_installments')
                ->restrictOnDelete();

            $table->decimal('capital_aplicado', 12, 2)->default(0);
            $table->decimal('interes_aplicado', 12, 2)->default(0);
            $table->timestamps();

            $table->unique(
                ['loan_payment_id', 'loan_installment_id'],
                'lpa_payment_installment_unique'
            );
            $table->index('loan_installment_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('loan_payment_allocations');
        Schema::dropIfExists('loan_payments');

        Schema::table('loan_installments', function (Blueprint $table) {
            $table->dropColumn([
                'capital_pagado',
                'interes_pagado',
                'pagada_en',
            ]);
        });
    }
};
