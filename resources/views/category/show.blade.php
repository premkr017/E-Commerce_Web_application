@extends('layouts.app')
@section('title', $category_name)
@section('content')

<div class="max-w-7xl mx-auto px-4 py-8">
    <h1 class="text-3xl font-bold mb-6">{{ $category_name }}</h1>

    <div class="grid grid-cols-1 lg:grid-cols-4 gap-6">

        {{-- LEFT: FILTER SIDEBAR --}}
        <div class="lg:col-span-1">
            <div class="bg-white p-4 rounded-lg shadow">
                <h2 class="text-xl font-bold mb-4 border-b pb-2">Filters</h2>

                {{-- 1. Availability --}}
                <div class="mb-4">
                    <h3 class="font-semibold mb-2">Availability</h3>
                    <label class="flex items-center"><input type="checkbox" class="mr-2"> In Stock</label>
                </div>

                {{-- 2. Category --}}
                <div class="mb-4">
                    <h3 class="font-semibold mb-2">Category</h3>
                    <p class="text-orange-600 font-bold">{{ $category_name }}</p>
                </div>

                {{-- 3. Price --}}
                <div class="mb-4">
                    <h3 class="font-semibold mb-2">Price</h3>
                    @foreach($filters['price_ranges'] as $price)
                    <label class="flex items-center"><input type="checkbox" class="mr-2"> {{ $price }}</label>
                    @endforeach
                </div>

                {{-- 4. Brand --}}
                <div class="mb-4">
                    <h3 class="font-semibold mb-2">Brand</h3>
                    @foreach($filters['brands'] as $brand)
                    <label class="flex items-center"><input type="checkbox" class="mr-2"> {{ $brand }}</label>
                    @endforeach
                </div>

                {{-- 5. Color --}}
                <div class="mb-4">
                    <h3 class="font-semibold mb-2">Color</h3>
                    <div class="flex gap-2 flex-wrap">
                        @foreach($filters['colors'] as $color)
                        <div class="w-8 h-8 rounded-full border-2 border-gray-300 cursor-pointer" style="background: {{ strtolower($color) }}"></div>
                        @endforeach
                    </div>
                </div>

                {{-- 6. Size --}}
                <div class="mb-4">
                    <h3 class="font-semibold mb-2">Size</h3>
                    <div class="flex gap-2 flex-wrap">
                        @foreach($filters['sizes'] as $size)
                        <button class="border px-3 py-1 rounded hover:border-orange-600">{{ $size }}</button>
                        @endforeach
                    </div>
                </div>

                {{-- 7. Rating --}}
                <div class="mb-4">
                    <h3 class="font-semibold mb-2">Customer Rating</h3>
                    @foreach($filters['ratings'] as $rate)
                    <label class="flex items-center"><input type="checkbox" class="mr-2"> {{ $rate }}⭐ & Up</label>
                    @endforeach
                </div>

                {{-- 8. Discount --}}
                <div class="mb-4">
                    <h3 class="font-semibold mb-2">Discount</h3>
                    @foreach($filters['discounts'] as $disc)
                    <label class="flex items-center"><input type="checkbox" class="mr-2"> {{ $disc }}</label>
                    @endforeach
                </div>

                {{-- 9. Tags --}}
                <div class="mb-4">
                    <h3 class="font-semibold mb-2">Tags</h3>
                    <label class="flex items-center"><input type="checkbox" class="mr-2"> New Arrival</label>
                    <label class="flex items-center"><input type="checkbox" class="mr-2"> Best Seller</label>
                </div>

                <button class="bg-orange-600 text-white w-full py-2 rounded">Apply Filters</button>
            </div>
        </div>

        {{-- RIGHT: PRODUCT GRID --}}
        <div class="lg:col-span-3">
            <div class="flex justify-between items-center mb-4">
                <p>{{ count($products) }} Products Found</p>
                <select class="border p-2 rounded">
                    <option>Sort by: Popularity</option>
                    <option>Price: Low to High</option>
                    <option>Price: High to Low</option>
                    <option>Newest First</option>
                </select>
            </div>

            <div class="grid grid-cols-2 md:grid-cols-3 gap-6">
                @foreach($products as $product)
                <div class="bg-white p-4 rounded-lg shadow hover:shadow-xl relative">
                    @if($product['is_new']) <span class="absolute top-2 left-2 bg-green-600 text-white text-xs px-2 py-1 rounded">NEW</span> @endif
                    @if($product['is_bestseller']) <span class="absolute top-2 right-2 bg-red-600 text-white text-xs px-2 py-1 rounded">BESTSELLER</span> @endif

                    <a href="/product/{{ $product['slug'] }}">
                        <img src="https://images.unsplash.com/photo-1562408590-e32931084e23?q=80&w=1170&auto=format&fit=crop&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D" alt="{{ $product['name'] }}" class="w-full mb-2 rounded object-cover">
                        <p class="font-bold text-gray-800">{{ $product['name'] }}</p>
                        <p class="text-sm text-gray-600">{{ $product['brand'] }}</p>
                        <div class="flex items-center gap-2 my-1">
                            <span class="bg-green-600 text-white px-2 py-0.5 rounded text-xs">{{ $product['rating'] }} ⭐</span>
                            <span class="text-sm text-gray-500">({{ rand(100, 2000) }})</span>
                        </div>
                        <p class="text-orange-600 font-bold text-lg">₹{{ number_format($product['offer_price']) }}</p>
                        <p class="text-sm"><span class="line-through text-gray-500">₹{{ number_format($product['price']) }}</span> <span class="text-green-600">{{ $product['discount'] }}% off</span></p>
                        @if(!$product['in_stock']) <p class="text-red-600 text-sm">Out of Stock</p> @endif
                    </a>
                </div>
                @endforeach
            </div>
        </div>

    </div>
</div>

@endsection
