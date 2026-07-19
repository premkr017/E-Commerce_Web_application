@extends('layouts.app')
@section('title', 'Home')
@section('content')

<div class="max-w-7xl mx-auto px-4">

    {{-- 1. BANNER SLIDER --}}
    <div class="swiper mySwiper rounded-xl mt-4">
        <div class="swiper-wrapper">
            <div class="swiper-slide"><img src="https://images.unsplash.com/photo-1764746250417-2cc103a45a56?q=80&w=1170&auto=format&fit=crop&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D" class="w-full rounded-xl"></div>
            <div class="swiper-slide"><img src="https://images.unsplash.com/photo-1764746250417-2cc103a45a56?q=80&w=1170&auto=format&fit=crop&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D" class="w-full rounded-xl"></div>
            <div class="swiper-slide"><img src="https://images.unsplash.com/photo-1764746250417-2cc103a45a56?q=80&w=1170&auto=format&fit=crop&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D" class="w-full rounded-xl"></div>
        </div>
        <div class="swiper-pagination"></div>
        <div class="swiper-button-next"></div>
        <div class="swiper-button-prev"></div>
    </div>

    {{-- 2. PRODUCT CATEGORIES SECTION --}}
    <h2 class="text-2xl font-bold mt-10 mb-6 text-gray-800">Shop by Category</h2>
    <div class="grid grid-cols-3 sm:grid-cols-4 md:grid-cols-5 lg:grid-cols-6 gap-4">
        @if(isset($categories) && count($categories) > 0)
            @foreach($categories as $category)
            <a href="/category/{{ Str::slug($category) }}" class="bg-white p-4 rounded-lg shadow hover:shadow-xl text-center group transition duration-300">
                <div class="w-full h-20 mb-2 overflow-hidden rounded-lg bg-orange-50 flex items-center justify-center">
                    <img
                        src="https://images.unsplash.com/photo-1764746250417-2cc103a45a56?q=80&w=1170&auto=format&fit=crop&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D"
                        alt="{{ $category }}"
                        class="w-full h-full object-cover"
                    >
                </div>
                <p class="font-semibold text-sm text-gray-700 group-hover:text-orange-600">{{ $category }}</p>
            </a>
            @endforeach
        @else
            <p class="text-red-500 col-span-full text-center">Error: Categories not found</p>
        @endif
    </div>

    {{-- 3. FEATURED PRODUCTS --}}
    <h2 class="text-2xl font-bold mt-10 mb-6 text-gray-800">Featured Products</h2>
    <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
        @for($i=1; $i<=8; $i++)
        <div class="bg-white p-4 rounded-lg shadow hover:shadow-xl transition">
            <img src="https://images.unsplash.com/photo-1764746250417-2cc103a45a56?q=80&w=1170&auto=format&fit=crop&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D" class="w-full mb-2 rounded">
            <p class="font-bold text-gray-800">Product {{$i}}</p>
            <p class="text-orange-600 font-bold text-lg">₹999</p>
            <button class="bg-orange-600 text-white w-full py-2 rounded mt-2 hover:bg-orange-700">Add to Cart</button>
        </div>
        @endfor
    </div>

    {{-- 4. OFFER BANNER --}}
    <div class="bg-gradient-to-r from-red-600 to-orange-600 text-white text-center p-6 rounded-xl my-10">
        <h2 class="text-3xl font-bold">FLASH SALE - 70% OFF</h2>
        <p class="text-lg">Ends in 24 Hours!</p>
    </div>

</div>

<script>
var swiper = new Swiper(".mySwiper", {
    pagination: { el: ".swiper-pagination", clickable: true },
    navigation: { nextEl: ".swiper-button-next", prevEl: ".swiper-button-prev" },
    loop: true,
    autoplay: {delay: 3000, disableOnInteraction: false}
});
</script>

@endsection
