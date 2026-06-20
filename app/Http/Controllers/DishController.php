<?php

namespace App\Http\Controllers;

use App\Models\Dish;
use App\Models\Category;
use Illuminate\Http\Request;

class DishController extends Controller
{
    public function index(Request $request)
    {
        $categories = Category::all();

        if ($request->has('category')) {
            $dishes = Dish::where('category_id', $request->category)->get();
        } else {
            $dishes = Dish::all();
        }

        return view('dishes.index', compact('dishes', 'categories'));
    }
}
