<?php

namespace App\\Models;

use Illuminate\\Database\\Eloquent\\Model;
use Illuminate\\Database\\Eloquent\\Relations\\BelongsTo;

class CollectionTransaction extends Model
{
    protected $fillable = [
        'agency_id', 'premium_payment_id', 'recorded_by', 'receipt_number',
        'amount', 'payment_method', 'received_at', 'external_reference', 'status',
    ];

    protected $casts = ['amount' => 'decimal:2', 'received_at' => 'datetime'];

    public function premiumPayment(): BelongsTo
    {
        return $this->belongsTo(PremiumPayment::class);
    }

    public function recorder(): BelongsTo
    {
        return $this->belongsTo(User::class, 'recorded_by');
    }
}
