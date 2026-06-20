<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    // Дозволяємо Laravel записувати назву категорії
    protected $fillable = ['name'];

    // Зв'язок: Категорія має багато страв
    public function dishes()
    {
        return $this->hasMany(Dish::class);
    }
}
