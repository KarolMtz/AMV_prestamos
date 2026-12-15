<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('loans', function (Blueprint $table) {
            $table->foreignId('company_approved_by_user_id')->nullable()->after('approved_by_user_id')->constrained('users')->restrictOnDelete();
            $table->timestamp('company_approved_at')->nullable()->after('aprobado_en');
            $table->foreignId('approved_by_user_id')->nullable()->change();
            $table->timestamp('aprobado_en')->nullable()->change();
        });
    }

    public function down(): void
    {
        Schema::table('loans', function (Blueprint $table) {
            $table->dropConstrainedForeignId('company_approved_by_user_id');
            $table->dropColumn('company_approved_at');
            $table->foreignId('approved_by_user_id')->nullable(false)->change();
            $table->timestamp('aprobado_en')->nullable(false)->change();
        });
    }
};