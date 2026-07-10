<?php

namespace App\Http\Controllers\Shop;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;

class ShopController extends Controller
{
    public function index()
    {
        $featuredProducts = Product::active()->featured()->latest()->take(8)->get();
        $latestProducts = Product::active()->latest()->take(12)->get();
        $categories = Category::active()->whereNull('parent_id')->take(6)->get();
        
        return view('shop.index', compact('featuredProducts', 'latestProducts', 'categories'));
    }

    public function products(Request $request)
    {
        $query = Product::active();

        if ($request->has('category')) {
            $query->whereHas('category', function($q) use ($request) {
                $q->where('slug', $request->category);
            });
        }

        if ($request->has('search')) {
            $query->where('name', 'like', '%' . $request->search . '%')
                  ->orWhere('description', 'like', '%' . $request->search . '%');
        }

        $products = $query->latest()->paginate(12);
        $categories = Category::active()->get();

        return view('shop.products.index', compact('products', 'categories'));
    }

    public function productShow($slug)
    {
        $product = Product::where('slug', $slug)->active()->firstOrFail();
        $relatedProducts = Product::active()
            ->where('category_id', $product->category_id)
            ->where('id', '!=', $product->id)
            ->take(4)
            ->get();

        return view('shop.products.show', compact('product', 'relatedProducts'));
    }
}
