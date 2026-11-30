<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\softDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Character extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'creator_id',
        'owner_id',
        'character_name',
        'character_description',
        'base_data',
        'active',
        'default_campaign_visibility',
    ];

    protected function casts(): array
    {
        return [
            'base_data' => 'array',
            'active' => 'boolean',
            'default_campaign_visibility' => 'array',
        ];
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'creator_id');
    }

    public function owner(): BelongsTo
    {
        return $this->belongsTo(User::class, 'owner_id');
    }

    public function campaignCharacters(): HasMany
    {
        return $this->hasMany(CampaignCharacter::class);
    }
}
