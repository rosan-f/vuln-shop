<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Product;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $category = $request->query('category');
        $sort = $request->query('sort', 'featured');
        $query = Product::query();

        if ($category) {
            $query->where('category', $category);
        }

        if ($sort === 'newest') {
            $query->orderByDesc('created_at')->orderByDesc('id');
        } elseif ($sort === 'price_asc') {
            $query->orderBy('price');
        } elseif ($sort === 'price_desc') {
            $query->orderByDesc('price');
        } elseif ($sort === 'name') {
            $query->orderBy('name');
        } else {
            $query->orderBy('id');
        }

        $products = $query->get();
        $categories = Product::query()->whereNotNull('category')->distinct()->orderBy('category')->pluck('category');
        return view('products.index', compact('products', 'categories', 'category', 'sort'));
    }

    public function show($id)
    {
        $product = Product::findOrFail($id);
        $related = Product::where('id', '!=', $id)->limit(4)->get();
        return view('products.show', compact('product', 'related'));
    }

    /**
     * SQL Injection vulnerable search.
     * Uses raw string concatenation instead of parameter binding.
     */
    public function search(Request $request)
    {
        $q = $request->input('q', '');

        // VULNERABLE: Raw SQL with string concatenation
        $products = DB::select("SELECT * FROM products WHERE name LIKE '%$q%' OR description LIKE '%$q%'");

        $images = [
            'headphones.png', 'usb-hub.png', 'keyboard.png',
            'monitor.png', 'ssd.png', 'webcam.png',
            'mouse.png', 'laptop-stand.png', 'desk-lamp.png',
        ];
        foreach ($products as $product) {
            if (empty($product->image)) {
                $index = max(0, ((int) ($product->id ?? 1)) - 1) % count($images);
                $product->image = 'images/products/' . $images[$index];
            }
        }

        return view('products.search', compact('products', 'q'));
    }
}
