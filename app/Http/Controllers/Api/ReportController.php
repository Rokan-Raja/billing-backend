<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function daily(Request $request)
    {
        $storeId = $request->user()->store->id;
        $date = $request->get('date', date('Y-m-d'));

        // 1. Get Totals per day
        $totals = $request->user()->store->orders()
            ->selectRaw("DATE(created_at) as period, COUNT(*) as total_orders, SUM(total_amount) as total_amount")
            ->whereRaw("DATE(created_at) = ?", [$date])
            ->groupBy('period')
            ->get();

        // 2. Get Product breakdown
        $productBreakdown = \App\Models\OrderItem::join('orders', 'order_items.order_id', '=', 'orders.id')
            ->join('products', 'order_items.product_id', '=', 'products.id')
            ->where('orders.store_id', $storeId)
            ->whereRaw("DATE(order_items.created_at) = ?", [$date])
            ->selectRaw("DATE(order_items.created_at) as period, products.name as product_name, SUM(order_items.quantity) as total_quantity, SUM(order_items.line_total) as total_product_amount")
            ->groupBy('period', 'products.id', 'products.name')
            ->get();

        // 3. Merge
        $result = $totals->map(function ($total) use ($productBreakdown) {
            $total->products = $productBreakdown->where('period', $total->period)->values()->map(function($item) {
                return [
                    'name' => $item->product_name,
                    'quantity' => $item->total_quantity,
                    'amount' => $item->total_product_amount,
                ];
            });
            return $total;
        });

        return $this->success($result);
    }

    public function monthly(Request $request)
    {
        $storeId = $request->user()->store->id;
        
        $month = $request->get('month', date('m'));
        $year = $request->get('year', date('Y'));
        $targetMonth = "{$year}-" . str_pad($month, 2, '0', STR_PAD_LEFT);

        // 1. Get Totals per month
        $totals = $request->user()->store->orders()
            ->selectRaw("DATE_FORMAT(created_at, '%Y-%m') as period, COUNT(*) as total_orders, SUM(total_amount) as total_amount")
            ->whereRaw("DATE_FORMAT(created_at, '%Y-%m') = ?", [$targetMonth])
            ->groupBy('period')
            ->get();

        // 2. Get Product breakdown
        $productBreakdown = \App\Models\OrderItem::join('orders', 'order_items.order_id', '=', 'orders.id')
            ->join('products', 'order_items.product_id', '=', 'products.id')
            ->where('orders.store_id', $storeId)
            ->whereRaw("DATE_FORMAT(order_items.created_at, '%Y-%m') = ?", [$targetMonth])
            ->selectRaw("DATE_FORMAT(order_items.created_at, '%Y-%m') as period, products.name as product_name, SUM(order_items.quantity) as total_quantity, SUM(order_items.line_total) as total_product_amount")
            ->groupBy('period', 'products.id', 'products.name')
            ->get();

        // 3. Merge
        $result = $totals->map(function ($total) use ($productBreakdown) {
            $total->products = $productBreakdown->where('period', $total->period)->values()->map(function($item) {
                return [
                    'name' => $item->product_name,
                    'quantity' => $item->total_quantity,
                    'amount' => $item->total_product_amount,
                ];
            });
            return $total;
        });

        return $this->success($result);
    }
}
