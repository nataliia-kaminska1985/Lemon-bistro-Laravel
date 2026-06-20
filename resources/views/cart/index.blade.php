<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Shopping Cart</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>
<body class="bg-gray-50 text-gray-800">

    <nav class="bg-white shadow-sm mb-6">
        <div class="max-w-4xl mx-auto px-4 py-4 flex justify-between items-center">
            <a href="/dishes" class="text-xl font-bold text-amber-600">Lemon Bistro</a>
            <a href="/dishes" class="text-sm font-medium text-gray-600 hover:text-amber-600">Back to Menu</a>
        </div>
    </nav>

    <div class="max-w-4xl mx-auto px-4 py-8">
        <h1 class="text-3xl font-black mb-8">Your Cart</h1>

        @if(count($cart) > 0)
            <div class="bg-white rounded-2xl shadow-md p-6 mb-6">
                <div class="divide-y divide-gray-100">
                    @foreach($cart as $id => $details)
                        <div class="py-4 flex justify-between items-center border-b last:border-0">
                            <div class="flex items-center gap-4">
                                @if(isset($details['image']) && $details['image'])
                                    <img src="{{ asset('images/' . basename($details['image'])) }}" 
                                        alt="{{ $details['name'] }}" 
                                        class="w-16 h-16 object-cover rounded-xl shadow-sm flex-shrink-0">
                                @else
                                    <div class="w-16 h-16 bg-gray-100 rounded-xl flex items-center justify-center text-gray-400 text-xs flex-shrink-0">No Photo</div>
                                @endif
                                                                <div>
                                    <h3 class="font-bold text-lg text-gray-900">{{ $details['name'] }}</h3>
                                    <p class="text-sm text-gray-500">{{ $details['price'] }} $</p>
                                </div>
                            </div>

                            <div class="flex items-center gap-6">
                                <div class="flex items-center border border-gray-200 rounded-lg overflow-hidden bg-gray-50 shadow-xs">
                                    <form action="{{ route('cart.decrement', $id) }}" method="POST" class="inline">
                                        @csrf
                                        <button type="submit" class="px-3 py-1 bg-white hover:bg-gray-100 text-gray-600 font-bold text-sm transition">
                                            −
                                        </button>
                                    </form>

                                    <span class="px-3 text-gray-800 font-bold text-sm min-w-[2.5rem] text-center">
                                        {{ $details['quantity'] }}
                                    </span>

                                    <form action="{{ route('cart.increment', $id) }}" method="POST" class="inline">
                                        @csrf
                                        <button type="submit" class="px-3 py-1 bg-white hover:bg-gray-100 text-gray-600 font-bold text-sm transition">
                                            +
                                        </button>
                                    </form>
                                </div>
                                <span class="font-bold text-amber-600 text-lg w-24 text-right">{{ $details['price'] * $details['quantity'] }} $</span>
                                
                                <form action="{{ route('cart.remove', $id) }}" method="POST">
                                    @csrf
                                    @method('DELETE') <button type="submit" class="text-red-500 hover:text-red-700 font-bold p-2 text-sm transition" title="Remove item">
                                        ✕
                                    </button>
                                </form>
                            </div>
                        </div>
                   @endforeach
                </div>

                <div class="border-t pt-6 mt-6 flex justify-between items-center">
                    <span class="text-xl font-bold text-gray-950">Total Amount:</span>
                    <span class="text-3xl font-black text-amber-600">{{ $total }} $</span>
                </div>
            </div>

            <div class="flex justify-end">
                <a href="{{ route('cart.checkout') }}" class="bg-amber-500 hover:bg-amber-600 text-white font-bold px-8 py-3 rounded-xl shadow-md transition text-center">
                    Checkout Order
                </a>
            </div>
        @else
            <div class="text-center py-12">
                <p class="text-gray-500 text-lg mb-4">Your cart is completely empty.</p>
                <a href="/dishes" class="inline-block bg-amber-500 text-white font-bold px-6 py-2 rounded-xl">Go Add Some Food!</a>
            </div>
        @endif
    </div>

</body>
</html>
