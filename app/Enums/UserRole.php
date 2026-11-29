<?php

namespace App\Enums;

enum UserRole : string
{
    case Dev = 'dev';
    case Admin = 'admin';
    case Head = 'head';
    case User = 'user';

    public function isStaff(): bool
    {
        return in_array($this, [self::Dev, self::Admin, self::Head], true);
    }
}
