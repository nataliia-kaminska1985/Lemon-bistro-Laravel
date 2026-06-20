<?php

use App\Models\Dish;
use App\Http\Controllers\DishController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CartController;
use App\Models\Order;
use App\Http\Controllers\ProfileController;




// 1. Your main dishes menu (this was causing the 404 if missing)
Route::get('/dishes', [DishController::class, 'index'])->name('dishes.index');



// 2. Route for a single dish details page
Route::get('/dish/{id}', function ($id) {
    $dish = Dish::findOrFail($id);
    return view('dishes.show', ['dish' => $dish]);
});

// 3. Default welcome page redirects to your dishes menu
Route::get('/', function () {
    return redirect()->route('dishes.index');
});

Route::get('/dashboard', function () {
    // Беремо всі замовлення, сортуємо від найновіших до найстаріших
    $orders = Order::latest()->get();
    
    return view('dashboard', compact('orders'));
})->middleware(['auth'])->name('dashboard');

// Сторінка самої корзини
Route::get('/cart', [CartController::class, 'index'])->name('cart.index');

// Маршрут для додавання страви в корзину
Route::post('/cart/add/{id}', [CartController::class, 'add'])->name('cart.add');

// Маршрут для видалення страви з кошика
Route::delete('/cart/remove/{id}', [CartController::class, 'remove'])->name('cart.remove');


// Маршрути для зміни кількості товару в кошику
Route::post('/cart/increment/{id}', [CartController::class, 'increment'])->name('cart.increment');
Route::post('/cart/decrement/{id}', [CartController::class, 'decrement'])->name('cart.decrement');

// Сторінка оформлення замовлення
Route::get('/checkout', [CartController::class, 'checkout'])->name('cart.checkout');

Route::post('/checkout', [CartController::class, 'store'])->name('cart.store');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Require the Breeze authentication routes (login, register, logout, etc.)
require __DIR__.'/auth.php';
