<x-app-layout>
    <div class="py-12 bg-gray-50 min-h-screen">
        <div class="max-w-4xl mx-auto px-6">
            <div class="mb-8 flex justify-between items-end">
                <h1 class="text-3xl font-black text-gray-900 uppercase tracking-tight">Edit: {{ $product->name }}</h1>
                <a href="{{ route('products.index') }}" class="text-gray-400 font-bold hover:text-indigo-600 transition">Back to List</a>
            </div>

            <div class="bg-white rounded-3xl shadow-xl border border-gray-100 p-8">
                <form action="{{ route('products.update', $product->slug) }}" method="POST" id="editForm">
                    @csrf
                    @method('PUT')
                    
                    <input type="hidden" name="image" id="cropped_image_data">

                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-10">
                        <div class="space-y-6">
                            <div>
                                <label class="block text-[10px] font-black uppercase tracking-widest text-gray-400 mb-2">Product Name</label>
                                <input type="text" name="name" value="{{ $product->name }}" required class="w-full p-4 bg-gray-50 border-none rounded-2xl focus:ring-2 focus:ring-indigo-500 transition">
                            </div>

                            <div class="grid grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-[10px] font-black uppercase tracking-widest text-gray-400 mb-2">Category</label>
                                    <select name="category_id" required class="w-full p-4 bg-gray-50 border-none rounded-2xl focus:ring-2 focus:ring-indigo-500">
                                        @foreach($categories as $category)
                                            <option value="{{ $category->id }}" {{ $product->category_id == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div>
                                    <label class="block text-[10px] font-black uppercase tracking-widest text-gray-400 mb-2">Price</label>
                                    <input type="number" name="price" value="{{ $product->price }}" step="0.01" required class="w-full p-4 bg-gray-50 border-none rounded-2xl focus:ring-2 focus:ring-indigo-500">
                                </div>
                            </div>

                            <div>
                                <label class="block text-[10px] font-black uppercase tracking-widest text-gray-400 mb-2">Description</label>
                                <textarea name="description" rows="4" required class="w-full p-4 bg-gray-50 border-none rounded-2xl focus:ring-2 focus:ring-indigo-500">{{ $product->description }}</textarea>
                            </div>
                        </div>

                        <div>
                            <label class="block text-[10px] font-black uppercase tracking-widest text-gray-400 mb-2">Change Image (Optional)</label>
                            <input type="file" id="imageInput" accept="image/*" class="mb-4 block w-full text-xs text-gray-400">
                            
                            <div class="rounded-2xl bg-gray-100 border-2 border-dashed border-gray-200 overflow-hidden flex items-center justify-center relative" style="height: 350px;">
                                <img id="imagePreview" src="{{ asset('storage/' . $product->image) }}" class="max-w-full">
                            </div>
                        </div>
                    </div>

                    <div class="mt-10">
                        <button type="submit" style="background-color: #4f46e5; color: white;" class="w-full py-4 rounded-2xl font-black shadow-lg hover:brightness-110 active:scale-95 transition-all uppercase tracking-widest">
                            Update Product
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.6.1/cropper.min.css">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.6.1/cropper.min.js"></script>

    <script>
        let cropper;
        const imageInput = document.getElementById('imageInput');
        const imagePreview = document.getElementById('imagePreview');
        const hiddenInput = document.getElementById('cropped_image_data');

        imageInput.addEventListener('change', function (e) {
            const file = e.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function (event) {
                    imagePreview.src = event.target.result;
                    if (cropper) cropper.destroy();
                    
                    cropper = new Cropper(imagePreview, {
                        aspectRatio: 1,
                        viewMode: 1,
                        autoCropArea: 1,
                        crop(event) {
                            const canvas = cropper.getCroppedCanvas({ width: 800, height: 800 });
                            hiddenInput.value = canvas.toDataURL('image/jpeg');
                        },
                    });
                };
                reader.readAsDataURL(file);
            }
        });
    </script>
</x-app-layout>