<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class User extends Authenticatable
{
    use HasFactory, Notifiable;
    protected $fillable = ['name','email','password','agency_id','role','locale','is_active'];
    protected $hidden = ['password','remember_token'];
    protected function casts(): array { return ['email_verified_at' => 'datetime','password' => 'hashed','is_active' => 'boolean']; }
    public function agency(): BelongsTo { return $this->belongsTo(Agency::class); }\n    public function assignedCustomers() { return $this->hasMany(Customer::class, 'assigned_agent_id'); }\n    public function assignedPolicies() { return $this->hasMany(Policy::class, 'assigned_agent_id'); }
}