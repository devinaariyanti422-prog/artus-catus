<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Inventory extends Model
{
    protected $fillable = [
        'product_variant_id',
        'name',
        'quantity',
        'min_stock',
        'availability',
    ];

    protected function casts(): array
    {
        return [
            'quantity' => 'integer',
            'min_stock' => 'integer',
        ];
    }

    public function variant(): BelongsTo
    {
        return $this->belongsTo(ProductVariant::class, 'product_variant_id');
    }

    public function syncAvailability(): void
    {
        if ($this->quantity <= 0) {
            $this->availability = 'Habis';
        } elseif ($this->quantity <= $this->min_stock) {
            $this->availability = 'Hampir habis';
        } else {
            $this->availability = 'Tersedia';
        }

        $this->save();
    }
}