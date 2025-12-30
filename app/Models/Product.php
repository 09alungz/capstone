<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'sku',
        'name',
        'category',
        'price',
        'cost',
        'stock',
        'image',
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'cost' => 'decimal:2',
        'stock' => 'integer',
    ];

    /**
     * Get margin percentage
     */
    public function getMarginAttribute(): float
    {
        if ($this->price > 0) {
            return round((($this->price - $this->cost) / $this->price) * 100, 1);
        }
        return 0;
    }
}
