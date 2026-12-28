<?php

namespace App\\Models;

use Illuminate\\Database\\Eloquent\\Model;
use Illuminate\\Database\\Eloquent\\Relations\\HasMany;

class Agency extends Model
{
    protected $fillable = ['name', 'default_locale'];

    public function users(): HasMany { return $this->hasMany(User::class); }
    public function customers(): HasMany { return $this->hasMany(Customer::class); }
    public function insurers(): HasMany { return $this->hasMany(Insurer::class); }
    public function products(): HasMany { return $this->hasMany(Product::class); }
    public function policies(): HasMany { return $this->hasMany(Policy::class); }
    public function followUps(): HasMany { return $this->hasMany(FollowUp::class); }
}