<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Product;
use App\Models\Category;

class ShopController extends Controller
{
    public function index()
    {
        $latestProducts = Product::with('category')->latest()->take(4)->get();
        return view('shop.index', compact('latestProducts'));
    }

    public function products(Request $request)
    {
        $query = Product::with('category');
        
        if ($request->has('category')) {
            $query->whereHas('category', function($q) use ($request) {
                $q->where('slug', $request->category);
            });
        }
        
        $products = $query->paginate(12);
        $categories = Category::all();
        
        return view('shop.products', compact('products', 'categories'));
    }

    public function show($slug)
    {
        $product = Product::with('category')->where('slug', $slug)->firstOrFail();
        return view('shop.show', compact('product'));
    }
}
