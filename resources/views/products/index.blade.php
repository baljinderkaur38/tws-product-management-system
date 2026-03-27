<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <div>
                <h2 class="font-black text-xl text-gray-800 leading-tight uppercase tracking-widest">
                    {{ __('Products') }}
                </h2>
            </div>
            @can('add products')
            <a href="{{ route('products.create') }}" 
               class="inline-flex items-center px-6 py-3 bg-indigo-600 border border-transparent rounded-xl font-black text-xs text-white uppercase tracking-widest hover:bg-indigo-700 active:bg-indigo-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150 shadow-lg shadow-indigo-100">
                + New Product
            </a>
            @endcan
        </div>
    </x-slot>
    <div class="py-12 bg-gray-50/50 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-[2rem] border border-gray-100 p-8">
                <table id="productsTable" class="w-full text-sm text-left text-gray-500">
                    <thead class="text-[10px] text-gray-400 uppercase bg-gray-50/50 border-b border-gray-100">
                        <tr>
                            <th class="px-6 py-5 font-black tracking-widest">Product Details</th>
                            <th class="px-6 py-5 font-black tracking-widest">Category</th>
                            <th class="px-6 py-5 font-black tracking-widest">Price</th>
                            <th class="px-6 py-5 font-black tracking-widest">Slug</th>
                            <th class="px-6 py-5 font-black tracking-widest text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50">
                        @forelse($products as $product)
                        <tr class="group hover:bg-gray-50/50 transition duration-200">
                            
                            <td class="px-6 py-5">
                                <div class="flex items-center gap-5">
                                    <div class="w-20 h-20 flex-shrink-0 rounded-[1.25rem] bg-gray-100 border border-gray-200 overflow-hidden flex items-center justify-center shadow-sm group-hover:shadow-md transition">
                                        @if($product->image)
                                            <img src="{{ asset('storage/'.$product->image) }}" class="object-cover w-full h-full">
                                        @else
                                            <span class="text-[9px] font-black text-gray-400 uppercase tracking-tighter">No Image</span>
                                        @endif
                                    </div>
                                    <div>
                                        <div class="font-black text-gray-900 text-base leading-tight">{{ $product->name ?? 'Unnamed Item' }}</div>
                                        <div class="text-[10px] text-gray-400 mt-1 font-bold">ID: #{{ str_pad($product->id, 5, '0', STR_PAD_LEFT) }}</div>
                                    </div>
                                </div>
                            </td>

                            <td class="px-6 py-5">
                                <span class="px-3 py-1 bg-gray-100 text-gray-600 rounded-full text-[10px] font-black uppercase">
                                    {{ $product->category->name ?? 'General' }}
                                </span>
                            </td>

                            <td class="px-6 py-5">
                                <div class="text-lg font-black text-indigo-600">
                                    ₹{{ number_format($product->price, 2) }}
                                </div>
                            </td>

                            <td class="px-6 py-5">
                                <code class="text-[11px] bg-gray-50 px-2 py-1 rounded border border-gray-100 text-gray-500">
                                    {{ $product->slug ?? 'pending-slug' }}
                                </code>
                            </td>

                            <td class="px-6 py-5 text-right whitespace-nowrap">
                                <div class="flex items-center justify-end gap-2">
                                @can('edit products')
                                    <a href="{{ route('products.edit', $product->slug ?? $product->id) }}" 
                                       class="px-4 py-2 bg-white border border-gray-200 rounded-lg text-[10px] font-black uppercase tracking-tighter text-indigo-600 hover:bg-indigo-600 hover:text-white hover:border-indigo-600 transition shadow-sm">
                                        Edit
                                    </a>
                                    @endcan
                                    @role('Admin')
                                    <form action="{{ route('products.destroy', $product->slug ?? $product->id) }}" method="POST" class="inline">
                                        @csrf @method('DELETE')
                                        <button type="submit" 
                                                onclick="return confirm('Are you sure you want to delete this product?')"
                                                class="px-4 py-2 bg-white border border-gray-200 rounded-lg text-[10px] font-black uppercase tracking-tighter text-red-500 hover:bg-red-500 hover:text-white hover:border-red-500 transition shadow-sm">
                                            Delete
                                        </button>
                                    </form>
                                   @endrole
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="px-6 py-20 text-center">
                                <div class="text-gray-400 font-bold uppercase tracking-widest text-xs">No products found in inventory</div>
                                <a href="{{ route('products.create') }}" class="text-indigo-600 text-[10px] font-black underline mt-2 inline-block">Add your first product</a>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    @push('styles')
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.7/css/jquery.dataTables.min.css">
    <style>
        /* Modernizing DataTables UX */
        .dataTables_wrapper .dataTables_filter { float: left !important; margin-bottom: 2rem; }
        .dataTables_wrapper .dataTables_filter input {
            border: none !important;
            background: #f9fafb !important;
            border-radius: 1rem !important;
            padding: 0.75rem 1.5rem !important;
            width: 300px !important;
            font-weight: 600;
        }
        .dataTables_wrapper .dataTables_length select {
            border: 1px solid #f3f4f6 !important;
            border-radius: 0.5rem !important;
            padding: 0.25rem 1.5rem 0.25rem 0.5rem !important;
        }
        table.dataTable.no-footer { border-bottom: none !important; }
    </style>
    @endpush

    @push('scripts')
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
    <script>
        $(document).ready(function() {
            $('#productsTable').DataTable({
                "pageLength": 10,
                "ordering": true,
                "responsive": true,
                "language": {
                    "search": "",
                    "searchPlaceholder": "Search inventory...",
                },
                "dom": '<"top"f>rt<"bottom"lip><"clear">'
            });
        });
    </script>
    @endpush
</x-app-layout>