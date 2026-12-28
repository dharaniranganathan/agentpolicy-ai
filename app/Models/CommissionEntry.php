<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CommissionEntry extends Model
{
    protected $fillable = ['agency_id', 'policy_id', 'commission_rule_id', 'premium_basis', 'rate_percent', 'expected_amount', 'received_amount', 'status', 'received_at', 'reference'];

    protected $casts = ['premium_basis' => 'decimal:2', 'rate_percent' => 'decimal:4', 'expected_amount' => 'decimal:2', 'received_amount' => 'decimal:2', 'received_at' => 'date'];

    public function policy(): BelongsTo { return $this->belongsTo(Policy::class); }
    public function rule(): BelongsTo { return $this->belongsTo(CommissionRule::class, 'commission_rule_id'); }
}
