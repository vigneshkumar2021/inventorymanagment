<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Warehouse;
use Carbon\Carbon;
use Illuminate\Http\Request;

class WarehouseController extends Controller
{
    public function report(Request $request, $id)
    {
        $warehouse = Warehouse::with('stocks.product')->findOrFail($id);

        if ($request->wantsJson()) {
            $report = $warehouse->stocks->map(function ($stock) {
                return [
                    'product_name' => $stock->product->name,
                    'quantity' => $stock->quantity,
                    'expires_at' => $stock->expires_at->format('Y-m-d'),
                    'is_expiring_soon' => $stock->expires_at->isBetween(now(), now()->addDays(7)),
                ];
            });

            return response()->json([
                'warehouse' => $warehouse->name,
                'total_items' => $warehouse->stocks->sum('quantity'),
                'products' => $report,
            ]);
        }

        return view('api.warehouse_report', compact('warehouse'));
    }
}
