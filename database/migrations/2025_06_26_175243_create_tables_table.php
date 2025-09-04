<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('tables', function (Blueprint $table) {
            $table->id(); // ID único para a mesa
            $table->string('table_number')->unique(); // Número ou nome da mesa (ex: "Mesa 5", "Balcão A")
            $table->integer('capacity'); // Capacidade de pessoas da mesa
            $table->string('status')->default('Disponível'); // Status da mesa (ex: Disponível, Ocupada, Limpeza)
            $table->timestamps(); // created_at e updated_at
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tables');
    }
};