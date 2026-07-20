@extends('layouts.app')
@section('content')
<div class="container mx-auto px-4 py-8 grid-cols-1 md:grid-cols-3 gap-8">

    {{-- LEFT: 2/3 --}}
    <div class="md:col-span-2">
        <form action="{{route('checkout.place')}}" method="POST"> @csrf
        <h2 class="text-2xl font-bold mb-4">1. Billing Address</h2>
        @foreach($addresses as $a)
        <label class="border p-3 block mb-2">
            <input type="radio" name="billing_address" value="{{$a->id}}" required>
            {{$a->name}}, {{$a->address}}, {{$a->city}} - {{$a->pincode}}
        </label>
        @endforeach

        <h2 class="text-2xl font-bold mt-6 mb-4">2. Shipping Address</h2>
        @foreach($addresses as $a)
        <label class="border p-3 block mb-2">
            <input type="radio" name="shipping_address" value="{{$a->id}}" required>
            {{$a->name}}, {{$a->address}}, {{$a->city}}
        </label>
        @endforeach
        <a href="{{route('addresses.create')}}" class="text-blue-500">+ Add New Address</a>

        <h2 class="text-2xl font-bold mt-6 mb-4">3. Delivery Options</h2>
        <label class="border p-3 block"><input type="radio" name="delivery_option" value="standard" checked> Standard - Free in 3-5 Days</label>
        <label class="border p-3 block"><input type="radio" name="delivery_option" value="express"> Express - ₹99 in 1-2 Days</label>

        <h2 class="text-2xl font-bold mt-6 mb-4">4. Payment Options</h2>
        <label class="border p-3 block"><input type="radio" name="payment_method" value="cod" checked> Cash on Delivery</label>
        <label class="border p-3 block"><input type="radio" name="payment_method" value="upi"> UPI / Card / Netbanking</label>

        <button class="w-full bg-orange-500 text-white py-3 mt-6 rounded-lg text-lg">Place Order</button>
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

            {{-- COUPON --}}
            <form action="{{route('coupon.apply')}}" method="POST" class="flex mt-2"> @csrf
                <input name="code" placeholder="Coupon Code" class="border p-2 w-full">
                <button class="bg-gray-800 text-white px-3">Apply</button>
            </form>
            @if(session('coupon'))
            <p class="text-green-600">Coupon {{session('coupon')['code']}}: -₹{{session('coupon')['discount']}}</p>
            @endif

            <hr class="my-2">
            <p class="flex justify-between font-bold text-lg">Total: <span>₹{{round($total - (session('coupon')['discount']??0))}}</span></p>
        </div>
    </div>
</div>
@endsection
@extends('layouts.app')
@section('content')
<div class="container mx-auto p-8">
    <h2>Total: ₹{{$total}}</h2>
    <button id="rzp-button" class="bg-orange-500 text-white px-6 py-3 rounded">Pay Now</button>
</div>

<script src="https://checkout.razorpay.com/v1/checkout.js"></script>
<script>
document.getElementById('rzp-button').onclick = function(e){
    e.preventDefault();

    let amount = {{$total * 100}}; // INR to paise

    // 1. Backend se order create karo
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
        if(data.error) { alert(data.error); return; }

        // 2. Razorpay Modal open karo
        var options = {
            "key": "{{env('RAZORPAY_KEY_ID')}}", // only KEY_ID
            "amount": data.amount,
            "currency": data.currency,
            "name": "YourShop",
            "description": "Test Transaction",
            "order_id": data.order_id,
            "handler": function (response){
                // 3. Payment success ke baad verify karo
                verifyPayment(response);
            },
            "prefill": {
                "name": "{{Auth::user()->name}}",
                "email": "{{Auth::user()->email}}"
            },
            "theme": { "color": "#F37254" },
            "modal": {
                "ondismiss": function(){
                    alert('Payment Cancelled');
                }
            }
        };
        var rzp = new Razorpay(options);
        rzp.on('payment.failed', function (response){
            alert('Payment Failed: ' + response.error.description);
        });
        rzp.open();
    })
    .catch(err => alert('Something went wrong'));
}

function verifyPayment(paymentResponse){
    fetch("{{route('api.verify.payment')}}", {
        method: "POST",
        headers: {
            'X-CSRF-TOKEN': '{{ csrf_token() }}',
            'Content-Type': 'application/json'
        },
        body: JSON.stringify(paymentResponse)
    })
    .then(res => res.json())
    .then(data => {
        if(data.success){
            alert('Payment Success!');
            window.location.href = "/order-success"; // success page pe bhej do
        } else {
            alert('Payment Verification Failed: ' + data.error);
        }
    })
}
</script>
@endsection
