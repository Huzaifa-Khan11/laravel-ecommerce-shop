<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-2xl text-indigo-900 leading-tight">
            🛒 {{ __('My Shopping Cart') }}
        </h2>
    </x-slot>

    <div class="py-12 bg-gray-50 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white p-6 rounded-2xl shadow-lg">
                
                @if(session('cart'))
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="border-b-2 border-gray-200">
                                <th class="pb-3 text-gray-600">Product</th>
                                <th class="pb-3 text-gray-600">Price</th>
                                <th class="pb-3 text-gray-600">Quantity</th>
                                <th class="pb-3 text-gray-600">Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            @php $total = 0; @endphp
                            
                            @foreach(session('cart') as $id => $details)
                                @php $total += $details['price'] * $details['quantity']; @endphp
                                <tr class="border-b hover:bg-gray-50 transition">
                                    <td class="py-4 flex items-center">
                                        <img src="{{ $details['image'] }}" class="w-16 h-16 rounded-lg object-cover mr-4 shadow-sm">
                                        <span class="font-bold text-gray-800">{{ $details['name'] }}</span>
                                    </td>
                                    <td class="py-4 text-gray-600">${{ $details['price'] }}</td>
                                    <td class="py-4 font-bold">{{ $details['quantity'] }}</td>
                                    <td class="py-4 font-extrabold text-indigo-600">${{ $details['price'] * $details['quantity'] }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                    
                    <div class="mt-8 text-right border-t pt-6">
                        <h3 class="text-2xl font-bold text-gray-800">Grand Total: <span class="text-green-600">${{ $total }}</span></h3>
                        
                        <!-- ✅ YEH HAI WOH ASAL FORM WALA BUTTON JO DATA BHEJEGA -->
                        <form action="{{ route('checkout') }}" method="POST">
                            @csrf
                            <button type="submit" class="mt-4 bg-green-500 text-white px-8 py-3 rounded-xl font-bold shadow-md hover:bg-green-600 transition-all hover:-translate-y-1">
                                Proceed to Checkout 💳
                            </button>
                        </form>
                    </div>

                @else
                    <div class="text-center py-16">
                        <h3 class="text-2xl font-bold text-gray-400">Your cart is empty 😢</h3>
                        <a href="{{ route('shop') }}" class="mt-6 inline-block bg-indigo-600 text-white font-bold px-8 py-3 rounded-xl shadow hover:bg-indigo-700 transition">Go to Shop</a>
                    </div>
                @endif

            </div>
        </div>
    </div>
</x-app-layout>