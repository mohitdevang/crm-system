<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MergedContact extends Model
{
    protected $fillable = [
        'master_contact_id',
        'secondary_contact_id',
        'merged_data',
        'conflicts_resolved',
    ];

    protected $casts = [
        'merged_data' => 'array',
        'conflicts_resolved' => 'array',
    ];

    public function masterContact(): BelongsTo
    {
        return $this->belongsTo(Contact::class, 'master_contact_id');
    }

    public function secondaryContact(): BelongsTo
    {
        return $this->belongsTo(Contact::class, 'secondary_contact_id');
    }
}
