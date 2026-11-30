<?php

namespace App\Enums;

enum CampaignParticipantType :string
{
    case Account = 'account';
    case Guest = 'guest';
    case Reserved = 'reserved';
}
