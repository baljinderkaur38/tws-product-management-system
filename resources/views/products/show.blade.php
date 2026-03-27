<x-app-layout>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div class="flex items-center gap-3">
                <a href="{{ route('products.index') }}" class="text-gray-400 hover:text-indigo-600 transition">
                    <i class="fa-solid fa-arrow-left text-lg"></i>
                </a>
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                    {{ __('Product Details') }}
                </h2>
            </div>

            @auth
                <div class="flex items-center gap-3">
                    @if(auth()->user()->hasAnyRole(['Admin', 'Manager']))
                        <a href="{{ route('products.edit', $product->slug) }}" class="flex items-center gap-2 px-4 py-2 bg-white border border-gray-200 text-gray-700 rounded-lg hover:bg-gray-50 transition shadow-sm text-sm font-bold">
                            <i class="fa-solid fa-pen-to-square text-blue-500"></i>
                            <span>Edit Product</span>
                        </a>
                    @endif
                </div>
            @endauth
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-3xl border border-gray-100">
                <div class="flex flex-col md:flex-row">
                    
                    <div class="w-full md:w-1/2 p-8 bg-gray-50/50">
                        <div class="aspect-square w-full rounded-2xl overflow-hidden shadow-lg border border-white">
                            <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" class="w-full h-full object-cover">
                        </div>
                    </div>

                    <div class="w-full md:w-1/2 p-8 lg:p-12 flex flex-col">
                        <div class="mb-6">
                            <span class="inline-block bg-indigo-100 text-indigo-700 text-[10px] px-3 py-1 rounded-full uppercase font-black tracking-widest mb-4">
                                {{ $product->category->name }}
                            </span>
                            <h1 class="text-3xl font-black text-gray-900 leading-tight mb-2">
                                {{ $product->name }}
                            </h1>
                            <div class="flex items-center gap-2 text-2xl font-bold text-indigo-600">
                                <span class="text-lg font-medium text-gray-400">$</span>
                                {{ number_format($product->price, 2) }}
                            </div>
                        </div>

                        <div class="flex-grow">
                            <h3 class="text-sm font-bold text-gray-900 uppercase tracking-wider mb-3">Description</h3>
                            <p class="text-gray-600 leading-relaxed text-sm">
                                {{ $product->description ?: 'No description provided for this product.' }}
                            </p>
                        </div>

                        <div class="mt-12 pt-8 border-t border-gray-100">
                            <div class="flex items-center justify-between">

                                @auth
                                    @if(auth()->user()->hasRole('Admin'))
                                        <form action="{{ route('products.destroy', $product->slug) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this product forever?')">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="p-3 text-red-100 hover:text-red-600 bg-red-600 hover:bg-red-50 rounded-xl transition shadow-lg shadow-red-100">
                                                <i class="fa-solid fa-trash-can"></i>
                                            </button>
                                        </form>
                                    @endif
                                @endauth
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>