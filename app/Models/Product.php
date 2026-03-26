<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'base_price'];
    
    protected $appends = ['dynamic_price', 'total_stock'];

    public function getDynamicPriceAttribute()
    {
        return app(\App\Services\DynamicPricingService::class)->calculate($this);
    }

    public function getTotalStockAttribute()
    {
        return $this->stocks->sum('quantity');
    }

    public function stocks()
    {
        return $this->hasMany(Stock::class);
    }
}
