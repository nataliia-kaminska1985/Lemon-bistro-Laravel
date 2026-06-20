<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    // Поля, які дозволено заповнювати
    protected $fillable = ['name', 'phone', 'address', 'comment', 'cart_data', 'total_price', 'status'];

    // Кажемо Laravel автоматично перетворювати масив кошика в JSON при збереженні та назад у масив при читанні
    protected $casts = [
        'cart_data' => 'array',
    ];
}
