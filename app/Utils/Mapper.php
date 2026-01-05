<?php

namespace App\Utils;

use App\Models\Creator;
use App\Models\Enums\ContentType;
use stdClass;

class Mapper
{
    public static function extractCreatorData(array $json): Creator
    {
        return new Creator([
            'instagram_user_pk' => $json['pk'],
            'instagram_username' => $json['username'],
            'instagram_full_name' => $json['full_name'],
            'instagram_is_private' => $json['is_private'],
            'instagram_is_verified' => $json['is_verified'],
            'instagram_follower_count' => $json['follower_count'],
            'instagram_biography' => $json['biography'],
            'instagram_media_count' => $json['media_count'],
            'instagram_external_url' => $json['external_url'],
            'instagram_contact_email' => $json['public_email'],
            'instagram_contact_phone_number' => $json['contact_phone_number']
        ]);
    }

    public static function extractContentData(array $json): array
    {
        $data = [
                'instagram_pk' => $json['pk'],
                'instagram_id' => $json['id'],
                'instagram_code' => $json['code'],
                'instagram_taken_at' => $json['taken_at_ts'],
                'instagram_caption' => $json['caption_text'],
                'thumbnail_img_path' => $json['thumbnail_url']
            ] + self::extractMedia($json);
        $location = $json['location'];
        if ($location) {
            $data['instagram_location'] = $location['name'];
        }
        return $data;
    }

    private static function extractMedia(array $json): array
    {
        $result = [];
        $media_type = $json['media_type'];
        switch ($media_type) {
            case 1:
            {
                $result['type'] = ContentType::Photo;
                $result['media'] = [
                    'instagram_url' => $json['image_versions'][0]['url'],
                    'file_path' => null
                ];
                break;
            }
            case 2:
            {
                $result['type'] = ContentType::Video;
                $result['media'] = [
                    'instagram_url' => $json['video_url'],
                    'file_path' => null
                ];
                break;
            }
            case 8:
            {
                $result['type'] = ContentType::Carousel;
                foreach ($json['resources'] as $item) {
                    $result['media'][] = self::extractMedia($item);
                }
                break;
            }
        }
        return $result;
    }
}
