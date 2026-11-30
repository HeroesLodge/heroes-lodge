<?php

namespace App\Enums;

enum CampaignMembershipStatus : string
{
    case Invited = 'invited';
    case Pending = 'pending';
    case Waitlisted = 'waitlisted';
    case Active = 'active';
    case Declined = 'declined';
    case Left = 'left';
    case Kicked = 'kicked';

}
