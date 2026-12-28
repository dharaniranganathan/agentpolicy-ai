<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CommissionRule extends Model
{
    protected $fillable = ['agency_id', 'insurer_id', 'product_id', 'name', 'rate_percent', 'is_active'];

    protected $casts = ['rate_percent' => 'decimal:4', 'is_active' => 'boolean'];

    public function insurer(): BelongsTo { return $this->belongsTo(Insurer::class); }
    public function product(): BelongsTo { return $this->belongsTo(Product::class); }
}
