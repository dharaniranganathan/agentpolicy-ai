<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CustomerDocument extends Model
{
    protected $fillable = [
        'agency_id', 'customer_id', 'policy_id', 'uploaded_by', 'category',
        'title', 'file_path', 'original_name', 'mime_type', 'file_size',
    ];

    public function customer(): BelongsTo { return $this->belongsTo(Customer::class); }
    public function policy(): BelongsTo { return $this->belongsTo(Policy::class); }
    public function uploader(): BelongsTo { return $this->belongsTo(User::class, 'uploaded_by'); }
}
