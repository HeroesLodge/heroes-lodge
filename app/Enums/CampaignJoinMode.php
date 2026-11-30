<?php

namespace App\Enums;

enum CampaignJoinMode :string
{
    case Open = 'open';
    case FirstComeFirstServe  = 'first_come_first_serve';
    case Application = 'application';
}
