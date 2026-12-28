<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MasterDataSyncRun extends Model
{
    protected $fillable = [
        'agency_id', 'user_id', 'data_type', 'source_name', 'status',
        'rows_seen', 'rows_created', 'rows_updated', 'rows_skipped', 'message',
    ];

    public function agency(): BelongsTo { return $this->belongsTo(Agency::class); }
    public function user(): BelongsTo { return $this->belongsTo(User::class); }
}
