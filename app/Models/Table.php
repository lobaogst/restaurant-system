<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Order; // Importe o modelo Order para definir o relacionamento

class Table extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'table_number',
        'capacity',
    ];

    /**
     * Define o relacionamento: uma mesa pode ter muitos pedidos (orders).
     */
    public function orders()
    {
        return $this->hasMany(Order::class);
    }
}
