<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * Adiciona a coluna 'observations' à tabela 'orders'.
     */
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            // Adiciona a coluna 'observations' como string, nula (nullable) e após 'table_id'
            $table->text('observations')->nullable()->after('table_id');
        });
    }

    /**
     * Reverse the migrations.
     * Remove a coluna 'observations' da tabela 'orders'.
     */
    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn('observations');
        });
    }
};