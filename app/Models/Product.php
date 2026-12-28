<?php

namespace App\\Models;

use Illuminate\\Database\\Eloquent\\Model;
use Illuminate\\Database\\Eloquent\\Relations\\BelongsTo;

class Product extends Model
{
    protected $fillable = ['agency_id','insurer_id','name','category','description'];
    public function agency(): BelongsTo { return $this->belongsTo(Agency::class); }
    public function insurer(): BelongsTo { return $this->belongsTo(Insurer::class); }
}