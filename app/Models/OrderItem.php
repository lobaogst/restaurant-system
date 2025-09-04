<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OrderItem extends Model
{
    use HasFactory;

    // Campos que podem ser preenchidos em massa
    protected $fillable = [
        'order_id',
        'product_id',
        'quantity',
        'price',    // Preço do produto no momento do pedido
        'subtotal', // Subtotal para este item
    ];

    /**
     * Define o relacionamento com o modelo Order.
     * Um OrderItem pertence a um Order.
     */
    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    /**
     * Define o relacionamento com o modelo Product.
     * Um OrderItem pertence a um Product.
     */
    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}
