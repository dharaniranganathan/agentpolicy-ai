<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Customer extends Model
{
    protected $fillable = ['agency_id','name','phone','email','date_of_birth','address','notes','profile_image_path'];
    protected $casts = ['date_of_birth' => 'date'];

    public function agency(): BelongsTo { return $this->belongsTo(Agency::class); }
    public function policies(): HasMany { return $this->hasMany(Policy::class); }
    public function documents(): HasMany { return $this->hasMany(CustomerDocument::class)->latest(); }
}
