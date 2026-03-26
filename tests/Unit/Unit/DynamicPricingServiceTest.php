<?php

namespace Tests\Unit;

use App\Models\Product;
use App\Models\Stock;
use App\Services\DynamicPricingService;
use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Carbon\Carbon;

class DynamicPricingServiceTest extends TestCase
{
    use RefreshDatabase;

    private $service;

    protected function setUp(): void
    {
        parent::setUp();
        $this->service = new DynamicPricingService();
    }

    public function test_price_increases_by_30_percent_when_stock_is_less_than_10()
    {
        $product = Product::factory()->create(['base_price' => 100]);
        Stock::factory()->create([
            'product_id' => $product->id,
            'quantity' => 5,
            'expires_at' => now()->addMonth()
        ]);

        $price = $this->service->calculate($product);

        $this->assertEquals(130.00, $price);
    }

    public function test_price_increases_by_10_percent_when_stock_is_between_10_and_50()
    {
        $product = Product::factory()->create(['base_price' => 100]);
        Stock::factory()->create([
            'product_id' => $product->id,
            'quantity' => 25,
            'expires_at' => now()->addMonth()
        ]);

        $price = $this->service->calculate($product);

        $this->assertEquals(110.00, $price);
    }

    public function test_price_decreases_by_20_percent_when_stock_is_over_100()
    {
        $product = Product::factory()->create(['base_price' => 100]);
        Stock::factory()->create([
            'product_id' => $product->id,
            'quantity' => 150,
            'expires_at' => now()->addMonth()
        ]);

        $price = $this->service->calculate($product);

        $this->assertEquals(80.00, $price);
    }

    public function test_price_decreases_by_25_percent_when_stock_is_expiring_soon()
    {
        $product = Product::factory()->create(['base_price' => 100]);
        // Stock > 10 and < 50 => +10% => 110
        // Near expiry => -25% of 110 => 110 * 0.75 = 82.5
        Stock::factory()->create([
            'product_id' => $product->id,
            'quantity' => 20,
            'expires_at' => now()->addDays(3)
        ]);

        $price = $this->service->calculate($product);

        $this->assertEquals(82.50, $price);
    }
}
