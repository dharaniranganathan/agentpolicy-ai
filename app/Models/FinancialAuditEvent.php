<?php

namespace App\\Models;

use Illuminate\\Database\\Eloquent\\Model;
use Illuminate\\Database\\Eloquent\\Relations\\BelongsTo;

class FinancialAuditEvent extends Model
{
    public $timestamps = false;

    protected $fillable = ['agency_id', 'actor_user_id', 'event_type', 'subject_type', 'subject_id', 'metadata', 'created_at'];

    protected $casts = ['metadata' => 'array', 'created_at' => 'datetime'];

    public function agency(): BelongsTo
    {
        return $this->belongsTo(Agency::class);
    }

    public function actor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'actor_user_id');
    }
}
