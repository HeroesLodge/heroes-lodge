<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use App\Enums\UserRole;
use App\Enums\UserViewMode;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable(['name', 'email', 'password'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable, softDeletes;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'role' => UserRole::class,
            'can_gm' => 'boolean',
            'view_mode' => UserViewMode::class,
            'mail_list' => 'boolean',
        ];
    }

    public function canHostCampaigns(): bool
    {
        return $this->role->isStaff() || $this->can_gm;
    }

    public function showsGmTools(): bool
    {
        return $this->canHostCampaigns()
            && in_array($this->view_mode, [UserViewMode::Gm, UserViewMode::Both], true);
    }

    public function showsPlayerTools(): bool
    {
        return in_array($this->view_mode, [UserViewMode::Player, UserViewMode::Both], true);
    }

    public function characters(): HasMany
    {
        return $this->hasMany(Character::class, 'owner_id');
    }

    public function createdCharacters(): HasMany
    {
        return $this->hasMany(Character::class, 'creator_id');
    }

    public function campaignMemberships(): HasMany
    {
        return $this->hasMany(CampaignMembership::class);
    }

    public function reviewedMemberships(): HasMany
    {
        return $this->hasMany(
            CampaignMembership::class,
            'reviewed_by'
        );
    }

}
