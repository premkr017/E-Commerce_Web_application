@extends('layouts.app')
@section('content')
<div class="container mx-auto px-4 py-8">
    <h1 class="text-3xl font-bold mb-6">Compare Products <span class="text-sm">({{ count($compare) }}/4)</span></h1>

    @if(count($compare) > 1)
    <div class="overflow-x-auto">
        <table class="w-full border">
            <thead>
                <tr class="bg-gray-100">
                    <th class="border p-3 text-left">Features</th>
                    @foreach($compare as $id => $item)
                    <th class="border p-3 text-center">
                        <a href="/product/{{ $item['slug'] }}">
                            <img src="{{ $item['image'] }}" class="w-24 h-24 mx-auto object-cover">
                            <p class="font-semibold mt-2">{{ Str::limit($item['name'], 20) }}</p>
                        </a>
                        <a href="{{ route('compare.remove', $id) }}" class="text-red-500 text-sm">Remove</a>
                    </th>
                    @endforeach
                </tr>
            </thead>
            <tbody>
                {{-- PRICE COMPARE --}}
                <tr>
                    <td class="border p-3 font-bold">Price</td>
                    @foreach($compare as $item)
                    <td class="border p-3 text-center">
                        <p class="text-red-600 font-bold text-lg">₹{{ $item['offer_price'] }}</p>
                        <del class="text-gray-400">₹{{ $item['price'] }}</del>
                        <p class="text-green-600 text-sm">{{ $item['discount'] }}% Off</p>
                    </td>
                    @endforeach
                </tr>

                {{-- BRAND + RATING --}}
                <tr>
                    <td class="border p-3 font-bold">Brand</td>
                    @foreach($compare as $item) <td class="border p-3 text-center">{{ $item['brand'] }}</td> @endforeach
                </tr>
                <tr>
                    <td class="border p-3 font-bold">Rating</td>
                    @foreach($compare as $item) <td class="border p-3 text-center">⭐ {{ $item['rating'] }}</td> @endforeach
                </tr>

                {{-- SPECIFICATIONS COMPARE --}}
                @foreach($allSpecs as $spec)
                <tr>
                    <td class="border p-3 font-bold">{{ $spec }}</td>
                    @foreach($compare as $item)
                        <td class="border p-3 text-center">{{ $item['specifications'][$spec]?? '-' }}</td>
                    @endforeach
                </tr>
                @endforeach

                {{-- FEATURES COMPARE --}}
                <tr>
                    <td class="border p-3 font-bold">Key Features</td>
                    @foreach($compare as $item)
                        <td class="border p-3 text-left">
                            <ul class="list-disc list-inside text-sm">
                                @foreach($item['features'] as $f) <li>{{ $f }}</li> @endforeach
                            </ul>
                        </td>
                    @endforeach
                </tr>

                {{-- WARRANTY --}}
                <tr>
                    <td class="border p-3 font-bold">Warranty</td>
                    @foreach($compare as $item) <td class="border p-3 text-center">{{ $item['warranty'] }}</td> @endforeach
                </tr>

                {{-- BUTTON --}}
                <tr>
                    <td class="border p-3"></td>
                    @foreach($compare as $id => $item)
                        <td class="border p-3 text-center">
                            <a href="{{ route('wishlist.add', $id) }}" class="block bg-orange-500 text-white py-2 rounded">Add to Cart</a>
                        </td>
                    @endforeach
                </tr>

            </tbody>
        </table>
    </div>
    @else
    <div class="text-center py-20">
        <p class="text-xl">Add at least 2 products to compare</p>
        <a href="/" class="text-blue-500">Continue Shopping</a>
    </div>
    @endif
</div>
@endsection
