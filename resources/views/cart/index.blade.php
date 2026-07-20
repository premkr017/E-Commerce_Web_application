<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            🛒 Shopping Cart
        </h2>
    </x-slot>

    <div class="max-w-7xl mx-auto px-4 py-8">
        @if(session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 p-4 rounded-lg mb-6 flex items-center gap-2">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                {{ session('success') }}
            </div>
        @endif

        @if(count($cart) > 0)
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

            {{-- LEFT: CART ITEMS --}}
            <div class="lg:col-span-2 space-y-6">
                <div class="bg-white rounded-xl shadow-md overflow-hidden">
                    @foreach($cart as $id => $item)
                    <div class="flex items-center p-5 border-b border-gray-100 last:border-b-0 hover:bg-gray-50 transition">
                        {{-- Product Image --}}
                        <div class="w-24 h-24 bg-gray-100 rounded-lg overflow-hidden flex-shrink-0">
                            <img src="{{ $item['image'] }}" alt="{{ $item['name'] }}" class="w-full h-full object-contain p-2">
                        </div>

                        {{-- Product Details --}}
                        <div class="flex-1 ml-5">
                            <p class="font-semibold text-gray-800 text-lg">{{ $item['name'] }}</p>
                            <div class="flex items-center gap-2 mt-1">
                                <p class="text-orange-600 font-bold text-xl">₹{{ $item['offer_price'] }}</p>
                                <p class="text-sm text-gray-400 line-through">₹{{ $item['price'] }}</p>
                                @php $discount = round((($item['price'] - $item['offer_price']) / $item['price']) * 100); @endphp
                                @if($discount > 0)
                                <span class="text-xs bg-green-100 text-green-700 px-2 py-0.5 rounded-full font-medium">{{ $discount }}% OFF</span>
                                @endif
                            </div>

                            {{-- Quantity Update --}}
                            <form action="{{ route('cart.update', $id) }}" method="POST" class="flex items-center gap-3 mt-3">
                                @csrf
                                <div class="flex items-center border border-gray-300 rounded-lg overflow-hidden">
                                    <button type="button" onclick="this.closest('form').querySelector('input[name=qty]').stepDown(); this.closest('form').submit();" class="px-3 py-1.5 bg-gray-100 hover:bg-gray-200 text-gray-600 font-bold transition">−</button>
                                    <input type="number" name="qty" value="{{ $item['qty'] }}" min="1" class="w-14 text-center border-x border-gray-300 py-1.5 text-sm font-medium focus:outline-none">
                                    <button type="button" onclick="this.closest('form').querySelector('input[name=qty]').stepUp(); this.closest('form').submit();" class="px-3 py-1.5 bg-gray-100 hover:bg-gray-200 text-gray-600 font-bold transition">+</button>
                                </div>
                                <button type="submit" class="text-blue-600 text-sm font-medium hover:underline">Update</button>
                            </form>

                            {{-- Action Links --}}
                            <div class="flex items-center gap-5 mt-3 text-sm">
                                <a href="{{ route('cart.remove', $id) }}" class="text-red-500 hover:text-red-700 font-medium flex items-center gap-1" onclick="return confirm('Remove this item from cart?')">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                    Remove
                                </a>
                                <a href="#" class="text-gray-500 hover:text-gray-700 font-medium flex items-center gap-1">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 5a2 2 0 012-2h10a2 2 0 012 2v16l-7-3.5L5 21V5z"/></svg>
                                    Save for Later
                                </a>
                            </div>
                        </div>

                        {{-- Item Total --}}
                        <div class="text-right ml-4 flex-shrink-0">
                            <p class="font-bold text-gray-800 text-lg">₹{{ number_format($item['offer_price'] * $item['qty']) }}</p>
                            <p class="text-xs text-gray-400 mt-1">Item Total</p>
                        </div>
                    </div>
                    @endforeach
                </div>

                {{-- Coupon Section --}}
                <div class="bg-white p-5 rounded-xl shadow-md">
                    <h3 class="font-bold text-gray-800 mb-3 flex items-center gap-2">
                        <svg class="w-5 h-5 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/></svg>
                        Apply Coupon
                    </h3>
                    <div class="flex gap-3">
                        <input type="text" placeholder="Enter Coupon Code" class="w-full border border-gray-300 px-4 py-2.5 rounded-lg focus:outline-none focus:ring-2 focus:ring-orange-500 focus:border-transparent">
                        <button class="bg-orange-600 hover:bg-orange-700 text-white px-6 py-2.5 rounded-lg font-medium transition">Apply</button>
                    </div>
                    <p class="text-xs text-gray-400 mt-2">Try: <span class="font-mono text-orange-600">FLAT50</span>, <span class="font-mono text-orange-600">SAVE10</span></p>
                </div>

                {{-- Continue Shopping Link --}}
                <a href="/" class="inline-flex items-center gap-2 text-blue-600 hover:text-blue-800 font-medium transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
                    Continue Shopping
                </a>
            </div>

            {{-- RIGHT: PRICE DETAILS SIDEBAR --}}
            <div class="lg:col-span-1">
                <div class="bg-white rounded-xl shadow-md p-6 sticky top-24">
                    <h3 class="font-bold text-gray-800 text-lg border-b border-gray-200 pb-3 mb-4">PRICE DETAILS</h3>

                    <div class="space-y-3 text-sm">
                        <div class="flex justify-between text-gray-600">
                            <span>Price <span class="text-gray-400">({{ count($cart) }} item{{ count($cart) > 1 ? 's' : '' }})</span></span>
                            <span class="text-gray-800 font-medium">₹{{ number_format($subtotal) }}</span>
                        </div>
                        <div class="flex justify-between text-gray-600">
                            <span>Shipping Charges</span>
                            <span class="{{ $shipping == 0 ? 'text-green-600 font-medium' : 'text-gray-800 font-medium' }}">
                                @if($shipping == 0)
                                    <span class="flex items-center gap-1">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                        FREE
                                    </span>
                                @else
                                    ₹{{ $shipping }}
                                @endif
                            </span>
                        </div>
                        <div class="flex justify-between text-gray-600">
                            <span>GST (18%)</span>
                            <span class="text-gray-800 font-medium">₹{{ number_format($gst, 2) }}</span>
                        </div>
                        <div class="flex justify-between text-gray-600">
                            <span>Estimated Delivery</span>
                            <span class="text-green-600 font-medium flex items-center gap-1">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                2-3 Days
                            </span>
                        </div>
                    </div>

                    {{-- Divider --}}
                    <div class="border-t border-dashed border-gray-200 mt-4 pt-4">
                        <div class="flex justify-between font-bold text-lg">
                            <span class="text-gray-800">Total Amount</span>
                            <span class="text-orange-600">₹{{ number_format($total, 2) }}</span>
                        </div>
                        <p class="text-xs text-green-600 mt-1">You'll save ₹{{ number_format($subtotal - $total + $shipping + $gst) }} on this order!</p>
                    </div>

                    {{-- Place Order Button --}}
                    <a href="{{ route('checkout.index') }}" class="w-full bg-orange-600 hover:bg-orange-700 text-white py-3.5 rounded-xl font-bold mt-6 block text-center transition shadow-lg hover:shadow-xl">
                        Proceed to Checkout
                    </a>
                    <p class="text-xs text-center text-gray-400 mt-3 flex items-center justify-center gap-1">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                        Safe &amp; Secure Payments
                    </p>
                </div>
            </div>
        </div>
        @else
            {{-- Empty Cart --}}
            <div class="bg-white rounded-xl shadow-md p-16 text-center">
                <div class="w-28 h-28 mx-auto bg-gray-100 rounded-full flex items-center justify-center mb-6">
                    <svg class="w-14 h-14 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 100 4 2 2 0 000-4z"/></svg>
                </div>
                <p class="text-2xl font-bold text-gray-800 mb-2">Your cart is empty</p>
                <p class="text-gray-500 mb-6">Looks like you haven't added anything to your cart yet</p>
                <a href="/" class="inline-block bg-orange-600 hover:bg-orange-700 text-white px-8 py-3 rounded-xl font-medium transition shadow-md">
                    Start Shopping
                </a>
            </div>
        @endif
    </div>
</x-app-layout>

