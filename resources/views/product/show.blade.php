@extends('layouts.app')
@section('title', $product['name'])
@section('content')

<div class="max-w-7xl mx-auto px-4 py-8">

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">

        {{-- LEFT: IMAGES + VIDEO + 360 --}}
        <div>
            {{-- Main Image with Zoom --}}
            <div class="bg-white p-4 rounded-lg shadow mb-4">
               {{-- Is line ko change karein --}}
<img id="mainImage" src="{{ $product['image'] ?? $product['images'][0] ?? 'https://images.unsplash.com/photo-1764746250417-2cc103a45a56?q=80&w=1170&auto=format&fit=crop' }}" class="w-full h-96 object-contain zoom-image">
            </div>

            {{-- Thumbnails --}}
            <div class="flex gap-2 mb-4">
                @foreach($product['images'] as $img)
                <img src="{{ $img }}" onclick="changeImage('{{ $img }}')" class="w-20 h-20 object-contain border rounded cursor-pointer hover:border-orange-600">
                @endforeach
            </div>

            {{-- Product Video --}}
            <div class="bg-white p-4 rounded-lg shadow mb-4">
                <h3 class="font-bold mb-2">Product Video</h3>
                <iframe width="100%" height="315" src="{{ $product['video'] }}" frameborder="0" allowfullscreen class="rounded"></iframe>
            </div>

            {{-- 360 View Placeholder --}}
            <div class="bg-white p-4 rounded-lg shadow">
                <h3 class="font-bold mb-2">360° View</h3>
                <img src="https://images.unsplash.com/photo-1764746250417-2cc103a45a56?q=80&w=1170&auto=format&fit=crop&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D" class="w-full rounded">
            </div>
        </div>

        {{-- RIGHT: PRODUCT DETAILS --}}
        <div>
            <h1 class="text-3xl font-bold text-gray-800">{{ $product['name'] }}</h1>
            <div class="flex items-center gap-2 my-2">
                <span class="bg-green-600 text-white px-2 py-1 rounded text-sm">{{ $product['ratings'] }} ⭐</span>
                <span class="text-gray-600">{{ $product['reviews_count'] }} Ratings</span>
            </div>

            {{-- Price --}}
            <div class="my-4">
                <span class="text-4xl font-bold text-orange-600">₹{{ number_format($product['offer_price']) }}</span>
                <span class="line-through text-gray-500 ml-2">₹{{ number_format($product['price']) }}</span>
                <span class="text-green-600 font-bold ml-2">{{ $product['discount'] }}% off</span>
                <p class="text-sm text-gray-600">Inclusive of {{ $product['tax'] }}</p>
            </div>

            {{-- Stock --}}
            <p class="text-green-600 font-bold mb-4">{{ $product['stock_status'] }} - {{ $product['quantity'] }} left</p>

            {{-- SKU, Brand, Category --}}
            <div class="text-sm text-gray-700 space-y-1 mb-4">
                <p><b>SKU:</b> {{ $product['sku'] }}</p>
                <p><b>Barcode:</b> {{ $product['barcode'] }}</p>
                <p><b>Brand:</b> {{ $product['brand'] }}</p>
                <p><b>Category:</b> {{ $product['category'] }}</p>
            </div>
{{-- PRODUCT VARIANTS --}}
<div class="bg-white p-4 rounded-lg shadow mb-4">
    <h3 class="font-bold text-lg mb-3">Select Options</h3>

    @if(isset($product['variants']) && is_array($product['variants']))
        @foreach ($product['variants'] as $variant_name => $options)
            <div class="mb-4">
                <p class="font-semibold text-gray-700 mb-2">{{ $variant_name }}:</p>
                <div class="flex flex-wrap gap-2">
                    @foreach ($options as $option)
                        <button
                            type="button"
                            class="variant-btn border px-4 py-2 rounded-lg hover:border-orange-600 {{ isset($product['selected_variant'][$variant_name]) && $product['selected_variant'][$variant_name] == $option ? 'border-orange-600 bg-orange-50 text-orange-600' : 'border-gray-300' }}"
                            data-variant="{{ $variant_name }}"
                            data-value="{{ $option }}"
                        >
                            {{ $option }}
                        </button>
                        <form action="{{ route('cart.add', $product['slug']) }}" method="POST">
    @csrf
    <button type="submit" class="bg-orange-600 text-white px-8 py-3 rounded-lg font-bold hover:bg-orange-700 w-full">
        Add to Cart
    </button>
