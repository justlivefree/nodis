<?php

namespace App\Models\Enums;

enum CreatorStatus: string
{
    case Active = 'ACTIVE';
    case Processing = 'PROCESSING';
    case Blocked = 'BLOCKED';
}
