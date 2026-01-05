<?php

namespace App\Http\Resources\User;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class UserGetContentResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->guid,
            'code' => $this->instagram_code,
            'created_at' => $this->instagram_taken_at,
            'location' => $this->instagram_location,
            'views_count' => $this->instagram_views_count,
            'caption' => $this->instagram_caption,
            'type' => $this->type,
            'media' => $this->media,
            'thumbnail_img_path' => $this->thumbnail_img_path,
        ];
    }
}
