@extends('layouts.app')
@section('title', 'Shopping Cart')
@section('content')

<div class="max-w-7xl mx-auto px-4 py-8">
    <h1 class="text-3xl font-bold mb-6">Shopping Cart</h1>

    @if(session('success'))
        <div class="bg-green-100 text-green-700 p-3 rounded mb-4">{{ session('success') }}</div>
    @endif

    @if(count($cart) > 0)
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        {{-- LEFT: CART ITEMS --}}
        <div class="lg:col-span-2">
            <div class="bg-white rounded-lg shadow">
                @foreach($cart as $id => $item)
                <div class="flex items-center p-4 border-b">
                    <img src="{{ $item['image'] }}" class="w-20 h-20 object-contain">
                    <div class="flex-1 ml-4">
                        <p class="font-bold">{{ $item['name'] }}</p>
                        <p class="text-orange-600 font-bold">₹{{ $item['offer_price'] }}</p>
                        <p class="text-sm text-gray-500 line-through">₹{{ $item['price'] }}</p>

                        {{-- UPDATE QUANTITY --}}
                        <form action="{{ route('cart.update', $id) }}" method="POST" class="flex items-center gap-2 mt-2">
                            @csrf
                            <input type="number" name="qty" value="{{ $item['qty'] }}" min="1" class="w-16 border rounded px-2 py-1">
                            <button class="text-blue-600 text-sm">Update</button>
                        </form>

                        <div class="flex gap-4 mt-2">
                            <a href="{{ route('cart.remove', $id) }}" class="text-red-600 text-sm">Remove</a>
                            <a href="#" class="text-gray-600 text-sm">Save for Later</a>
                        </div>
                    </div>
                    <div class="text-right">
                        <p class="font-bold">₹{{ $item['offer_price'] * $item['qty'] }}</p>
                    </div>
                </div>
                @endforeach
            </div>

            {{-- COUPON + GIFT CARD --}}
            <div class="bg-white p-4 rounded-lg shadow mt-4">
                <h3 class="font-bold mb-2">Apply Coupon</h3>
                <div class="flex gap-2">
                    <input type="text" placeholder="Enter Coupon Code" class="border px-3 py-2 rounded flex-1">
                    <button class="bg-orange-600 text-white px-4 rounded">Apply</button>
                </div>
                <p class="text-sm text-gray-500 mt-1">Try: FLAT50, SAVE10</p>
            </div>
        </div>

        {{-- RIGHT: PRICE DETAILS --}}
        <div class="lg:col-span-1">
            <div class="bg-white p-4 rounded-lg shadow sticky top-24">
                <h3 class="font-bold text-lg border-b pb-2 mb-3">PRICE DETAILS</h3>

                <div class="space-y-2 text-sm">
                    <div class="flex justify-between">
                        <span>Price ({{ count($cart) }} items)</span>
                        <span>₹{{ number_format($subtotal) }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span>Shipping Charges</span>
                        <span class="text-green-600">{{ $shipping == 0 ? 'FREE' : '₹'.$shipping }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span>GST 18%</span>
                        <span>₹{{ number_format($gst, 2) }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span>Estimated Delivery</span>
                        <span class="text-green-600">2-3 Days</span>
                    </div>
                </div>

                <div class="border-t mt-3 pt-3 flex justify-between font-bold text-lg">
                    <span>Total Amount</span>
                    <span class="text-orange-600">₹{{ number_format($total, 2) }}</span>
                </div>

                <button class="bg-orange-600 text-white w-full py-3 rounded-lg font-bold mt-4 hover:bg-orange-700">
                    Place Order
                </button>
                <p class="text-xs text-center text-gray-500 mt-2">Safe and Secure Payments</p>
            </div>
        </div>
    </div>
    @else
        <div class="bg-white p-10 rounded-lg shadow text-center">
            <i data-lucide="shopping-cart" class="w-20 h-20 mx-auto text-gray-300 mb-4"></i>
            <p class="text-xl font-bold">Your cart is empty</p>
            <a href="/" class="text-orange-600 font-semibold">Continue Shopping</a>
        </div>
    @endif
</div>
<a href="{{route('checkout.index')}}" class="w-full bg-orange-500 text-white py-3 rounded-lg block text-center">Proceed to Checkout</a>
@endsection
