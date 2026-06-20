<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\{Product, Category, Review};

class ProductController extends Controller
{
    public function index(Request $request) {
        $q = Product::with('category')->where('is_active', true);
        if ($request->category_id) $q->where('category_id', $request->category_id);
        if ($request->search)      $q->where('name', 'like', '%' . $request->search . '%');
        if ($request->min_price)   $q->where('price', '>=', $request->min_price);
        if ($request->max_price)   $q->where('price', '<=', $request->max_price);
        return response()->json($q->paginate(12));
    }

    public function show($id) {
        $product = Product::with(['category', 'reviews.user'])->findOrFail($id);
        $product->image_url = $product->image ? asset('storage/' . $product->image) : null;
        return response()->json($product);
    }

    public function categories() {
        return response()->json(Category::withCount('products')->get());
    }
}