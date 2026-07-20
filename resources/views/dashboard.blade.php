@extends('layouts.app')
@section('content')
<div class="container mx-auto px-4 py-8">
    <h1 class="text-3xl font-bold">Hello, {{ Auth::user()->name }}</h1>

    <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mt-6">
        <a href="{{ route('profile.edit') }}" class="p-4 border rounded">👤 Manage Profile</a>
        <a href="{{ route('addresses.index') }}" class="p-4 border rounded">📍 Saved Addresses</a>
        <a href="{{ route('orders.index') }}" class="p-4 border rounded">📦 Order History</a>
        <a href="{{ route('wishlist.index') }}" class="p-4 border rounded">🤍 Wishlist</a>
        <a href="{{ route('reviews.index') }}" class="p-4 border rounded">⭐ My Reviews</a>
        <a href="{{ route('returns.index') }}" class="p-4 border rounded">↩️ Return Requests</a>
        <div class="p-4 border rounded">💰 Wallet: ₹{{ Auth::user()->wallet_balance }}</div>
        <div class="p-4 border rounded">🎁 Rewards: {{ Auth::user()->reward_points }} pts</div>
    </div>
</div>
@endsection

<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    {{ __("You're logged in!") }}
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
