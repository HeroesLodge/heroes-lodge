<?php

namespace App\Enums;

enum CampaignStatus :string
{
    case Preparation = 'preparation';
    case Active = 'active';
    case Hiatus = 'hiatus';
    case Completed = 'completed';
    case Stopped = 'stopped';
}
