<?php

namespace App\Models\Enums;

enum ContentStatus: string
{
    case Active = 'ACTIVE';
    case Sensitive = 'SENSITIVE';
    case Deleted = 'DELETED';
    case Blocked = 'BLOCKED';
}
