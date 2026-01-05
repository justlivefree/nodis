<?php

namespace App\Jobs;

use App\Models\Content;
use App\Models\Creator;
use App\Models\Enums\ContentType;
use App\Services\FileDownloadService;
use App\Services\HikerApiService;
use App\Utils\Mapper;
use GuzzleHttp\Exception\GuzzleException;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Mockery\Exception;

class ProcessInitialCreatorContentLoad implements ShouldQueue
{
    use Queueable;

    public function __construct(private readonly Creator $creator)
    {
        //
    }

    public function handle(): void
    {
        $creator = $this->creator;
        $hikerService = new HikerApiService();
        $downloadService = new FileDownloadService();
        $nextPage = null;
        for ($i = 0; $i < 1; $i++) {
            try {
                $contentList = $hikerService->getUserMediaList($creator->instagram_user_pk, $nextPage);
                $nextPage = $contentList[1];
                foreach ($contentList[0] as $contentJson) {
                    $extractedData = Mapper::extractContentData($contentJson);
                    $extractedData['creator_id'] = $creator->id;
                    $media = &$extractedData['media'];
                    $mediaType = $extractedData['type'];
                    $thumbnail_img_url = $extractedData['thumbnail_img_path'];
                    if ($thumbnail_img_url) {
                        $extractedData['thumbnail_img_path'] = $downloadService->download(
                            $thumbnail_img_url,
                            'creator/' . $creator->instagram_user_pk . '/thumbnail'
                        );
                    }
                    if ($mediaType === ContentType::Photo) {
                        $media['file_path'] = $downloadService->download(
                            $media['instagram_url'],
                            'creator/' . $creator->instagram_user_pk . '/photo'
                        );
                        unset($media['instagram_url']);
                    } elseif ($mediaType === ContentType::Video) {
                        $media['file_path'] = $downloadService->download(
                            $media['instagram_url'],
                            'creator/' . $creator->instagram_user_pk . '/video'
                        );
                        unset($media['instagram_url']);
                    } else {
                        foreach ($media as $item) {
                            $item['file_path'] = $downloadService->download(
                                $item['media']['instagram_url'],
                                'creator/' . $creator->instagram_user_pk . '/carousel'
                            );
                            unset($item['media']['instagram_url']);
                        }
                    }
                    $extractedData['guid'] = (string)Str::uuid7();
                    Content::create($extractedData);
                }
            } catch (GuzzleException $ex) {
                Log::error($ex->getMessage());
            } catch (Exception $ex) {
                Log::error($ex->getTraceAsString());
            }
        }
    }
}
