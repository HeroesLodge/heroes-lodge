<?php

namespace App\Models;

use App\Enums\CampaignJoinMode;
use App\Enums\CampaignRecruitmentStatus;
use App\Enums\CampaignStatus;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Campaign extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'title',
        'max_participants',
        'description',
        'join_mode',
        'recruitment_status',
        'status',
        'settings',
        'campaign_visibility_settings',
    ];

    protected function casts(): array
    {
        return [
            'join_mode' => CampaignJoinMode::class,
            'recruitment_status' => CampaignRecruitmentStatus::class,
            'status' => CampaignStatus::class,
            'settings' => 'array',
            'campaign_visibility_settings' => 'array',
            'max_participants' => 'integer',
        ];
    }

    public function memberships(): HasMany
    {
        return $this->hasMany(CampaignMembership::class);
    }

    public function campaignCharacters(): HasMany
    {
        return $this->hasMany(CampaignCharacter::class);
    }
}
