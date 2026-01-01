<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $store = $request->user()->store;
        
        if (!$store) {
            return $this->error('Store not found for this user', 404);
        }

        $query = $store->products()->latest();

        if ($request->has('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        $products = $query->paginate($request->get('limit', 15));
        return $this->success($products);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'unit_price' => 'required|numeric|min:0',
            'bulk_price' => 'required|numeric|min:0',
            'bulk_threshold' => 'required|integer|min:1',
        ]);

        $product = $request->user()->store->products()->create($request->all());

        return $this->success($product, 'Product created successfully', 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(Request $request, Product $product)
    {
        $store = $request->user()->store;

        if (!$store || $product->store_id !== $store->id) {
            return $this->error('Unauthorized or Store not found', 403);
        }
        return $this->success($product);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Product $product)
    {
        $store = $request->user()->store;

        if (!$store || $product->store_id !== $store->id) {
            return $this->error('Unauthorized or Store not found', 403);
        }

        $request->validate([
            'name' => 'sometimes|string|max:255',
            'unit_price' => 'sometimes|numeric|min:0',
            'bulk_price' => 'sometimes|numeric|min:0',
            'bulk_threshold' => 'sometimes|integer|min:1',
        ]);

        $product->update($request->all());

        return $this->success($product, 'Product updated successfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request, Product $product)
    {
        $store = $request->user()->store;

        if (!$store || $product->store_id !== $store->id) {
            return $this->error('Unauthorized or Store not found', 403);
        }

        $product->delete();

        return $this->success([], 'Product deleted successfully');
    }
}
