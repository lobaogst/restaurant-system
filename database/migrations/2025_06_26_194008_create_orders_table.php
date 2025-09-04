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
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->foreignId('table_id')->constrained()->onDelete('cascade'); // Chave estrangeira para a tabela 'tables'
            $table->string('status')->default('Pendente'); // Ex: Pendente, Em Preparo, Pronto, Entregue, Pago, Cancelado
            $table->decimal('total_amount', 8, 2)->default(0.00); // Valor total do pedido
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};