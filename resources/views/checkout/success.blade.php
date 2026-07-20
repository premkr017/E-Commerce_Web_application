<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Order Placed
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="container mx-auto text-center py-20">
                    <h1 class="text-4xl text-green-600">✅ Order Placed Successfully!</h1>
                    <p class="text-xl mt-4">Your Order ID: <b>{{$order->order_id}}</b></p>
                    <p>Total: ₹{{$order->total}}</p>
                    <a href="{{route('orders.index')}}" class="text-blue-500">View Order History</a>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

