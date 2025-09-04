<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'description',
        'price',
        'stock_quantity', // Certifique-se de que está como 'stock_quantity'
        'category',
        'is_available',
    ];

    /**
     * Define o relacionamento com o modelo OrderItem.
     * Um Product pode ter muitos OrderItems.
     */
    public function orderItems()
    {
        return $this->hasMany(OrderItem::class);
    }
}
