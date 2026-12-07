<?php

namespace App\Models;

use App\Traits\BelongsToStore;
use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    use BelongsToStore;

    protected $fillable = ['name',
        'icon'
    ];

    public function products() {
        return $this->hasMany(Product::class);
    }
}