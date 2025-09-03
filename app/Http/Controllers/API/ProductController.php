<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;
use Illuminate\Validation\Rule;

class ProductController extends Controller
{
    // Public: list products
    public function index()
    {
        return Product::orderBy('created_at','desc')->get();
    }

    // Admin: create product
    public function store(Request $request)
    {
        $this->authorize('create', Product::class); // optional policy, but we'll rely on middleware
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
        ]);

        $product = Product::create($data);
        return response()->json($product, 201);
    }

    // Show single product
    public function show(Product $product)
    {
        return $product;
    }

    // Update
    public function update(Request $request, Product $product)
    {
        $this->authorize('update', $product);
        $data = $request->validate([
            'name' => 'sometimes|required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'sometimes|required|numeric|min:0',
            'stock' => 'sometimes|required|integer|min:0',
        ]);

        $product->update($data);
        return response()->json($product);
    }

    // Delete
    public function destroy(Product $product)
    {
        $this->authorize('delete', $product);
        $product->delete();
        return response()->json(['message' => 'Deleted']);
    }
}
