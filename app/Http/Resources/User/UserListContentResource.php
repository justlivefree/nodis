<?php

namespace App\Http\Resources\User;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class UserListContentResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->guid,
            'type' => $this->type,
            'thumbnail_img_path' => $this->thumbnail_img_path,
            'views_count' => $this->instagram_views_count
        ];
    }
}
