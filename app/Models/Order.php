<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    // Campos que podem ser preenchidos em massa
    protected $fillable = [
        'table_id',
        'total_amount',
        'status',
        'observations',
    ];

    /**
     * Define o relacionamento com o modelo Table.
     * Um Order pertence a uma Table.
     */
    public function table()
    {
        return $this->belongsTo(Table::class);
    }

    /**
     * Define o relacionamento com o modelo OrderItem.
     * Um Order tem muitos OrderItems.
     */
    public function orderItems()
    {
        return $this->hasMany(OrderItem::class);
    }
}
