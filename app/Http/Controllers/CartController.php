<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\User;
use Illuminate\Http\Request;

class CartController extends Controller
{
      // CartController.php (метод show)
      public function show(Request $request)
      {
          $cart = $request->session()->get('cart', []); // Используем метод session() из Request
          return view('cart', ['cart' => $cart]); 
      }
      
   
    public function update(Request $request)
    {
        $productId = $request->input('product_id');
        $product = Product::find($productId);
        if (!$product) {
            return redirect()->back()->with('error', 'product is not find');
        }
        $cart = session()->get('cart', []);
        if (isset($cart[$productId])) {
            $cart[$productId]['quantity']++;
        } else {
            $cart[$productId] = [
                'id' => $product->id,
                'name' => $product->name,
                'description' => $product->description,
                'price' => $product->price,
                'quantity' => 1
            ];
        }
        session()->put('cart', $cart);
        return redirect()->route('cart.show')->with('success', 'Товар добавлен в корзину!');
    }
}
