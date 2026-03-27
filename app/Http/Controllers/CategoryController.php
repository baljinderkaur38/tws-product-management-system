<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Http\Requests\CategoryRequest;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\Middleware;   

class CategoryController extends Controller
{
    public static function middleware(): array
    {
        return [
            new Middleware('role:Admin|Manager', only: ['index', 'store']),

            new Middleware('role:Admin', only: ['destroy']),
        ];
    }
    public function index()
    {
        $categories = Category::withCount('products')->latest()->get();
        return view('categories.index', compact('categories'));
    }

    public function store(CategoryRequest $request)
    {
        Category::create($request->validated());
        return redirect()->route('categories.index')->with('success', 'Category added!');
    }

    public function destroy(Category $category)
    {
        // Check if category has products
        if ($category->products()->count() > 0) {
            return back()->with('error', 'Cannot delete category with active products!');
        }

        $category->delete();
        return redirect()->route('categories.index')->with('success', 'Category removed.');
    }

}