<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $categories = Category::withCount('products')->get();
        $featuredProducts = Product::with('category')->latest()->take(8)->get();
        
        return view('home', compact('categories', 'featuredProducts'));
    }

    public function products(Request $request)
    {
        $query = Product::with('category');

        // Filter by category
        if ($request->category_id) {
            $query->where('category_id', $request->category_id);
        }

        // Search by name
        if ($request->search) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        // Filter by price range
        if ($request->min_price) {
            $query->where('price', '>=', $request->min_price);
        }

        if ($request->max_price) {
            $query->where('price', '<=', $request->max_price);
        }

        $products = $query->paginate(12);
        $categories = Category::all();

        return view('products.index', compact('products', 'categories'));
    }

    public function productDetail(Product $product)
    {
        $product->load('category');
        $relatedProducts = Product::where('category_id', $product->category_id)
            ->where('id', '!=', $product->id)
            ->take(4)
            ->get();

        return view('products.show', compact('product', 'relatedProducts'));
    }

    public function categories()
    {
        $categories = Category::withCount('products')->paginate(12);
        return view('categories.index', compact('categories'));
    }

    public function categoryProducts(Category $category)
    {
        $products = Product::where('category_id', $category->id)->paginate(12);
        return view('categories.show', compact('category', 'products'));
    }
}
