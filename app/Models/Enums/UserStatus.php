<?php

namespace App\Models\Enums;

enum UserStatus: string
{
    case Active = 'ACTIVE';
    case NotVerified = 'NOT_VERIFIED';
    case Blocked = 'BLOCKED';
}
