<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Our Menu</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>
<body class="bg-gray-50 text-gray-800 font-sans">

    <div class="max-w-6xl mx-auto px-4 py-8">
        <nav class="bg-white shadow-sm mb-6">
            <div class="max-w-6xl mx-auto px-4 py-4 flex justify-between items-center">
                <a href="/dishes" class="text-xl font-bold text-amber-600">
                Lemon Bistro
                </a>
        
                <div class="flex items-center gap-6">
            
                    <a href="/cart" class="text-sm font-medium text-gray-700 hover:text-amber-600 flex items-center gap-1 transition">
                    🛒 <span class="font-bold">Cart</span>
                    </a>

                    @auth
                         <a href="/dashboard" class="text-sm font-medium text-gray-700 hover:text-amber-600 transition">
                         My Account
                        </a>
                    @else
                        <a href="/login" class="text-sm font-medium text-gray-700 hover:text-amber-600 transition">
                            Log in
                        </a>
                        <a href="/register" class="bg-amber-500 hover:bg-amber-600 text-white text-sm font-medium px-4 py-2 rounded-xl transition">
                            Register
                        </a>
                     @endauth

                </div>
            </div>
        </nav>
        <h1 class="text-4xl font-bold text-center mb-8 text-amber-600">Our Restaurant Menu</h1>

        <div class="flex flex-wrap justify-center gap-4 mb-12">
            <a href="{{ route('dishes.index') }}" 
               class="px-6 py-2 rounded-full border border-amber-500 font-medium transition
                      {{ !request()->has('category') ? 'bg-amber-500 text-white' : 'text-amber-600 hover:bg-amber-50' }}">
                All Dishes
            </a>

            @foreach($categories as $category)
                <a href="{{ route('dishes.index', ['category' => $category->id]) }}" 
                   class="px-6 py-2 rounded-full border border-amber-500 font-medium transition
                          {{ request('category') == $category->id ? 'bg-amber-500 text-white' : 'text-amber-600 hover:bg-amber-50' }}">
                    {{ $category->name }}
                </a>
            @endforeach
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @forelse($dishes as $dish)
                <div class="bg-white rounded-2xl shadow-md overflow-hidden hover:shadow-xl transition flex flex-col">
                    <div class="h-52 w-full overflow-hidden bg-gray-200">
                        @if($dish->image)
                            <img src="{{ asset('images/' . $dish->image) }}" alt="{{ $dish->name }}" class="w-full h-full object-cover">
                        @else
                            <div class="w-full h-full flex items-center justify-center text-gray-400">No Image</div>
                        @endif
                    </div>

                    <div class="p-6 flex flex-col flex-grow">
                        <span class="text-xs font-bold text-amber-500 uppercase tracking-wider mb-1">
                            {{ $dish->category->name }}
                        </span>
                        <h3 class="text-xl font-bold mb-2 text-gray-900">{{ $dish->name }}</h3>
                        <p class="text-gray-600 text-sm flex-grow mb-4">{{ $dish->description }}</p>
                        
                        <div class="flex items-center justify-between border-t pt-4 gap-2">
                            <span class="text-xl font-black text-amber-600">{{ $dish->price }} $</span>
    
                            <div class="flex items-center gap-2">
                                 <a href="/dish/{{ $dish->id }}" class="text-gray-500 hover:text-gray-700 px-2 py-2 text-sm font-medium">Details</a>
        
                                <form action="{{ route('cart.add', $dish->id) }}" method="POST">
                                     @csrf <button type="submit" class="bg-amber-500 hover:bg-amber-600 text-white font-bold px-4 py-2 rounded-xl text-sm transition">
                                         Buy
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-span-full text-center py-12">
                    <p class="text-gray-500 text-lg">No dishes found in this category.</p>
                </div>
            @endforelse
        </div>
    </div>

</body>
</html>
