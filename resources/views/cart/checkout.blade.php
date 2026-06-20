<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Checkout</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>
<body class="bg-gray-50 text-gray-800">

    <nav class="bg-white shadow-sm mb-6">
        <div class="max-w-4xl mx-auto px-4 py-4 flex justify-between items-center">
            <a href="/dishes" class="text-xl font-bold text-amber-600">Lemon Bistro</a>
            <a href="/cart" class="text-sm font-medium text-gray-600 hover:text-amber-600">Back to Cart</a>
        </div>
    </nav>

    <div class="max-w-4xl mx-auto px-4 py-8">
        <h1 class="text-3xl font-black mb-8">Checkout Details</h1>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <div class="md:col-span-2 bg-white rounded-2xl shadow-md p-6">
                <h2 class="text-xl font-bold mb-6 text-gray-900">Delivery Information</h2>
                
                <form action="{{ route('cart.store') }}" method="POST" class="space-y-4">
                    @csrf
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-1">Your Name</label>
                        <input type="text" name="name" required class="w-full border border-gray-200 rounded-xl px-4 py-2 focus:outline-amber-500" placeholder="John Doe">
                    </div>

                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-1">Phone Number</label>
                        <input type="tel" name="phone" required class="w-full border border-gray-200 rounded-xl px-4 py-2 focus:outline-amber-500" placeholder="+380...">
                    </div>

                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-1">Delivery Address</label>
                        <input type="text" name="address" required class="w-full border border-gray-200 rounded-xl px-4 py-2 focus:outline-amber-500" placeholder="Street, building, apartment">
                    </div>

                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-1">Comment to Order (Optional)</label>
                        <textarea name="comment" rows="3" class="w-full border border-gray-200 rounded-xl px-4 py-2 focus:outline-amber-500" placeholder="E.g., don't ring the doorbell..."></textarea>
                    </div>

                    <button type="submit" class="w-full bg-amber-500 hover:bg-amber-600 text-white font-bold py-3 rounded-xl shadow-md transition mt-6">
                        Confirm & Place Order ({{ $total }} $)
                    </button>
                </form>
            </div>

            <div class="bg-white rounded-2xl shadow-md p-6 h-fit">
                <h2 class="text-xl font-bold mb-4 text-gray-900">Your Order</h2>
                <div class="divide-y divide-gray-100 max-h-60 overflow-y-auto mb-4 pr-1">
                    @foreach($cart as $id => $details)
                        <div class="py-2 flex justify-between text-sm">
                            <span class="text-gray-600">{{ $details['name'] }} <b class="text-gray-950">x{{ $details['quantity'] }}</b></span>
                            <span class="font-semibold text-gray-900">{{ $details['price'] * $details['quantity'] }} $</span>
                        </div>
                    @endforeach
                </div>
                <div class="border-t pt-4 flex justify-between items-center">
                    <span class="font-bold text-gray-900">Total:</span>
                    <span class="text-2xl font-black text-amber-600">{{ $total }} $</span>
                </div>
            </div>
        </div>
    </div>

</body>
</html>
