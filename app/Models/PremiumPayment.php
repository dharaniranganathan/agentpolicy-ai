<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PremiumPayment extends Model
{
    protected $fillable = ['agency_id','policy_id','amount_due','due_date','paid_amount','paid_at','status','reference','notes'];
    protected $casts = ['amount_due'=>'decimal:2','paid_amount'=>'decimal:2','due_date'=>'date','paid_at'=>'datetime'];

    public function agency(): BelongsTo { return $this->belongsTo(Agency::class); }
    public function policy(): BelongsTo { return $this->belongsTo(Policy::class); }
    public function collectionTransactions(): HasMany { return $this->hasMany(CollectionTransaction::class)->where('status', 'posted')->orderByDesc('received_at'); }
}
