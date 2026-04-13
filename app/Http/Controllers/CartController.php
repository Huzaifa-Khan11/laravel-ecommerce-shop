<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Support\Facades\Auth;

class CartController extends Controller
{
    public function addToCart($id)
    {
        $product = Product::findOrFail($id);
        $cart = session()->get('cart', []);

        if(isset($cart[$id])) {
            $cart[$id]['quantity']++;
        } else {
            $cart[$id] = [
                "name" => $product->name,
                "quantity" => 1,
                "price" => $product->price,
                "image" => $product->image
            ];
        }

        session()->put('cart', $cart);
        return redirect()->back()->with('success', '🛒 Product successfully added to cart!');
    }

    public function cart()
    {
        return view('cart');
    }

    // ✅ YEH NAYA FUNCTION HAI DATABASE MEIN SAVE KARNE KE LIYE
    public function checkout()
    {
        $cart = session()->get('cart');

        if (!$cart) {
            return redirect()->back()->with('error', 'Cart is empty!');
        }

        $total = 0;
        foreach ($cart as $item) {
            $total += $item['price'] * $item['quantity'];
        }

        // 1. Order Table mein Save kiya
        $order = Order::create([
            'customer_name' => Auth::user()->name,
            'email' => Auth::user()->email,
            'total_amount' => $total,
        ]);

        // 2. Order Items Table mein Save kiya
        foreach ($cart as $item) {
            OrderItem::create([
                'order_id' => $order->id,
                'product_name' => $item['name'],
                'quantity' => $item['quantity'],
                'price' => $item['price'],
            ]);
        }

        // 3. Cart ko khali kar diya
        session()->forget('cart');

        // 4. Wapas Shop par bhej diya Success Message ke sath
        return redirect()->route('shop')->with('success', '✅ Order Placed Successfully! (Data saved in Database)');
    }
}