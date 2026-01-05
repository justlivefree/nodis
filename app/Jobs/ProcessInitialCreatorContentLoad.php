<?php

namespace App\Jobs;

use App\Exceptions\ExternalServiceException;
use App\Models\Creator;
use App\Services\HikerApiService;
use App\Utils\Mapper;
use GuzzleHttp\Exception\GuzzleException;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Log;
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
        $nextPage = null;
        for ($i = 0; $i < 1; $i++) {
            try {
                $contentList = $hikerService->getUserMediaList($creator->instagram_user_pk, $nextPage);
                $nextPage = $contentList[1];
                foreach ($contentList[0] as $contentData) {
                    Mapper::getContent($contentData, $creator)->save();
                }
            } catch (GuzzleException $ex) {
                Log::error($ex->getMessage());
            } catch (ExternalServiceException $ex) {
                Log::error($ex->getMessage());
            } catch (Exception $ex) {
                Log::error($ex->getTraceAsString());
            }
        }
    }
}
