<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Testimonial extends Model
{
    protected $fillable = [
        'user_id',
        'catalog_id',
        'name',
        'message',
        'rating',
    ];

    // Setiap Testimonial dibuat oleh 1 User
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    // Setiap Testimonial dapat terkait dengan 1 Catalog (produk)
    public function catalog(): BelongsTo
    {
        return $this->belongsTo(Catalog::class);
    }
}
