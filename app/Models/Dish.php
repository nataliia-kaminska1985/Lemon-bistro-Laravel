<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Dish extends Model
{
    // Додали 'category_id' у список дозволених полів
    protected $fillable = ['name', 'description', 'price', 'image', 'category_id'];

    // Зв'язок: Страва належить категорії
    public function category()
    {
        return $this->belongsTo(Category::class);
    }
}
