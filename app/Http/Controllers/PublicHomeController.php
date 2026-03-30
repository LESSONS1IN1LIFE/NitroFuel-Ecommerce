<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class PublicHomeController extends Controller
{
    public function index()
    {
        $featuredProducts = Product::where('is_featured', true)->with('category')->take(6)->get();
        return view('welcome', compact('featuredProducts'));
    }
}
