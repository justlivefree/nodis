<?php

namespace App\Http\Controllers\User;

use App\Exceptions\ExternalServiceException;
use App\Exceptions\NotFoundException;
use App\Http\Controllers\Controller;
use App\Http\Requests\User\UserSearchRequest;
use App\Http\Resources\User\UserListCreatorResource;
use App\Jobs\ProcessInitialCreatorContentLoad;
use App\Models\Creator;
use App\Services\FileDownloadService;
use App\Services\HikerApiService;
use App\Utils\Mapper;
use GuzzleHttp\Exception\GuzzleException;
use Illuminate\Support\Facades\Auth;
use Log;

class UserSearchController extends Controller
{
    public function __invoke(UserSearchRequest $request)
    {
        $query = $request->q;
        $creator = Creator::whereInstagramUsername(strtolower($query))->first();
        if ($creator) {
            $isExists = !is_null(Auth::user()->creators()->where('creators.id', $creator->id)->first());
            return new UserListCreatorResource($creator)->jsonSerialize() + ['is_followed' => $isExists];
        }
        try {
            $hikerService = new HikerApiService();
            $downloadService = new FileDownloadService();
            $instagramData = $hikerService->getUserByUsername($query);
            if ($instagramData) {
                $changeCreator = Creator::whereInstagramUserPk($instagramData['pk'])->first();
                if ($changeCreator) {
                    $changeCreator->instagram_username = $query;
                    $changeCreator->save();
                    return new UserListCreatorResource($changeCreator);
                }
                $newCreator = Mapper::extractCreatorData($instagramData);
                $profileImgUrl = $instagramData['profile_pic_url'];
                if ($profileImgUrl) {
                    $photoFilePath = $downloadService->download($profileImgUrl, 'creator/' . $newCreator->instagram_user_pk);
                    if ($photoFilePath) {
                        $newCreator->profile_img_path = $photoFilePath;
                    }
                }
                $newCreator->save();
                ProcessInitialCreatorContentLoad::dispatch($newCreator);
                return new UserListCreatorResource($newCreator);
            }
        } catch (ExternalServiceException|GuzzleException $ex) {
            Log::error($ex->getMessage());
        }
        throw new NotFoundException(__('messages.user-not-found'));
    }
}
