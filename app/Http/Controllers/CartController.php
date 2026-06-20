<?php

namespace App\Http\Controllers;

use App\Models\Dish;
use Illuminate\Http\Request;
use App\Models\Order;

class CartController extends Controller
{
    // Метод для додавання страви в корзину
    public function add(Request $request, $id)
    {
        // 1. Шукаємо страву в базі даних за ID
        $dish = Dish::findOrFail($id);

        // 2. Беремо поточну корзину з сесії (якщо вона порожня, повертається порожній масив)
        $cart = session()->get('cart', []);

        // 3. Якщо така страва вже є в корзині, просто збільшуємо її кількість на 1
        if (isset($cart[$id])) {
            $cart[$id]['quantity']++;
        } else {
            // Якщо страви немає, додаємо її як новий елемент масиву
            $cart[$id] = [
                "name" => $dish->name,
                "quantity" => 1,
                "price" => $dish->price,
                "description" => $dish->description,
                "image" => $dish->image 
            ];
        }

        // 4. Зберігаємо оновлену корзину назад у сесію
        session()->put('cart', $cart);

        // 5. Повертаємо користувача назад на сторінку меню з успішним повідомленням
        return redirect()->back()->with('success', 'Dish added to cart successfully!');
    }

    // Метод для відображення сторінки корзини
    public function index()
    {
        // Отримуємо масив товарів із сесії. Якщо корзина порожня, беремо порожній масив.
        $cart = session()->get('cart', []);
        
        // Рахуємо загальну суму всіх товарів у корзині
        $total = 0;
        foreach($cart as $item) {
            $total += $item['price'] * $item['quantity'];
        }

        // Передаємо товари та загальну суму у файл resources/views/cart/index.blade.php
        return view('cart.index', compact('cart', 'total'));
    }

    // Метод для видалення конкретної страви з кошика
    public function remove($id)
    {
        // 1. Беремо поточний кошик із сесії
        $cart = session()->get('cart', []);

        // 2. Перевіряємо, чи є такий товар у кошику, і видаляємо його за ID
        if (isset($cart[$id])) {
            unset($cart[$id]);
            
            // 3. Зберігаємо оновлений кошик назад у сесію
            session()->put('cart', $cart);
        }

        // 4. Повертаємо користувача назад у кошик з повідомленням
        return redirect()->back()->with('success', 'Dish removed successfully!');
    }

    // Збільшення кількості товару на 1
    public function increment($id)
    {
        $cart = session()->get('cart', []);

        if (isset($cart[$id])) {
            $cart[$id]['quantity']++;
            session()->put('cart', $cart);
        }

        return redirect()->back();
    }

    // Зменшення кількості товару на 1
    public function decrement($id)
    {
        $cart = session()->get('cart', []);

        if (isset($cart[$id])) {
            // Якщо кількість більше 1, просто зменшуємо
            if ($cart[$id]['quantity'] > 1) {
                $cart[$id]['quantity']--;
            } else {
                // Якщо була всього 1 порція і тиснуть мінус — видаляємо страву взагалі
                unset($cart[$id]);
            }
            session()->put('cart', $cart);
        }

        return redirect()->back();
    }

    // Метод для відображення сторінки оформлення замовлення
    public function checkout()
    {
        $cart = session()->get('cart', []);

        // Якщо в кошику нічого немає, не дозволяємо оформлювати замовлення
        if (empty($cart)) {
            return redirect()->route('dishes.index')->with('error', 'Your cart is empty!');
        }

        // Показуємо сторінку оформлення і передаємо туди кошик, щоб порахувати суму
        $total = 0;
        foreach($cart as $item) {
            $total += $item['price'] * $item['quantity'];
        }

        return view('cart.checkout', compact('cart', 'total'));
    }

    // Метод для збереження замовлення в базу даних
    public function store(Request $request)
    {
        // 1. Валідація даних (перевірка, чи все заповнено правильно)
        $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'address' => 'required|string|max:500',
            'comment' => 'nullable|string',
        ]);

        // 2. Беремо кошик із сесії
        $cart = session()->get('cart', []);

        if (empty($cart)) {
            return redirect()->route('dishes.index')->with('error', 'Your cart is empty!');
        }

        // 3. Рахуємо фінальну суму
        $total = 0;
        foreach($cart as $item) {
            $total += $item['price'] * $item['quantity'];
        }

        // 4. Створюємо запис у таблиці orders
        Order::create([
            'name' => $request->name,
            'phone' => $request->phone,
            'address' => $request->address,
            'comment' => $request->comment,
            'cart_data' => $cart, // Масив автоматично конвертується в JSON завдяки $casts у моделі
            'total_price' => $total,
        ]);

        // 5. Очищаємо кошик із сесії (бо замовлення вже оформлене!)
        session()->forget('cart');

        // 6. Перенаправляємо на головну сторінку з повідомленням про успіх
        return redirect()->route('dishes.index')->with('success', 'Thank you! Your order has been placed successfully.');
    }


}
