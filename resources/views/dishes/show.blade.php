<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $dish->name }} - Details</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>
<body class="bg-gray-50 text-gray-800 font-sans">

    <div class="max-w-4xl mx-auto px-4 py-12">
        <a href="{{ route('dishes.index') }}" class="inline-flex items-center text-amber-600 hover:text-amber-700 font-medium mb-8 transition">
            ← Back to Full Menu
        </a>

        <div class="bg-white rounded-3xl shadow-xl overflow-hidden grid grid-cols-1 md:grid-cols-2">
            <div class="h-96 md:h-full bg-gray-200">
                @if($dish->image)
                    <img src="{{ asset('images/' . $dish->image) }}" alt="{{ $dish->name }}" class="w-full h-full object-cover">
                @else
                    <div class="w-full h-full flex items-center justify-center text-gray-400">No Image Available</div>
                @endif
            </div>

            <div class="p-8 md:p-12 flex flex-col justify-between">
                <div>
                    <span class="text-sm font-bold text-amber-500 uppercase tracking-widest block mb-2">
                        {{ $dish->category->name }}
                    </span>
                    <h1 class="text-3xl md:text-4xl font-black text-gray-900 mb-6">{{ $dish->name }}</h1>
                    <p class="text-gray-600 leading-relaxed text-lg mb-8">
                        {{ $dish->description }}
                    </p>
                </div>

                <div class="pt-6 border-t border-gray-100 flex items-center justify-between">
                    <div>
                        <span class="text-gray-400 text-sm block">Price</span>
                        <span class="text-3xl font-black text-amber-600">{{ $dish->price }} UAH</span>
                    </div>
                    
                    <button class="bg-amber-500 hover:bg-amber-600 text-white font-bold px-8 py-3 rounded-2xl transition shadow-lg shadow-amber-500/20">
                        Order Now
                    </button>
                </div>
            </div>
        </div>
    </div>

</body>
</html>

