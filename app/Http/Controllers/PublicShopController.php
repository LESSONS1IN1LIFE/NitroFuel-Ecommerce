<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;

class PublicShopController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::with('category')->where('is_active', true);

        if ($request->has('category')) {
            $query->whereHas('category', function($q) use ($request) {
                $q->where('slug', $request->category);
            });
        }

        if ($request->has('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        $products = $query->paginate(12);
        $categories = Category::all();

        return view('shop', compact('products', 'categories'));
    }

    public function show($slug)
    {
        $product = Product::with(['category', 'images', 'reviews'])->where('slug', $slug)->firstOrFail();
        
        // Fetch related products
        $related = Product::where('category_id', $product->category_id)
                          ->where('id', '!=', $product->id)
                          ->take(4)
                          ->get();

        return view('product', compact('product', 'related'));
    }

    public function categories()
    {
        $categories = Category::withCount('products')->get();
        return view('categories', compact('categories'));
    }
}
