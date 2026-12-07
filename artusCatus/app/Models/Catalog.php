<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Catalog extends Model
{
    protected $fillable = [
        'category_id',
        'name',
        'description',
        'price',
        'image',
    ];

    // Setiap Catalog dimiliki oleh 1 Category
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    // 1 Catalog dapat memiliki banyak Testimonial
    public function testimonials(): HasMany
    {
        return $this->hasMany(Testimonial::class);
    }
}
