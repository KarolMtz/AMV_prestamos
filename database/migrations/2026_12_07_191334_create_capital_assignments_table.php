<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('capital_assignments', function (Blueprint $table) {
            $table->id();

            $table->foreignId('collector_id')
                ->constrained('collectors')
                ->restrictOnDelete();

            // Usuario de empresa que registró la asignación.
            $table->foreignId('admin_id')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->decimal('monto', 10, 2);
            $table->string('tipo_movimiento', 30);
            $table->date('fecha_asignacion');
            $table->string('referencia')->nullable();
            $table->text('notas')->nullable();
            $table->string('estatus', 20)->default('pendiente');

            $table->timestamps();

            $table->index(['collector_id', 'fecha_asignacion']);
            $table->index('estatus');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('capital_assignments');
    }
};