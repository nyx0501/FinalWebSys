<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Product extends Model
{
    use HasFactory, SoftDeletes;

    public const LOW_STOCK_THRESHOLD = 5;

    protected $fillable = ['name', 'price', 'stock_quantity', 'image'];

    protected function casts(): array
    {
        return [
            'price' => 'decimal:2',
            'stock_quantity' => 'integer',
        ];
    }

    public function sales(): HasMany
    {
        return $this->hasMany(Sale::class);
    }

    
    protected function imageUrl(): Attribute
    {
        return Attribute::get(fn () => $this->image
            ? asset('storage/products/'.$this->image)
            : asset('images/product-placeholder.svg'));
    }

    public function isLowStock(): bool
    {
        return $this->stock_quantity <= self::LOW_STOCK_THRESHOLD;
    }
}