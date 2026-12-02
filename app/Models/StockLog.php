<?php

namespace App\Models;

use App\Traits\BelongsToStore;
use Illuminate\Database\Eloquent\Model;

class StockLog extends Model
{
    use BelongsToStore;

    protected $fillable = [
        'product_id', 'user_id', 'supplier_id', 'type', 'qty', 'notes'
    ];

    public function product() {
        return $this->belongsTo(Product::class);
    }

    public function user() {
        return $this->belongsTo(User::class);
    }

    public function supplier() {
        return $this->belongsTo(Supplier::class);
    }
}