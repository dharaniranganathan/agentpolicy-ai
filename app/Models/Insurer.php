<?php

namespace App\\Models;

use Illuminate\\Database\\Eloquent\\Model;
use Illuminate\\Database\\Eloquent\\Relations\\BelongsTo;
use Illuminate\\Database\\Eloquent\\Relations\\HasMany;

class Insurer extends Model
{
    protected $fillable = ['agency_id','name','phone','email','website'];
    public function agency(): BelongsTo { return $this->belongsTo(Agency::class); }
    public function products(): HasMany { return $this->hasMany(Product::class); }
}