@extends('layouts.app')
@section('content')
<div class="container mx-auto px-4 py-8">
    <h1 class="text-3xl font-bold mb-6">My Wishlist <span class="text-sm">({{ count($wishlist) }} items)</span></h1>

    @if(count($wishlist) > 0)
    <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
        @foreach($wishlist as $id => $item)
        <div class="border rounded-lg p-4 relative group">
            <a href="/product/{{ $item['slug'] }}">
                <img src="{{ $item['image'] }}" class="w-full h-40 object-cover rounded">
                <h3 class="font-semibold mt-2">{{ $item['name'] }}</h3>
                <p class="text-red-600 font-bold">₹{{ $item['offer_price'] }} <del class="text-gray-400 text-sm">₹{{ $item['price'] }}</del></p>
            </a>

            <div class="mt-3 flex gap-2">
                <a href="{{ route('wishlist.move', $id) }}" class="flex-1 bg-orange-500 text-white text-center py-2 rounded text-sm">Move to Cart</a>
                <a href="{{ route('wishlist.remove', $id) }}" class="bg-gray-200 px-3 py-2 rounded">❌</a>
            </div>

            {{-- SHARE BUTTON --}}
            <button onclick="shareProduct('{{ $item['name'] }}', '{{ url('/product/'.$item['slug']) }}')"
                class="absolute top-2 right-2 bg-white p-2 rounded-full shadow">🔗</button>
        </div>
        @endforeach
    </div>
    @else
    <div class="text-center py-20">
        <p class="text-xl">Your Wishlist is Empty</p>
        <a href="/" class="text-blue-500">Continue Shopping</a>
    </div>
    @endif
</div>

<script>
function shareProduct(name, url){
    if(navigator.share){
        navigator.share({ title: name, url: url })
    } else {
        navigator.clipboard.writeText(url);
        alert('Link Copied: '+url);
    }
}
</script>
@endsection
