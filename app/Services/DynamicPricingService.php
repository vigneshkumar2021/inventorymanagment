<?php

namespace App\Services;

use App\Models\Product;
use Carbon\Carbon;

class DynamicPricingService
{
    /**
     * Calculate dynamic price for a product.
     * 
     * @param Product $product
     * @return float
     */
    public function calculate(Product $product): float
    {
        $totalStock = $product->stocks->sum('quantity');
        if ($totalStock === 0) return $product->base_price;

        $basePrice = $product->base_price;
        $adjustment = 0.0; // Cumulative percentage adjustment (e.g., 0.10 for +10%)

        // 1. Stock level adjustment (Additive)
        if ($totalStock < 10) {
            $adjustment += 0.30; // Scarcity: +30%
        } elseif ($totalStock >= 10 && $totalStock <= 50) {
            $adjustment += 0.10; // Low stock: +10%
        } elseif ($totalStock > 100) {
            $adjustment += -0.20; // Surplus: -20%
        }

        // 2. Expiry discount (Additive, weighted by quantity)
        // Rule: Expiring units get -25% discount on the base price
        $expiringQuantity = $product->stocks->filter(function ($stock) {
            return $stock->expires_at && $stock->expires_at->isBetween(now(), now()->addDays(7));
        })->sum('quantity');

        if ($expiringQuantity > 0) {
            $expiringRatio = $expiringQuantity / $totalStock;
            $adjustment += (-0.25 * $expiringRatio); // Discount only applied to those units
        }

        // 3. Final calculation: Base * (1 + Sum of Adjustments)
        $finalPrice = $basePrice * (1 + $adjustment);

        return round($finalPrice, 2);
    }
}
