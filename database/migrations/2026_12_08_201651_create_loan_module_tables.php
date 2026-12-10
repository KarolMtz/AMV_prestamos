<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('loan_rates', function (Blueprint $table) {
            $table->id();
            $table->unsignedTinyInteger('quincenas');
            $table->decimal('tasa_total_pct', 5, 2);
            $table->date('vigente_desde');
            $table->date('vigente_hasta')->nullable();
            $table->string('estatus', 20)->default('activa');
            $table->timestamps();

            $table->index(['quincenas', 'vigente_desde']);
            $table->index('estatus');
        });

        Schema::create('collector_conditions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('collector_id')
                ->constrained('collectors')
                ->restrictOnDelete();

            $table->decimal('empresa_pct', 5, 2);
            $table->decimal('colocador_pct', 5, 2);
            $table->date('vigente_desde');
            $table->date('vigente_hasta')->nullable();
            $table->string('estatus', 20)->default('activa');
            $table->timestamps();

            $table->index(['collector_id', 'vigente_desde']);
            $table->index('estatus');
        });

        Schema::create('loans', function (Blueprint $table) {
            $table->id();

            $table->foreignId('client_id')
                ->constrained('clients')
                ->restrictOnDelete();

            $table->foreignId('collector_id')
                ->constrained('collectors')
                ->restrictOnDelete();

            $table->foreignId('loan_rate_id')
                ->constrained('loan_rates')
                ->restrictOnDelete();

            $table->foreignId('collector_condition_id')
                ->constrained('collector_conditions')
                ->restrictOnDelete();

            $table->foreignId('approved_by_user_id')
                ->constrained('users')
                ->restrictOnDelete();

            $table->decimal('capital', 12, 2);
            $table->unsignedTinyInteger('quincenas');
            $table->decimal('tasa_aplicada_pct', 5, 2);
            $table->decimal('empresa_pct_snapshot', 5, 2);
            $table->decimal('colocador_pct_snapshot', 5, 2);
            $table->decimal('interes_total', 12, 2);
            $table->decimal('total_pagar', 12, 2);

            $table->date('primer_vencimiento');
            $table->string('regla_calendario', 30)
                ->default('cada_14_dias');

            $table->string('estatus', 20)->default('activo');
            $table->timestamp('aprobado_en');
            $table->text('notas')->nullable();
            $table->timestamps();

            $table->index(['collector_id', 'estatus']);
            $table->index(['client_id', 'estatus']);
        });

        Schema::create('loan_installments', function (Blueprint $table) {
            $table->id();

            $table->foreignId('loan_id')
                ->constrained('loans')
                ->restrictOnDelete();

            $table->unsignedTinyInteger('numero');
            $table->date('vence_el');

            $table->decimal('capital_programado', 12, 2);
            $table->decimal('interes_programado', 12, 2);
            $table->decimal('interes_empresa_programado', 12, 2);
            $table->decimal('comision_colocador_programada', 12, 2);

            $table->string('estatus', 20)->default('pendiente');
            $table->timestamps();

            $table->unique(['loan_id', 'numero']);
            $table->index(['vence_el', 'estatus']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('loan_installments');
        Schema::dropIfExists('loans');
        Schema::dropIfExists('collector_conditions');
        Schema::dropIfExists('loan_rates');
    }
};