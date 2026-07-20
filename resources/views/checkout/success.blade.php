@extends('layouts.app')
@section('content')
<div class="container mx-auto text-center py-20">
    <h1 class="text-4xl text-green-600">✅ Order Placed Successfully!</h1>
    <p class="text-xl mt-4">Your Order ID: <b>{{$order->order_id}}</b></p>
    <p>Total: ₹{{$order->total}}</p>
    <a href="{{route('orders.index')}}" class="text-blue-500">View Order History</a>
</div>
@endsection
