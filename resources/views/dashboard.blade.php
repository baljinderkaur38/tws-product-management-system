<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                
                <h3 class="text-lg font-bold mb-4">Welcome, {{ auth()->user()->name }}</h3>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div class="p-4 border rounded shadow-sm">
                        <h4 class="font-semibold">Product Catalog</h4>
                        <p class="text-sm text-gray-600 mb-2">Browse our latest products.</p>
                        <a href="{{ route('products.index') }}" class="text-blue-600 hover:underline">View Products</a>
                    </div>

                    @hasanyrole('Admin|Manager')
                    <div class="p-4 border rounded shadow-sm bg-blue-50">
                        <h4 class="font-semibold">Inventory Management</h4>
                        <p class="text-sm text-gray-600 mb-2">Add or update product listings .</p>
                        <div class="flex flex-col space-y-1">
                            <a href="{{ route('products.create') }}" class="text-blue-700 hover:underline">+ New Product</a>
                            <a href="{{ route('categories.index') }}" class="text-blue-700 hover:underline">Manage Categories </a>
                        </div>
                    </div>
                    @endhasanyrole

                    @role('Admin')
                    <div class="p-4 border rounded shadow-sm bg-red-50">
                        <h4 class="font-semibold">System Administration</h4>
                        <a href="{{ route('admin.users.index') }}" class="text-blue-700 hover:underline">Control users and system settings.<a>
                    </div>
                    @endrole
                </div>

            </div>
        </div>
    </div>
</x-app-layout>