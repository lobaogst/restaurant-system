<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddSubtotalToOrderItemsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('order_items', function (Blueprint $table) {
            // Adiciona a coluna 'subtotal' como DECIMAL(8, 2) após 'price'
            // O DECIMAL(8, 2) significa um total de 8 dígitos, sendo 2 após a vírgula (ex: 999999.99)
            $table->decimal('subtotal', 8, 2)->after('price')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('order_items', function (Blueprint $table) {
            // Remove a coluna 'subtotal' se a migração for revertida
            $table->dropColumn('subtotal');
        });
    }
}