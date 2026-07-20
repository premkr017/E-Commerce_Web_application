<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Dashboard
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">

                <!-- Welcome Message -->
                <h1 class="text-3xl font-bold text-gray-900">Hello, {{ Auth::user()->name }}</h1>

                <!-- Grid Menu Options -->
                <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mt-6">
                    <a href="{{ route('profile.edit') }}" class="p-4 border rounded hover:bg-gray-50 transition block text-center md:text-left">👤 Manage Profile</a>
                    <a href="{{ route('addresses.index') }}" class="p-4 border rounded hover:bg-gray-50 transition block text-center md:text-left">📍 Saved Addresses</a>
                    <a href="{{ route('orders.index') }}" class="p-4 border rounded hover:bg-gray-50 transition block text-center md:text-left">📦 Order History</a>
                    <a href="{{ url('/wishlist') }}" class="p-4 border rounded hover:bg-gray-50 transition block text-center md:text-left">🤍 Wishlist</a>
                    <a href="{{ route('reviews.index') }}" class="p-4 border rounded hover:bg-gray-50 transition block text-center md:text-left">⭐ My Reviews</a>
                    <a href="{{ route('dashboard') }}" class="p-4 border rounded hover:bg-gray-50 transition block text-center md:text-left">↩️ Return Requests</a>
                    <div class="p-4 border rounded bg-gray-50 text-center md:text-left font-medium text-green-600">💰 Wallet: ₹{{ Auth::user()->wallet_balance ?? 0 }}</div>
                    <div class="p-4 border rounded bg-gray-50 text-center md:text-left font-medium text-indigo-600">🎁 Rewards: {{ Auth::user()->reward_points ?? 0 }} pts</div>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>
