<?php

namespace App\Http\Controllers\Api;
use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Services\DynamicPricingService;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    protected $pricingService;

    public function __construct(DynamicPricingService $pricingService)
    {
        $this->pricingService = $pricingService;
    }

    public function index(Request $request)
    {
        $products = Product::all();
        
        if ($request->wantsJson()) {
            return response()->json($products);
        }

        return view('api.products_viewer', compact('products'));
    }
}
