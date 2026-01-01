<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $orders = $request->user()->store->orders()
            ->with('items.product')
            ->latest()
            ->paginate($request->get('limit', 15));
        return $this->success($orders);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.quantity' => 'required|integer|min:1',
        ]);

        $store = $request->user()->store;
        
        return \DB::transaction(function () use ($request, $store) {
            $order = $store->orders()->create(['total_amount' => 0]);
            $totalAmount = 0;

            foreach ($request->items as $itemData) {
                $product = \App\Models\Product::where('id', $itemData['product_id'])
                    ->where('store_id', $store->id)
                    ->firstOrFail();

                $quantity = $itemData['quantity'];
                
                // Pricing Logic
                $appliedPrice = ($quantity >= $product->bulk_threshold) 
                    ? $product->bulk_price 
                    : $product->unit_price;
                
                $lineTotal = $appliedPrice * $quantity;

                $order->items()->create([
                    'product_id' => $product->id,
                    'quantity' => $quantity,
                    'applied_price' => $appliedPrice,
                    'line_total' => $lineTotal,
                ]);

                $totalAmount += $lineTotal;
            }

            $order->update(['total_amount' => $totalAmount]);

            return $this->success($order->load('items.product'), 'Order created successfully', 201);
        });
    }

    /**
     * Display the specified resource.
     */
    public function show(Request $request, Order $order)
    {
        if ($order->store_id !== $request->user()->store->id) {
            return $this->error('Unauthorized', 403);
        }

        return $this->success($order->load('items.product'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request, Order $order)
    {
        if ($order->store_id !== $request->user()->store->id) {
            return $this->error('Unauthorized', 403);
        }

        $order->delete();

        return $this->success([], 'Order deleted successfully');
    }
}
