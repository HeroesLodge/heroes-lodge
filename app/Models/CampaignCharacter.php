<?php

namespace App\Models;

use App\Enums\CampaignCharacterStatus;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CampaignCharacter extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'campaign_id',
        'campaign_membership_id',
        'character_id',
        'current_data',
        'status',
        'visibility',
        'activated_at',
        'benched_at',
    ];

    protected function casts(): array
    {
        return [
            'current_data' => 'array',
            'visibility' => 'string',
            'status' => CampaignCharacterStatus::class,
            'activated_at' => 'datetime',
            'benched_at' => 'datetime',
        ];
    }

    public function campaign(): BelongsTo
    {
        return $this->belongsTo(Campaign::class);
    }

    public function campaignMembership(): BelongsTo
    {
        return $this->belongsTo(CampaignMembership::class, 'campaign_membership_id');
    }

    public function character(): BelongsTo
    {
        return $this->belongsTo(Character::class);
    }
}
