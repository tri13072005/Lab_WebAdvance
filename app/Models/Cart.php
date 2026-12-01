<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Cart extends Model
{
    use HasFactory;

    protected $fillable = ['user_id'];

    protected function casts(): array
    {
        return ['user_id' => 'string'];
    }

    public function items(): HasMany
    {
        return $this->hasMany(CartItem::class);
    }

    public function order(): HasOne
    {
        return $this->hasOne(Order::class);
    }

    public function getCurrencyAttribute(): string
    {
        return Product::DEFAULT_CURRENCY;
    }

    public function getTotalAmountAttribute(): float
    {
        return (float) $this->items->loadMissing('product')->sum(
            fn (CartItem $item): float => $item->product->price * $item->quantity,
        );
    }

    public function getFormattedTotalAmountAttribute(): string
    {
        return number_format($this->total_amount).' '.$this->currency;
    }
}
