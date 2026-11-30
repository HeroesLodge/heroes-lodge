<?php

namespace App\Enums;

enum CampaignMemberRole : string
{
    case GM = 'gm';
    case Player = 'player';
    case Spectator = 'spectator';
}