</form>
                    @endforeach
                </div>
            </div>
        @endforeach
    @else
        <p class="text-gray-500">No variants available for this product.</p>
    @endif
</div>
            {{-- Buttons --}}
            <div class="flex gap-4 mb-6">
                <button class="bg-orange-600 text-white px-8 py-3 rounded-lg font-bold hover:bg-orange-700">Add to Cart</button>
                <button class="bg-yellow-500 text-white px-8 py-3 rounded-lg font-bold hover:bg-yellow-600">Buy Now</button>
            </div>
<form action="{{ route('wishlist.add', $product->id?? 1) }}" method="POST">
    @csrf
    <button type="submit" class="border px-6 py-3 rounded-lg">🤍 Add to Wishlist</button>
</form>
<form action="{{ route('compare.add', $product->id?? 1) }}" method="POST">
    @csrf
    <button type="submit" class="border px-6 py-3 rounded-lg">⚖️ Add to Compare</button>
</form>
            {{-- Description --}}
            <div class="bg-white p-4 rounded-lg shadow mb-4">
                <h3 class="font-bold text-lg mb-2">Product Description</h3>
                <p class="text-gray-700">{{ $product['description'] }}</p>
            </div>

            {{-- Specifications --}}
            <div class="bg-white p-4 rounded-lg shadow mb-4">
                <h3 class="font-bold text-lg mb-2">Specifications</h3>
                @foreach($product['specifications'] as $key => $val)
                <div class="flex border-b py-2">
                    <div class="w-1/3 font-semibold">{{ $key }}</div>
                    <div class="w-2/3">{{ $val }}</div>
                </div>
                @endforeach
            </div>

            {{-- Features --}}
            <div class="bg-white p-4 rounded-lg shadow mb-4">
                <h3 class="font-bold text-lg mb-2">Features</h3>
                <ul class="list-disc list-inside">
                    @foreach($product['features'] as $feature)
                    <li>{{ $feature }}</li>
                    @endforeach
                </ul>
            </div>

            {{-- Warranty + Shipping + Return --}}
            <div class="bg-white p-4 rounded-lg shadow mb-4">
                <p><b>Warranty:</b> {{ $product['warranty'] }}</p>
                <p><b>Shipping:</b> {{ $product['shipping'] }}</p>
                <p><b>Return:</b> {{ $product['return_policy'] }}</p>
            </div>

            {{-- FAQs --}}
            <div class="bg-white p-4 rounded-lg shadow">
                <h3 class="font-bold text-lg mb-2">FAQs</h3>
                @foreach($product['faqs'] as $faq)
                <div class="border-b py-2">
                    <p class="font-semibold">Q: {{ $faq['q'] }}</p>
                    <p class="text-gray-700">A: {{ $faq['a'] }}</p>
                </div>
                @endforeach
            </div>

        </div>
    </div>
</div>

<script>
function changeImage(src) {
    document.getElementById('mainImage').src = src;
}
// Simple Zoom on Hover
document.querySelector('.zoom-image').addEventListener('mousemove', function(e) {
    // Basic zoom effect. Real zoom ke liye library lagegi
    this.style.transform = 'scale(1.5)';
    this.style.transformOrigin = `${e.offsetX}px ${e.offsetY}px`;
});
document.querySelector('.zoom-image').addEventListener('mouseleave', function() {
    this.style.transform = 'scale(1)';
});
</script>
<script>
function changeImage(src) {
    document.getElementById('mainImage').src = src;
}

// Variant Selection
document.querySelectorAll('.variant-btn').forEach(btn => {
    btn.addEventListener('click', function() {
        // Same variant group ke sabhi button se active hatado
        document.querySelectorAll(`[data-variant="${this.dataset.variant}"]`).forEach(b => {
            b.classList.remove('border-orange-600', 'bg-orange-50', 'text-orange-600');
            b.classList.add('border-gray-300');
        });
        // Click wale ko active kardo
        this.classList.add('border-orange-600', 'bg-orange-50', 'text-orange-600');
        this.classList.remove('border-gray-300');

        console.log(this.dataset.variant + ': ' + this.dataset.value); // Baad me DB me bhejenge
    });
});

// Simple Zoom on Hover
document.querySelector('.zoom-image').addEventListener('mousemove', function(e) {
    this.style.transform = 'scale(1.5)';
    this.style.transformOrigin = `${e.offsetX}px ${e.offsetY}px`;
});
document.querySelector('.zoom-image').addEventListener('mouseleave', function() {
    this.style.transform = 'scale(1)';
});
</script>

@endsection
