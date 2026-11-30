<?php

namespace App\Enums;

enum CampaignRecruitmentStatus :string
{
    case Open = 'open';
    case WaitlistOnly = 'waitlist_only';
    case Closed = 'closed';
}
