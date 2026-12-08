<?php

namespace App\Models;

use App\Traits\BelongsToStore;
use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
    use BelongsToStore;

    protected $fillable = [
        'user_id',
        'invoice_number',
        'subtotal_amount',
        'discount_amount',
        'tax_amount',
        'total_amount',
        'payment_amount',
        'change_amount',
    ];

    public function user() {
        return $this->belongsTo(User::class);
    }

    public function details() {
        return $this->hasMany(TransactionDetail::class);
    }
}