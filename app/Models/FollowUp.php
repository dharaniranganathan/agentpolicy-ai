<?php

namespace App\\Models;

use Illuminate\\Database\\Eloquent\\Model;
use Illuminate\\Database\\Eloquent\\Relations\\BelongsTo;

class FollowUp extends Model
{
    protected $fillable = ['agency_id','customer_id','policy_id','title','description','due_at','completed_at'];
    protected $casts = ['due_at' => 'datetime','completed_at' => 'datetime'];
    public function agency(): BelongsTo { return $this->belongsTo(Agency::class); }
    public function customer(): BelongsTo { return $this->belongsTo(Customer::class); }
    public function policy(): BelongsTo { return $this->belongsTo(Policy::class); }
}