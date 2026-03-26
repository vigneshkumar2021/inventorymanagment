<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Warehouse;
use App\Models\Stock;
use Illuminate\Http\Request;

class StockWebController extends Controller
{
    public function index()
    {
        $products = Product::with('stocks.warehouse')->get();
        $warehouses = Warehouse::all();
        
        return view('stocks.index', compact('products', 'warehouses'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'warehouse_id' => 'required|exists:warehouses,id',
            'quantity' => 'required|integer',
            'expires_at' => 'required|date',
        ]);

        Stock::updateOrCreate(
            ['product_id' => $request->product_id, 'warehouse_id' => $request->warehouse_id],
            ['quantity' => $request->quantity, 'expires_at' => $request->expires_at]
        );

        return redirect()->back()->with('success', 'Stock updated successfully!');
    }

    public function storeProduct(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'base_price' => 'required|numeric|min:0',
        ]);

        Product::create([
            'name' => $request->name,
            'base_price' => $request->base_price,
        ]);

        return redirect()->back()->with('success', 'New product added successfully!');
    }

    public function updateProduct(Request $request, Product $product)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'base_price' => 'required|numeric|min:0',
        ]);

        $product->update([
            'name' => $request->name,
            'base_price' => $request->base_price,
        ]);

        return redirect()->back()->with('success', 'Product updated successfully!');
    }

    public function deleteProduct(Product $product)
    {
        $product->delete();
        return redirect()->back()->with('success', 'Product deleted successfully!');
    }
}
