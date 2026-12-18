<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    public const PENDING = 'pending';
    public const PAID = 'paid';
    public const CANCELLED = 'cancelled';

    public const PAYMENT_METHODS = [
        'bank_transfer' => 'Bank Transfer (Virtual Account)',
        'ewallet' => 'E-Wallet (QRIS)',
    ];

    protected $guarded = [];

    protected $casts = [
        'paid_at' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function isPending(): bool
    {
        return $this->status === self::PENDING;
    }

    public function getPaymentLabelAttribute(): string
    {
        return self::PAYMENT_METHODS[$this->payment_method] ?? $this->payment_method;
    }

    public function getStatusBadgeAttribute(): string
    {
        return match ($this->status) {
            self::PAID => 'text-bg-success',
            self::CANCELLED => 'text-bg-secondary',
            default => 'text-bg-warning',
        };
    }
}
