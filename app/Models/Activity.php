<?php

namespace App\\Models;

use Illuminate\\Database\\Eloquent\\Model;
use Illuminate\\Database\\Eloquent\\Relations\\BelongsTo;

class Activity extends Model
{
    public $timestamps = false;
    protected $fillable = ['agency_id','user_id','event','subject_type','subject_id','description','created_at'];
    protected $casts = ['created_at' => 'datetime'];
    public function agency(): BelongsTo { return $this->belongsTo(Agency::class); }
    public function user(): BelongsTo { return $this->belongsTo(User::class); }
}