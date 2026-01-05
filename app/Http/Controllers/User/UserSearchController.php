<?php

namespace App\Http\Controllers\User;

use App\Exceptions\BadRequestException;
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

class UserSearchController extends Controller
{
    public function __invoke(UserSearchRequest $request)
    {
        $query = $request->q;
        $creator = Creator::whereInstagramUsername($query)->first();
        if ($creator) {
            return new UserListCreatorResource($creator)->additional(['is_exists' => true]);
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
            throw new NotFoundException('User not found');
        } catch (GuzzleException $ex) {
            throw new BadRequestException('Bad search query');
        }
    }
}
