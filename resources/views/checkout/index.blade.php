<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Checkout
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">

                {{-- LEFT: 2/3 --}}
                <div class="md:col-span-2">
                    <form id="checkout-form" action="{{route('checkout.place')}}" method="POST"> @csrf
                    <input type="hidden" name="payment_id" id="payment_id">
                    <input type="hidden" name="order_id" id="order_id">
                    <input type="hidden" name="signature" id="signature">
                    <input type="hidden" name="payment_method" id="payment_method" value="cod">

                    <h2 class="text-2xl font-bold mb-4">1. Billing Address</h2>
                    @foreach($addresses as $a)
                    <label class="border p-3 block mb-2 cursor-pointer {{ $loop->first ? 'border-blue-500 bg-blue-50' : '' }}">
                        <input type="radio" name="billing_address" value="{{$a->id}}" required {{ $loop->first ? 'checked' : '' }}>
                        {{$a->name}}, {{$a->address}}, {{$a->city}} - {{$a->pincode}}
                    </label>
                    @endforeach

                    <h2 class="text-2xl font-bold mt-6 mb-4">2. Shipping Address</h2>
                    @foreach($addresses as $a)
                    <label class="border p-3 block mb-2 cursor-pointer {{ $loop->first ? 'border-blue-500 bg-blue-50' : '' }}">
                        <input type="radio" name="shipping_address" value="{{$a->id}}" required {{ $loop->first ? 'checked' : '' }}>
                        {{$a->name}}, {{$a->address}}, {{$a->city}}
                    </label>
                    @endforeach
                    <a href="{{route('addresses.create')}}" class="text-blue-500">+ Add New Address</a>

                    <h2 class="text-2xl font-bold mt-6 mb-4">3. Delivery Options</h2>
                    <label class="border p-3 block"><input type="radio" name="delivery_option" value="standard" checked> Standard - Free in 3-5 Days</label>
                    <label class="border p-3 block"><input type="radio" name="delivery_option" value="express"> Express - ₹99 in 1-2 Days</label>

                    <h2 class="text-2xl font-bold mt-6 mb-4">4. Payment Options</h2>
                    <label class="border p-3 block"><input type="radio" name="payment_option" value="cod" checked onchange="togglePayment('cod')"> Cash on Delivery</label>
                    <label class="border p-3 block"><input type="radio" name="payment_option" value="online" onchange="togglePayment('online')"> UPI / Card / Netbanking</label>

                    <button id="place-order-btn" type="submit" class="w-full bg-orange-500 text-white py-3 mt-6 rounded-lg text-lg">Place Order</button>
                    <button id="pay-now-btn" type="button" class="w-full bg-orange-600 text-white py-3 mt-6 rounded-lg text-lg hidden">Pay ₹{{round($total - (session('coupon')['discount']??0))}}</button>
                    </form>
                </div>

                {{-- RIGHT: 1/3 ORDER SUMMARY --}}
                <div>
                    <div class="border p-4">
                        <h2 class="text-xl font-bold">Order Summary</h2>
                        @foreach($cart as $item)
                        <div class="flex justify-between py-2">
                            <p>{{$item['name']}} x {{$item['qty']}}</p>
                            <p>₹{{$item['offer_price'] * $item['qty']}}</p>
                        </div>
                        @endforeach
                        <hr>
                        <p class="flex justify-between">Subtotal: <span>₹{{$subtotal}}</span></p>
                        <p class="flex justify-between">Shipping: <span>₹{{$shipping}}</span></p>
                        <p class="flex justify-between">GST 18%: <span>₹{{round($gst)}}</span></p>

                        <hr class="my-2">
                        <p class="flex justify-between font-bold text-lg">Total: <span>₹{{round($total - (session('coupon')['discount']??0))}}</span></p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- RAZORPAY SCRIPT --}}
    <script src="https://checkout.razorpay.com/v1/checkout.js"></script>
    <script>
    function togglePayment(type){
        document.getElementById('payment_method').value = type;
        if(type == 'online'){
            document.getElementById('place-order-btn').classList.add('hidden');
            document.getElementById('pay-now-btn').classList.remove('hidden');
        } else {
            document.getElementById('place-order-btn').classList.remove('hidden');
            document.getElementById('pay-now-btn').classList.add('hidden');
        }
    }

    document.getElementById('pay-now-btn').onclick = function(e){
        e.preventDefault();
        let amount = {{ ($total - (session('coupon')['discount']??0)) * 100 }}; // paise me

        fetch("{{route('api.create.order')}}", {
            method: "POST",
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Content-Type': 'application/json'
            },
            body: JSON.stringify({amount: amount})
        })
        .then(res => res.json())
        .then(data => {
            var options = {
                "key": "{{env('RAZORPAY_KEY_ID')}}",
                "amount": data.amount,
                "currency": data.currency,
                "name": "YourShop",
                "order_id": data.order_id,
                "handler": function (response){
                    document.getElementById('payment_id').value = response.razorpay_payment_id;
                    document.getElementById('order_id').value = response.razorpay_order_id;
                    document.getElementById('signature').value = response.razorpay_signature;
                    document.getElementById('checkout-form').submit();
                },
                "prefill": {
                    "name": "{{Auth::user()->name}}",
                    "email": "{{Auth::user()->email}}"
                },
                "theme": { "color": "#F37254" }
            };
            var rzp = new Razorpay(options);
            rzp.open();
        })
    }
    </script>
</x-app-layout>

