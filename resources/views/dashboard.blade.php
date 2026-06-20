<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Order History') }}
        </h2>
    </x-slot>

    <div class="py-12 bg-gray-50">
        <div class="max-w-6xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-2xl p-6">

                <div class="mb-6">
                    <a href="/dishes" class="inline-flex items-center bg-amber-500 hover:bg-amber-600 text-white font-bold px-6 py-2.5 rounded-xl shadow-md transition text-sm">
                        ← Order More Food
                    </a>
                </div>
                
                <h3 class="text-2xl font-black mb-6 text-gray-950">Your Placed Orders</h3>

                @if($orders->isEmpty())
                    <div class="text-center py-8 text-gray-500">
                        <p class="text-lg">You haven't placed any orders yet.</p>
                        <a href="/dishes" class="text-amber-600 hover:underline mt-2 inline-block font-medium">Go to Menu</a>
                    </div>
                @else
                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse">
                            <thead>
                                <tr class="border-b border-gray-200 bg-gray-50 text-gray-600 text-sm font-bold">
                                    <th class="py-3 px-4">Order ID</th>
                                    <th class="py-3 px-4">Customer Details</th>
                                    <th class="py-3 px-4">Ordered Dishes</th>
                                    <th class="py-3 px-4">Total Price</th>
                                    <th class="py-3 px-4">Status</th>
                                    <th class="py-3 px-4">Date</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100 text-sm">
                                @foreach($orders as $order)
                                    <tr class="hover:bg-gray-50/70 transition">
                                        <td class="py-4 px-4 font-bold text-gray-900">#{{ $order->id }}</td>
                                        
                                        <td class="py-4 px-4">
                                            <div class="font-semibold text-gray-950">{{ $order->name }}</div>
                                            <div class="text-xs text-gray-500">{{ $order->phone }}</div>
                                            <div class="text-xs text-gray-400 truncate max-w-[180px]" title="{{ $order->address }}">{{ $order->address }}</div>
                                        </td>
                                        
                                        <td class="py-4 px-4">
                                            <div class="space-y-1 max-w-[250px]">
                                                @foreach($order->cart_data as $id => $item)
                                                    <div class="flex justify-between text-gray-700 bg-gray-50 px-2 py-1 rounded-md text-xs">
                                                        <span>{{ $item['name'] }} <b class="text-gray-900">x{{ $item['quantity'] }}</b></span>
                                                    </div>
                                                @endforeach
                                            </div>
                                        </td>
                                        
                                        <td class="py-4 px-4 font-black text-amber-600 text-base">
                                            {{ $order->total_price }} $
                                        </td>
                                        
                                        <td class="py-4 px-4">
                                            <span class="px-2.5 py-1 rounded-full text-xs font-bold bg-amber-100 text-amber-800 capitalize">
                                                {{ $order->status }}
                                            </span>
                                        </td>
                                        
                                        <td class="py-4 px-4 text-gray-500 text-xs">
                                            {{ $order->created_at->format('d M Y, H:i') }}
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif

            </div>
        </div>
    </div>
</x-app-layout>
