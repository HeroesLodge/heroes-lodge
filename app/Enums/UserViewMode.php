<?php

namespace App\Enums;

enum UserViewMode : string
{
    case Player = 'player';
    case Gm = 'gm';
    case Both = 'both';

}
