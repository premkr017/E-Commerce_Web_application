<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CartController extends Controller
{
    public function index()
    {
        $cart = session()->get('cart', []);

        $subtotal = 0;
        foreach($cart as $item){
            $subtotal += $item['offer_price'] * $item['qty'];
        }

        $shipping = $subtotal > 500 ? 0 : 50;
        $gst = $subtotal * 0.18;
        $total = $subtotal + $shipping + $gst;

        return view('cart.index', compact('cart', 'subtotal', 'shipping', 'gst', 'total'));
    }

    public function update(Request $request, int $id)
    {
        $cart = session()->get('cart');
        if(isset($cart[$id])){
            $cart[$id]['qty'] = $request->qty;
            session()->put('cart', $cart);
        }
        return redirect()->route('cart.index')->with('success', 'Cart Updated');
    }

    public function remove(int $id)
    {
        $cart = session()->get('cart');
        if(isset($cart[$id])){
            unset($cart[$id]);
            session()->put('cart', $cart);
        }
        return redirect()->route('cart.index')->with('success', 'Item Removed');
    }
}

