<?php

namespace App\Enums;

enum CampaignCharacterStatus :string
{
    case Active = 'active';
    case Benched = 'benched';
    case Retired = 'retired';
    case Deceased = 'deceased';
}
