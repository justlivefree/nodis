<?php

namespace App\Models\Enums;

enum ContentType: string
{
    case Video = 'VIDEO';
    case Photo = 'PHOTO';
    case Carousel = 'CAROUSEL';
}
