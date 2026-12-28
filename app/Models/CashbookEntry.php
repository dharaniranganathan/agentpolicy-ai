<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CashbookEntry extends Model
{
    protected $fillable = ['agency_id', 'recorded_by', 'entry_type', 'category', 'description', 'amount', 'entry_date', 'payment_method', 'reference'];
    protected $casts = ['amount' => 'decimal:2', 'entry_date' => 'date'];

    public function recorder(): BelongsTo { return $this->belongsTo(User::class, 'recorded_by'); }
}
