<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CustomField extends Model
{
    protected $fillable = [
        'field_name',
        'field_type',
        'field_label',
        'is_required',
    ];

    protected $casts = [
        'is_required' => 'boolean',
    ];

    public function contactCustomFields(): HasMany
    {
        return $this->hasMany(ContactCustomField::class);
    }
}
