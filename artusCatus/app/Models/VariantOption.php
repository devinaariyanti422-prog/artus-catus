<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class VariantOption extends Model
{
    protected $fillable = [
        'name',
    ];

    public function variantValues(): HasMany
    {
        return $this->hasMany(ProductVariantValue::class);
    }
}