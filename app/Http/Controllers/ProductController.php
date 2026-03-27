<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use App\Http\Requests\ProductRequest;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\Middleware;

class ProductController extends Controller
{
    public static function middleware(): array
    {
        return [
            // Admin only for delete
            new Middleware('role:Admin', only: ['destroy']),

            // Admin or Manager for creating/editing
            new Middleware('role:Admin|Manager', except: ['index', 'show', 'destroy']),
        ];
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $products = Product::with('category')->latest()->paginate(10);
        return view('products.index', compact('products'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $categories = Category::all();
        return view('products.create', compact('categories'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(ProductRequest $request)
    {
        $data = $request->validated();

        $slug = Str::slug($data['name']);
        $lastSlug = Product::where('slug', 'LIKE', $slug . '%')
            ->orderBy('slug', 'desc')
            ->first();

        if ($lastSlug) {
            $number = (int) str_replace($slug . '-', '', $lastSlug->slug);
            $slug = $slug . '-' . ($number + 1);
        }
        $data['slug'] = $slug;
        // Handle Image Upload from Cropper.js 
        if ($request->filled('image')) {
            $image = $request->image;
            $imageInfo = explode(";base64,", $image);
            $imageType = explode("image/", $imageInfo[0])[1];
            $image_base64 = base64_decode($imageInfo[1]);

            $timestamp = now()->timestamp;
            $fileName = 'products/' . $slug . '-' . $timestamp . '.' . $imageType;

            Storage::disk('public')->put($fileName, $image_base64);
            $data['image'] = $fileName;
        }

        Product::create($data);
        return redirect()->route('products.index')->with('success', 'Product created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Product $product)
    {
        return view('products.show', compact('product'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Product $product)
    {
        $categories = Category::all();
        return view('products.edit', compact('product', 'categories'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(ProductRequest $request, Product $product)
    {
        $data = $request->validated();

         $slug = Str::slug($data['name']);
        $lastSlug = Product::where('slug', 'LIKE', $slug . '%')
            ->orderBy('slug', 'desc')
            ->first();

        if ($lastSlug) {
            $number = (int) str_replace($slug . '-', '', $lastSlug->slug);
            $slug = $slug . '-' . ($number + 1);
        }
        $data['slug'] = $slug;

        if ($request->filled('image')) {
            // Delete old image if a new one is uploaded 
            if ($product->image) {
                Storage::disk('public')->delete($product->image);
            }

            // Process Base64 Cropper.js image 
            $imageInfo = explode(";base64,", $request->image);
            $image_base64 = base64_decode($imageInfo[1]);
            $imageType = explode("image/", $imageInfo[0])[1];
            $timestamp = now()->timestamp;
            $fileName = 'products/' . $slug . '-' . $timestamp . '.' . $imageType;
            Storage::disk('public')->put($fileName, $image_base64);
            $data['image'] = $fileName;
        }

        $product->update($data);
        return redirect()->route('products.index')->with('success', 'Product updated.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Product $product)
    {
        if ($product->image) {
            Storage::disk('public')->delete($product->image);
        }

        $product->delete();
        return back()->with('success', 'Product deleted.');
    }
}
