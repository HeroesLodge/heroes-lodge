<?php

namespace App\Models;

use App\Enums\CampaignMemberRole;
use App\Enums\CampaignMembershipStatus;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class CampaignMembership extends Model
{
    use SoftDeletes;
    protected $fillable = [
        'campaign_id',
        'user_id',
        'guest_name',
        'participant_type',
        'role',
        'status',
        'application_note',
        'reviewed_by',
        'applied_at',
        'reviewed_at',
    ];

    protected function casts(): array
    {
        return [
            'role' => CampaignMemberRole::class,
            'status' => CampaignMembershipStatus::class,
            'applied_at' => 'datetime',
            'reviewed_at' => 'datetime',
            'reviewed_by' => User::class,
        ];
    }

    public function campaign(): BelongsTo
    {
        return $this->belongsTo(Campaign::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function reviewer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }

    public function campaignCharacters(): HasMany
    {
        return $this->hasMany(CampaignCharacter::class);
    }
}
