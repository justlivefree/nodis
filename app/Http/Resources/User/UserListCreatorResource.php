<?php

namespace App\Http\Resources\User;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class UserListCreatorResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->guid,
            'username' => $this->instagram_username,
            'full_name' => $this->instagram_full_name,
            'follower_count' => $this->instagram_follower_count,
            'is_verified' => $this->instagram_is_verified,
            'profile_image' => $this->profile_img_path
        ];
    }
}
