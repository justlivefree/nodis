<?php

namespace App\Models\Enums;

enum SessionStatus: string
{
    case Active = 'ACTIVE';
    case NotVerified = 'NOT_VERIFIED';
}
