<?php

namespace App\Http\Resources\User;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Auth;

class UserGetCreatorResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        $isFollowed = Auth::user()->creators()->where('creators.id', $this->id)->first()->exists();
        return [
            'id' => $this->guid,
            'username' => $this->instagram_username,
            'full_name' => $this->instagram_full_name,
            'is_private' => $this->instagram_is_private,
            'is_verified' => $this->instagram_is_verified,
            'follower_count' => $this->instagram_follower_count,
            'biography' => $this->instagram_biography,
            'media_count' => $this->instagram_media_count,
            'external_url' => $this->instagram_external_url,
            'external_email' => $this->instagram_contact_email,
            'contact_phone_number' => $this->instagram_contact_phone_number,
            'profile_image' => $this->profile_img_path,
            'is_followed' => $isFollowed
        ];
    }
}
