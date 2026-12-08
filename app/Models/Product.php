<?php

namespace App\Models;


use App\Traits\BelongsToStore;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use BelongsToStore;

    protected $fillable = [
        'category_id',
        'sku',
        'name', 
        'image', 
        'buy_price', 
        'sell_price', 
        'discount_percent',
        'tax_percent',
        'stock', 
        'min_stock', 
        'expired_date',
        'is_active'
    ];

    protected $casts = [
        'is_active'    => 'boolean',
        'expired_date' => 'date',
        'discount_percent' => 'decimal:2',
        'tax_percent' => 'decimal:2',
    ];

    public function category() {
        return $this->belongsTo(Category::class);
    }

    public function stockLogs() {
        return $this->hasMany(StockLog::class);
    }

    public function getImageUrlAttribute(): ?string
    {
        return $this->image ? asset('storage/' . $this->image) : null;
    }

    public function isExpired(): bool
    {
        return $this->expired_date !== null && $this->expired_date->isBefore(today());
    }

    public function isNearExpiry(int $days = 30): bool
    {
        if ($this->expired_date === null || $this->isExpired()) {
            return false;
        }

        return $this->expired_date->lte(today()->addDays($days));
    }

    public function priceBreakdownForQuantity(int $qty): array
    {
        $subtotalAmount = round((float) $this->sell_price * $qty, 0, PHP_ROUND_HALF_UP);
        $discountPercent = (float) $this->discount_percent;
        $taxPercent = (float) $this->tax_percent;
        $discountAmount = round($subtotalAmount * $discountPercent / 100, 0, PHP_ROUND_HALF_UP);
        $taxAmount = round(($subtotalAmount - $discountAmount) * $taxPercent / 100, 0, PHP_ROUND_HALF_UP);

        return [
            'subtotal_amount' => $subtotalAmount,
            'discount_percent' => $discountPercent,
            'discount_amount' => $discountAmount,
            'tax_percent' => $taxPercent,
            'tax_amount' => $taxAmount,
            'line_total' => $subtotalAmount - $discountAmount + $taxAmount,
        ];
    }
}