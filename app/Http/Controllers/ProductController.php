<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Product;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::all();
        return view('products.index', compact('products'));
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

        return view('products.search', compact('products', 'q'));
    }
}
