<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\URL;

class Order extends Model
{
    use HasFactory;

    public const STATUS_PENDING = 'pending';

    public const STATUS_COMPLETED = 'completed';

    protected $fillable = [
        'cart_id',
        'code',
        'full_name',
        'phone_number',
        'email',
        'shipping_address',
        'coupon_code',
        'notes',
        'status',
    ];

    protected function casts(): array
    {
        return ['cart_id' => 'integer'];
    }

    public function cart(): BelongsTo
    {
        return $this->belongsTo(Cart::class);
    }

    public function getCheckoutConfirmtionPath(): string
    {
        return URL::signedRoute('checkout.show', ['order' => $this->getKey()]);
    }

    public function getCheckoutConfirmationPath(): string
    {
        return $this->getCheckoutConfirmtionPath();
    }
}
