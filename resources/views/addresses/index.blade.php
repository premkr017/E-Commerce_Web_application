<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Saved Addresses
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">

                <!-- Success Message Flash -->
                @if(session('success'))
                    <div class="mb-4 p-4 bg-green-100 text-green-700 rounded">
                        {{ session('success') }}
                    </div>
                @endif

                <div class="flex justify-between items-center mb-6">
                    <h3 class="text-lg font-bold">Your Saved Addresses</h3>
                    <!-- Add Address Button -->
                    <a href="{{ route('addresses.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded text-sm hover:bg-blue-700 transition">
                        + Add New Address
                    </a>
                </div>

                @if($addresses->isEmpty())
                    <p class="text-gray-500">No addresses saved yet.</p>
                @else
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        @foreach($addresses as $address)
                            <div class="p-4 border rounded shadow-sm flex flex-col justify-between {{ $address->is_default ? 'border-blue-500 bg-blue-50' : 'border-gray-200' }}">
                                <div>
                                    <div class="flex justify-between items-start">
                                        <p class="font-bold text-gray-900">{{ $address->name }}</p>
                                        <span class="text-xs px-2 py-1 rounded bg-gray-200 text-gray-800 font-semibold uppercase">
                                            {{ $address->type }}
                                        </span>
                                    </div>
                                    <p class="text-gray-600 text-sm mt-1">
                                        {{ $address->address }}, {{ $address->city }}, {{ $address->state }} - {{ $address->pincode }}
                                    </p>
                                    <p class="text-gray-600 text-sm">📞 {{ $address->phone }}</p>
                                </div>

                                <!-- ✅ ACTIONS BUTTONS (EDIT, DELETE, SET DEFAULT) -->
                                <div class="mt-4 pt-3 border-t border-gray-100 flex items-center justify-between text-sm">
                                    <div>
                                        @if(!$address->is_default)
                                            <form action="{{ route('addresses.default', $address->id) }}" method="POST" class="inline">
                                                @csrf
                                                <button type="submit" class="text-blue-600 hover:underline">Set as Default</button>
                                            </form>
                                        @else
                                            <span class="text-green-600 font-medium">✔️ Default Address</span>
                                        @endif
                                    </div>

                                    <div class="flex gap-3">
                                        <!-- Edit Button -->
                                        <a href="{{ route('addresses.edit', $address->id) }}" class="text-indigo-600 hover:underline">✏️ Edit</a>

                                        <!-- Delete Button -->
                                        <form action="{{ route('addresses.destroy', $address->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this address?');" class="inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-red-600 hover:underline">🗑️ Delete</button>
                                        </form>
                                    </div>
                                </div>

                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>
