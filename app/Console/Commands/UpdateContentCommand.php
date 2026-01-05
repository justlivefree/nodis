<?php

namespace App\Console\Commands;

use App\Exceptions\ExternalServiceException;
use App\Models\Creator;
use App\Services\HikerApiService;
use App\Utils\Mapper;
use GuzzleHttp\Exception\GuzzleException;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;
use Mockery\Exception;

class UpdateContentCommand extends Command
{
    protected $signature = 'app:update-content';
    protected $description = 'Update all contents';

    public function handle(): void
    {
        $creators = Creator::get()->all();
        $hikerService = new HikerApiService();
        try {
            foreach ($creators as $creator) {
                $content = $creator->contents()->orderBy('created_at')->first();
                $newContentsList = $hikerService->getUserMediaList($creator->instagram_user_pk);
                $newContentData = $newContentsList[0][0];
                if ($newContentData['pk'] !== $content->instagram_pk) {
                    Mapper::getContent($newContentsList, $creator)->save();
                }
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
