<?php

namespace App\\Models;

use Illuminate\\Database\\Eloquent\\Model;
use Illuminate\\Database\\Eloquent\\Relations\\BelongsTo;
use Illuminate\\Database\\Eloquent\\Relations\\HasMany;
use Illuminate\\Database\\Eloquent\\Relations\\HasOne;

class Policy extends Model
{
    protected $fillable = ['agency_id','assigned_agent_id','customer_id','insurer_id','product_id','policy_number','premium_amount','frequency','start_date','renewal_date','status','notes'];
    protected $casts = ['premium_amount' => 'decimal:2','start_date' => 'date','renewal_date' => 'date'];
    public function agency(): BelongsTo { return $this->belongsTo(Agency::class); }
    public function assignedAgent(): BelongsTo { return $this->belongsTo(User::class, 'assigned_agent_id'); }
    public function customer(): BelongsTo { return $this->belongsTo(Customer::class); }
    public function insurer(): BelongsTo { return $this->belongsTo(Insurer::class); }
    public function product(): BelongsTo { return $this->belongsTo(Product::class); }
    public function premiumPayments(): HasMany { return $this->hasMany(PremiumPayment::class); }
    public function commissionEntry(): HasOne { return $this->hasOne(CommissionEntry::class); }
}
