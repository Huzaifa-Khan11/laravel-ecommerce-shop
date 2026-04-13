<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-2xl text-indigo-900 leading-tight">
            🛍️ {{ __('Premium Shop') }}
        </h2>
    </x-slot>

    <!-- Naya Background Color (Gradient) -->
    <div class="py-12 bg-gradient-to-br from-indigo-50 via-white to-purple-100 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            <!-- ✅ SUCCESS MESSAGE (Jab cart mein item add hoga toh yeh green box aayega) -->
            @if(session('success'))
                <div class="mb-6 bg-green-500 text-white p-4 rounded-xl shadow-lg text-center font-bold text-lg transition-all">
                    {{ session('success') }}
                </div>
            @endif
            
            <!-- Products ka Grid -->
            <div class="grid grid-cols-1 md:grid-cols-3 lg:grid-cols-4 gap-8">
                
                @foreach($products as $product)
                <!-- Card Design with Hover Magic -->
                <div class="bg-white rounded-2xl shadow-lg hover:shadow-2xl hover:-translate-y-2 transition-all duration-300 overflow-hidden border border-gray-100">
                    
                    <img src="{{ $product->image }}" alt="{{ $product->name }}" class="w-full h-52 object-cover">
                    
                    <div class="p-5">
                        <h3 class="text-xl font-bold text-gray-800">{{ $product->name }}</h3>
                        <p class="text-gray-500 text-sm mt-2 line-clamp-2 h-10">{{ $product->description }}</p>
                        <p class="text-2xl font-extrabold text-indigo-600 mt-4">${{ $product->price }}</p>
                        
                        <!-- ✅ Add to Cart Form (Design 100% same hai, bas logic add kiya hai) -->
                        <form action="{{ route('add.to.cart', $product->id) }}" method="POST">
                            @csrf
                            <button type="submit" class="mt-5 w-full bg-gradient-to-r from-indigo-600 to-purple-600 text-white font-semibold py-2.5 rounded-xl hover:from-indigo-700 hover:to-purple-700 shadow-md hover:shadow-lg transition-all">
                                🛒 Add to Cart
                            </button>
                        </form>

                    </div>
                </div>
                @endforeach

            </div>

        </div>
    </div>
</x-app-layout>