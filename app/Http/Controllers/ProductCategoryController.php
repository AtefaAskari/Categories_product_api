<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ProductCategoryController extends Controller
{
    public function attach(Request $request, Product $product)
    {
        $request->validate([
            'category_ids' => 'required|array',
            'category_ids.*' => 'exists:categories,id',
        ]);

        $product->categories()->syncWithoutDetaching($request->category_ids);
        return response()->json(['message' => 'Categories attached', 'categories' => $product->categories]);
    }

    public function detach(Request $request, Product $product)
    {
        $request->validate([
            'category_ids' => 'required|array',
            'category_ids.*' => 'exists:categories,id',
        ]);

        $product->categories()->detach($request->category_ids);
        return response()->json(['message' => 'Categories detached', 'categories' => $product->categories]);
    }
}