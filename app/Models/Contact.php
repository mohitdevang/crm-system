<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Contact extends Model
{
    protected $fillable = [
        'name',
        'email',
        'phone',
        'gender',
        'profile_image',
        'additional_file',
        'is_merged',
        'merged_into_id',
    ];

    protected $casts = [
        'is_merged' => 'boolean',
    ];

    public function customFields(): HasMany
    {
        return $this->hasMany(ContactCustomField::class);
    }

    public function mergedInto(): BelongsTo
    {
        return $this->belongsTo(Contact::class, 'merged_into_id');
    }

    public function mergedFrom(): HasMany
    {
        return $this->hasMany(Contact::class, 'merged_into_id');
    }

    public function mergedContactsAsMaster(): HasMany
    {
        return $this->hasMany(MergedContact::class, 'master_contact_id');
    }

    public function mergedContactsAsSecondary(): HasMany
    {
        return $this->hasMany(MergedContact::class, 'secondary_contact_id');
    }
}
