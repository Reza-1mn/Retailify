<?php

namespace App\Traits;

use App\Models\Store;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Auth;

trait BelongsToStore
{
    protected static function bootBelongsToStore(): void
    {
        static::creating(function ($model) {
            if (Auth::check() && Auth::user()->store_id && empty($model->store_id)) {
                $model->store_id = Auth::user()->store_id;
            }
        });

        static::addGlobalScope('store', function (Builder $builder) {
            if (Auth::check()) {
                $storeId = Auth::user()->store_id;
                if (!is_null($storeId)) {
                    $builder->where(
                        $builder->getModel()->getTable() . '.store_id',
                        $storeId
                    );
                } else {
                    $builder->whereRaw('1 = 0');
                }
            }
        });
    }

    public function store(): BelongsTo
    {
        return $this->belongsTo(Store::class);
    }
}
