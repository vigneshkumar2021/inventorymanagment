<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\UpdateStockRequest;
use App\Models\Stock;

class StockController extends Controller
{
    public function updateOrCreate(UpdateStockRequest $request)
    {
        $stock = Stock::updateOrCreate(
            [
                'product_id' => $request->product_id,
                'warehouse_id' => $request->warehouse_id,
            ],
            [
                'quantity' => $request->quantity,
                'expires_at' => $request->expires_at,
            ]
        );

        return response()->json([
            'message' => 'Stock updated successfully',
            'stock' => $stock
        ]);
    }
}
