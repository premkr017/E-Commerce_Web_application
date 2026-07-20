<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Add New Address
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">

                <form action="{{ route('addresses.store') }}" method="POST">
                    @csrf

                    <!-- Full Name -->
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700">Full Name</label>
                        <input type="text" name="name" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                    </div>

                    <!-- Phone Number -->
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700">Phone Number</label>
                        <input type="text" name="phone" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                    </div>

                    <!-- Complete Address -->
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700">Address Details</label>
                        <textarea name="address" rows="3" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"></textarea>
                    </div>

                    <div class="grid grid-cols-2 gap-4 mb-4">
                        <!-- City -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700">City</label>
                            <input type="text" name="city" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                        </div>
                        <!-- State -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700">State</label>
                            <input type="text" name="state" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-4 mb-6">
                        <!-- Pincode -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Pincode</label>
                            <input type="text" name="pincode" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                        </div>
                        <!-- Address Type -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Address Type</label>
                            <select name="type" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                                <option value="home">Home (All day delivery)</option>
                                <option value="work">Work (Open 10 AM - 5 PM)</option>
                            </select>
                        </div>
                    </div>

               <!-- Buttons -->
<div class="flex justify-end gap-3 mt-6">
    <a href="{{ route('addresses.index') }}"
       style="background:#e5e7eb; color:#374151; padding:8px 16px; border-radius:6px; text-decoration:none;">
       Cancel
    </a>
    <button type="submit"
       style="background:#2563eb; color:white; padding:8px 16px; border-radius:6px; border:none; cursor:pointer;">
       Save Address
    </button>
</div>
                </form>

            </div>
        </div>
    </div>
</x-app-layout>
